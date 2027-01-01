<?php

namespace App\Http\Controllers;

use App\Models\TeacherRequest;
use App\Notifications\TeacherRequestApprovedNotification;
use App\Notifications\TeacherRequestSelectedNotification;
use App\Notifications\TeacherSelectionStatusNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminTeacherRequestController extends Controller
{
    public function index(Request $request): View
    {
        $this->ensureAdmin();

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'subject' => ['nullable', 'string', 'exists:subjects,slug'],
            'township' => ['nullable', 'integer', 'exists:townships,id'],
            'mode' => ['nullable', 'in:onsite,online'],
        ]);

        $requestsQuery = TeacherRequest::query()
            ->leftJoin('subjects', 'teacher_requests.subject', '=', 'subjects.slug')
            ->leftJoin('classes', 'teacher_requests.class', '=', 'classes.slug')
            ->leftJoin('cities', 'teacher_requests.city_id', '=', 'cities.id')
            ->leftJoin('townships', 'teacher_requests.township_id', '=', 'townships.id')
            ->leftJoin('teacher_profiles as selected_teacher_profiles', 'teacher_requests.selected_teacher_profile_id', '=', 'selected_teacher_profiles.id')
            ->select([
                'teacher_requests.*',
                'subjects.name as subject_name',
                'classes.name as class_name',
                'cities.name as city_name',
                'townships.name as township_name',
                'selected_teacher_profiles.name as selected_teacher_name',
                'selected_teacher_profiles.teacher_code as selected_teacher_code',
            ])
            ->latest('teacher_requests.created_at');

        if (! empty($filters['search'])) {
            $search = $filters['search'];

            $requestsQuery->where(function ($query) use ($search): void {
                $query->where('teacher_requests.name', 'like', "%{$search}%")
                    ->orWhere('teacher_requests.phone', 'like', "%{$search}%")
                    ->orWhere('teacher_requests.email', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['subject'])) {
            $requestsQuery->where('teacher_requests.subject', $filters['subject']);
        }

        if (! empty($filters['township'])) {
            $requestsQuery->where('teacher_requests.township_id', $filters['township']);
        }

        if (! empty($filters['mode'])) {
            $requestsQuery->where('teacher_requests.teaching_mode', $filters['mode']);
        }

        $teacherRequests = $requestsQuery->paginate(15)->withQueryString();
        $subjects = DB::table('subjects')->orderBy('name')->get(['slug', 'name']);
        $townships = DB::table('townships')->orderBy('name')->get(['id', 'name']);

        return view('admin.teacher_request_list', compact('teacherRequests', 'subjects', 'townships'));
    }

    public function downloadAttachment(TeacherRequest $teacherRequest): StreamedResponse
    {
        $this->ensureAdmin();

        abort_unless($teacherRequest->attachment, 404);

        $disk = Storage::disk('public');
        abort_unless($disk->exists($teacherRequest->attachment), 404);

        return $disk->download($teacherRequest->attachment);
    }

    public function approve(TeacherRequest $teacherRequest): RedirectResponse
    {
        $this->ensureAdmin();

        if ($teacherRequest->status !== 'pending') {
            return back()->withErrors(['request' => 'Only pending teacher requests can be approved.']);
        }

        $teacherRequest->update(['status' => 'approved']);
        if ($teacherRequest->selected_teacher_profile_id) {
            $teacherRequest->update([
                'teacher_response_status' => 'pending',
                'teacher_responded_at' => null,
            ]);
            $teacherRequest->refresh();
            $teacher = $teacherRequest->selectedTeacher()->with('user')->first();
            if ($teacher?->user) {
                $teacher->user->notify(new TeacherRequestSelectedNotification($teacherRequest));
                $teacherRequest->user()->firstOrFail()->notify(new TeacherSelectionStatusNotification(
                    $teacherRequest,
                    $teacher->name,
                    'pending',
                ));
            }
        }
        $teacherRequest->user()->firstOrFail()->notify(new TeacherRequestApprovedNotification($teacherRequest));

        return back()->with('success', 'Teacher request approved successfully.');
    }

    private function ensureAdmin(): void
    {
        $user = auth()->user();

        abort_unless($user?->hasVerifiedEmail() && $user->role === 'admin', 403);
    }
}
