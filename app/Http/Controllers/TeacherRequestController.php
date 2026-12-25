<?php

namespace App\Http\Controllers;

use App\Models\TeacherProfile;
use App\Models\TeacherRequest;
use App\Models\User;
use App\Notifications\TeacherRequestSubmittedNotification;
use App\Notifications\TeacherRequestSelectedNotification;
use App\Notifications\TeacherSelectionStatusNotification;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TeacherRequestController extends Controller
{
    public function matches(Request $request, TeacherRequest $teacherRequest): View|RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->canAccessRoleFeature('parent'), 403, 'Only parent accounts can search for teachers.');
        abort_unless($teacherRequest->user_id === $user->id, 404);

        if ($teacherRequest->status !== 'approved') {
            $message = $teacherRequest->status === 'rejected'
                ? 'This teacher request was not approved, so matching teachers are unavailable.'
                : 'Matching teachers will be available after an administrator approves your request.';

            return redirect()->route('parent.dashboard')->with('status', $message);
        }

        $subjectId = DB::table('subjects')->where('slug', $teacherRequest->subject)->value('id');
        $classId = DB::table('classes')->where('slug', $teacherRequest->class)->value('id');
        abort_unless($subjectId && $classId, 404, 'The requested subject or class is no longer available.');

        $teachers = $this->matchingTeachers($teacherRequest);

        $subjectName = DB::table('subjects')->where('id', $subjectId)->value('name');
        $className = DB::table('classes')->where('id', $classId)->value('name');
        $subjectNames = DB::table('subjects')
            ->whereIn('id', $teachers->flatMap(fn (TeacherProfile $teacher) => $teacher->preferred_subject_ids ?? [])->unique())
            ->pluck('name', 'id');
        $classNames = DB::table('classes')
            ->whereIn('id', $teachers->flatMap(fn (TeacherProfile $teacher) => $teacher->preferred_class_ids ?? [])->unique())
            ->pluck('name', 'id');
        $townshipNames = DB::table('townships')
            ->whereIn('id', $teachers->flatMap(fn (TeacherProfile $teacher) => $teacher->preferred_township_ids ?? [])->unique())
            ->pluck('name', 'id');

        return view('parent.teacher_request_matches', compact(
            'teacherRequest',
            'teachers',
            'subjectName',
            'className',
            'subjectNames',
            'classNames',
            'townshipNames',
        ));
    }

    public function parentAcceptanceConfirm(Request $request): View
    {
        $user = $request->user();
        abort_unless($user->canAccessRoleFeature('parent'), 403, 'Only parent accounts can view their teacher request status.');

        $teacherRequests = TeacherRequest::query()
            ->where('user_id', $user->id)
            ->whereNotNull('selected_teacher_profile_id')
            ->with('selectedTeacher')
            ->leftJoin('subjects', 'teacher_requests.subject', '=', 'subjects.slug')
            ->leftJoin('classes', 'teacher_requests.class', '=', 'classes.slug')
            ->select([
                'teacher_requests.*',
                'subjects.name as subject_name',
                'classes.name as class_name',
            ])
            ->latest('teacher_requests.updated_at')
            ->get();

        return view('parent.teacher_acceptance_confirmation', compact('teacherRequests'));
    }

    public function chooseTeacher(Request $request, TeacherRequest $teacherRequest, TeacherProfile $teacher): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->canAccessRoleFeature('parent'), 403, 'Only parent accounts can choose a teacher.');
        abort_unless($teacherRequest->user_id === $user->id, 404);
        abort_unless(
            $teacherRequest->status === 'approved',
            403,
            'An administrator must approve this request before a teacher can be selected.'
        );
        abort_unless(
            $this->matchingTeachers($teacherRequest)->contains('id', $teacher->id),
            404,
            'This teacher is not in the matches for this request.'
        );

        $teacherRequest = DB::transaction(function () use ($teacherRequest, $teacher): TeacherRequest {
            $lockedRequest = TeacherRequest::query()
                ->whereKey($teacherRequest->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            abort_unless(
                $lockedRequest->status === 'approved',
                403,
                'An administrator must approve this request before a teacher can be selected.'
            );
            $teacherCanRespond = TeacherProfile::query()
                ->whereKey($teacher->getKey())
                ->where('status', 'approved')
                ->whereHas('user', fn ($query) => $query
                    ->whereNotNull('email_verified_at')
                    ->whereHas('userRole', fn ($roleQuery) => $roleQuery->where('role', 'teacher')))
                ->exists();
            abort_unless($teacherCanRespond, 404, 'This teacher is no longer available.');

            if (
                $lockedRequest->selected_teacher_profile_id
                && in_array($lockedRequest->teacher_response_status, ['pending', 'accepted'], true)
            ) {
                throw ValidationException::withMessages([
                    'teacher' => 'A selected teacher must respond before you can choose another.',
                ]);
            }

            $lockedRequest->update([
                'selected_teacher_profile_id' => $teacher->id,
                'teacher_response_status' => 'pending',
                'teacher_responded_at' => null,
            ]);

            return $lockedRequest->fresh(['user']);
        });

        $teacher->user()->firstOrFail()->notify(new TeacherRequestSelectedNotification($teacherRequest));
        $teacherRequest->user->notify(new TeacherSelectionStatusNotification(
            $teacherRequest,
            $teacher->name,
            'pending',
        ));

        return back()->with('success', 'Your selected teacher has been notified.');
    }

    public function teacherRequests(Request $request): View
    {
        $user = $request->user();
        abort_unless($user->canAccessRoleFeature('teacher'), 403, 'Only approved teacher accounts can view parent requests.');
        $teacher = $user->teacherProfile()->where('status', 'approved')->firstOrFail();

        $teacherRequests = TeacherRequest::query()
            ->where('selected_teacher_profile_id', $teacher->id)
            ->with(['city', 'township'])
            ->latest()
            ->get();
        $subjectNames = DB::table('subjects')
            ->whereIn('slug', $teacherRequests->pluck('subject')->unique())
            ->pluck('name', 'slug');
        $classNames = DB::table('classes')
            ->whereIn('slug', $teacherRequests->pluck('class')->unique())
            ->pluck('name', 'slug');

        return view('teacher.parent_requests', compact('teacherRequests', 'subjectNames', 'classNames'));
    }

    public function teacherDashboard(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        if (! $user->hasVerifiedEmail()) {
            return redirect()->route('verification.notice');
        }

        abort_unless(
            $user->canAccessRoleFeature('teacher'),
            403,
            'Only verified teacher users can access the teacher dashboard.'
        );

        $teacher = $user->teacherProfile()->where('status', 'approved')->firstOrFail();
        $recentSelectedTeacherRequests = TeacherRequest::query()
            ->leftJoin('subjects', 'teacher_requests.subject', '=', 'subjects.slug')
            ->leftJoin('classes', 'teacher_requests.class', '=', 'classes.slug')
            ->where('teacher_requests.selected_teacher_profile_id', $teacher->id)
            ->select([
                'teacher_requests.*',
                'subjects.name as subject_name',
                'classes.name as class_name',
            ])
            ->latest('teacher_requests.updated_at')
            ->limit(5)
            ->get();
        $acceptedTeacherRequests = TeacherRequest::query()
            ->leftJoin('subjects', 'teacher_requests.subject', '=', 'subjects.slug')
            ->leftJoin('classes', 'teacher_requests.class', '=', 'classes.slug')
            ->leftJoin('cities', 'teacher_requests.city_id', '=', 'cities.id')
            ->leftJoin('townships', 'teacher_requests.township_id', '=', 'townships.id')
            ->where('teacher_requests.selected_teacher_profile_id', $teacher->id)
            ->where('teacher_requests.teacher_response_status', 'accepted')
            ->select([
                'teacher_requests.*',
                'subjects.name as subject_name',
                'classes.name as class_name',
                'cities.name as city_name',
                'townships.name as township_name',
            ])
            ->latest('teacher_requests.teacher_responded_at')
            ->limit(5)
            ->get();

        return view('teacher.dashboard', compact('acceptedTeacherRequests', 'recentSelectedTeacherRequests'));
    }

    public function acceptTeacherRequest(Request $request, TeacherRequest $teacherRequest): RedirectResponse
    {
        return $this->respondToTeacherRequest($request, $teacherRequest, 'accepted');
    }

    public function declineTeacherRequest(Request $request, TeacherRequest $teacherRequest): RedirectResponse
    {
        return $this->respondToTeacherRequest($request, $teacherRequest, 'declined');
    }

    private function respondToTeacherRequest(
        Request $request,
        TeacherRequest $teacherRequest,
        string $responseStatus,
    ): RedirectResponse {
        $user = $request->user();
        abort_unless($user->canAccessRoleFeature('teacher'), 403, 'Only approved teacher accounts can respond to requests.');
        $teacher = $user->teacherProfile()->where('status', 'approved')->firstOrFail();

        $teacherRequest = DB::transaction(function () use ($teacherRequest, $teacher, $responseStatus): TeacherRequest {
            $lockedRequest = TeacherRequest::query()
                ->whereKey($teacherRequest->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless((int) $lockedRequest->selected_teacher_profile_id === (int) $teacher->id, 404);

            if ($lockedRequest->teacher_response_status !== 'pending') {
                throw ValidationException::withMessages([
                    'request' => 'This request has already received a response.',
                ]);
            }

            $lockedRequest->update([
                'teacher_response_status' => $responseStatus,
                'teacher_responded_at' => now(),
            ]);

            return $lockedRequest->fresh(['user']);
        });

        $teacherRequest->user->notify(new TeacherSelectionStatusNotification(
            $teacherRequest,
            $teacher->name,
            $responseStatus,
            $responseStatus === 'accepted' ? $teacher->phone : null,
            $responseStatus === 'accepted' ? $teacher->email : null,
        ));

        return back()->with(
            'success',
            $responseStatus === 'accepted'
                ? 'You accepted the parent’s request.'
                : 'You declined the parent’s request.'
        );
    }

    private function matchingTeachers(TeacherRequest $teacherRequest): Collection
    {
        $subjectId = DB::table('subjects')->where('slug', $teacherRequest->subject)->value('id');
        $classId = DB::table('classes')->where('slug', $teacherRequest->class)->value('id');
        abort_unless($subjectId && $classId, 404, 'The requested subject or class is no longer available.');

        $cityTownshipIds = DB::table('townships')
            ->where('city_id', $teacherRequest->city_id)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        return TeacherProfile::query()
            ->where('status', 'approved')
            ->whereHas('user', fn ($query) => $query
                ->whereNotNull('email_verified_at')
                ->whereHas('userRole', fn ($roleQuery) => $roleQuery->where('role', 'teacher')))
            ->where(function ($query) use ($subjectId): void {
                $query->whereJsonContains('preferred_subject_ids', (string) $subjectId)
                    ->orWhereJsonContains('preferred_subject_ids', $subjectId);
            })
            ->with(['city', 'township'])
            ->withAvg('ratings', 'rating')
            ->withCount('ratings')
            ->get()
            ->map(function (TeacherProfile $teacher) use ($teacherRequest, $classId, $cityTownshipIds): TeacherProfile {
                $classIds = collect($teacher->preferred_class_ids ?? [])->map(fn ($id) => (int) $id);
                $preferredTownshipIds = collect($teacher->preferred_township_ids ?? [])->map(fn ($id) => (int) $id);
                $modes = $teacher->teaching_modes ?? [];
                $exactTownshipMatch = (int) $teacherRequest->township_id === (int) $teacher->township_id
                    || $preferredTownshipIds->contains((int) $teacherRequest->township_id);
                $cityMatch = (int) $teacherRequest->city_id === (int) $teacher->city_id
                    || $preferredTownshipIds->intersect($cityTownshipIds)->isNotEmpty();
                $classMatch = $classIds->contains((int) $classId);
                $modeMatch = in_array($teacherRequest->teaching_mode, $modes, true);

                $score = 40
                    + ($classMatch ? 25 : 0)
                    + ($modeMatch ? 20 : 0)
                    + ($exactTownshipMatch ? 10 : 0)
                    + ($cityMatch && ! $exactTownshipMatch ? 5 : 0);

                $reasons = ['Requested subject'];
                if ($classMatch) {
                    $reasons[] = 'Requested class';
                }
                if ($modeMatch) {
                    $reasons[] = 'Teaching mode';
                }
                if ($exactTownshipMatch) {
                    $reasons[] = 'Requested township';
                } elseif ($cityMatch) {
                    $reasons[] = 'Same city';
                }

                $teacher->setAttribute('match_score', $score);
                $teacher->setAttribute('match_reasons', $reasons);

                return $teacher;
            })
            ->sortByDesc('match_score')
            ->values()
            ->take(30);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        abort_unless(
            $user->hasVerifiedEmail() && $user->canAccessRoleFeature('parent'),
            403,
            'Only parent accounts can request training.'
        );

        $validated = $request->validate([
            'subject' => ['required', 'string', Rule::exists('subjects', 'slug')],
            'class' => ['required', 'string', Rule::exists('classes', 'slug')],
            'gender' => ['required', Rule::in(['male', 'female', 'other'])],
            'student_count' => ['required', 'integer', 'min:1', 'max:100'],
            'teaching_mode' => ['required', Rule::in(['onsite', 'online'])],
            'city_id' => ['required', 'integer', 'exists:cities,id'],
            'township_id' => [
                'required',
                'integer',
                Rule::exists('townships', 'id')->where(fn ($query) => $query->where('city_id', $request->integer('city_id'))),
            ],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:1000'],
            'preferred_teacher' => ['nullable', 'string', 'max:255'],
            'budget' => ['nullable', 'string', 'max:255'],
            'teaching_days' => ['required', 'string', 'max:255'],
            'teaching_time' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('teacher-request-attachments', 'public');
        }

        $teacherRequest = TeacherRequest::create([
            'user_id' => $user->id,
            'subject' => $validated['subject'],
            'class' => $validated['class'],
            'gender' => $validated['gender'],
            'student_count' => $validated['student_count'],
            'teaching_mode' => $validated['teaching_mode'],
            'city_id' => $validated['city_id'],
            'township_id' => $validated['township_id'],
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? $user->email,
            'address' => $validated['address'],
            'preferred_teacher' => $validated['preferred_teacher'] ?? null,
            'budget' => $validated['budget'] ?? null,
            'teaching_days' => $validated['teaching_days'],
            'teaching_time' => $validated['teaching_time'],
            'notes' => $validated['notes'] ?? null,
            'attachment' => $attachmentPath,
        ]);

        User::query()
            ->whereHas('userRole', fn ($query) => $query->where('role', 'admin'))
            ->get()
            ->each(fn (User $admin) => $admin->notify(new TeacherRequestSubmittedNotification($teacherRequest)));

        return redirect()->route('parent.teacher_request')->with('success', 'သင်တန်းလိုအပ်ချက်ကို တင်ပြပြီးပါပြီ။');
    }
}
