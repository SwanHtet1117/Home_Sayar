<?php

namespace App\Http\Controllers;

use App\Models\ParentDeposit;
use App\Models\TeacherMembershipPayment;
use App\Models\TeacherPayout;
use App\Models\TeacherProfile;
use App\Models\TeacherRequest;
use App\Models\TeacherRequestResubmission;
use App\Models\User;
use App\Notifications\ParentDepositNotification;
use App\Notifications\TeacherRequestResubmittedNotification;
use App\Notifications\TeacherRequestSelectedNotification;
use App\Notifications\TeacherRequestSubmittedNotification;
use App\Notifications\TeacherSelectionStatusNotification;
use App\Services\TrainingFeeResolver;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TeacherRequestController extends Controller
{
    public function destroy(Request $request, TeacherRequest $teacherRequest): RedirectResponse
    {
        $user = $request->user();
        abort_unless($teacherRequest->user_id === $user->id, 404);
        abort_unless(
            in_array($teacherRequest->teacher_response_status, ['pending', 'declined'], true),
            403,
            'Only pending or declined training requests can be deleted.'
        );

        if ($teacherRequest->attachment) {
            Storage::disk('public')->delete($teacherRequest->attachment);
        }

        $teacherRequest->delete();

        return redirect()->route('parent.dashboard')
            ->with('success', 'Training request deleted.');
    }

    public function edit(Request $request, TeacherRequest $teacherRequest): View|RedirectResponse
    {
        $user = $request->user();
        abort_unless($teacherRequest->user_id === $user->id, 404);
        abort_unless($this->canEditRequest($teacherRequest), 403, 'This training request can no longer be edited.');

        $subjects = DB::table('subjects')
            ->join('subject_categories', 'subjects.category_id', '=', 'subject_categories.id')
            ->select('subjects.slug', 'subjects.name', 'subject_categories.name as category_name')
            ->orderBy('subject_categories.name')
            ->orderBy('subjects.name')
            ->get();
        $classes = DB::table('classes')
            ->join('class_groups', 'classes.group_id', '=', 'class_groups.id')
            ->select('classes.slug', 'classes.name', 'class_groups.name as group_name')
            ->orderBy('class_groups.sort_order')
            ->orderBy('classes.sort_order')
            ->get();
        $cities = DB::table('cities')->orderBy('name')->get();
        $townships = DB::table('townships')->orderBy('name')->get();

        return view('parent.teacher_request', compact(
            'subjects',
            'classes',
            'cities',
            'townships',
            'teacherRequest',
        ));
    }

    public function update(Request $request, TeacherRequest $teacherRequest): RedirectResponse
    {
        $user = $request->user();
        abort_unless($teacherRequest->user_id === $user->id, 404);
        abort_unless($this->canEditRequest($teacherRequest), 403, 'This training request can no longer be updated.');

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
            'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:-180,180'],
            'preferred_teacher' => ['nullable', 'string', 'max:255'],
            'requested_teacher_profile_id' => ['nullable', 'integer', 'exists:teacher_profiles,id'],
            'hours_per_day' => ['required', 'numeric', 'gt:0', 'max:16', 'decimal:0,2'],
            'parent_proposed_monthly_fee' => ['nullable', 'numeric', 'gt:0', 'max:9999999999.99', 'decimal:0,2'],
            'teaching_days' => ['required', 'string', 'max:255'],
            'teaching_time' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        if ($request->hasFile('attachment')) {
            $validated['attachment'] = $request->file('attachment')->store('teacher-request-attachments', 'public');
        } else {
            unset($validated['attachment']);
        }

        $previousTeacher = $teacherRequest->selectedTeacher()->first();
        if ($teacherRequest->status === 'pending' || ! $previousTeacher) {
            $feeQuote = app(TrainingFeeResolver::class)->resolve($validated, $previousTeacher);
            $agreedFee = $validated['parent_proposed_monthly_fee'] ?? $feeQuote['amount'] ?? null;
            $feeSnapshot = $feeQuote['snapshot'] ?? [];
            $feeSnapshot['parent_proposed_monthly_fee'] = $validated['parent_proposed_monthly_fee'] ?? null;
            $feeSnapshot['agreed_monthly_fee'] = $agreedFee;

            $teacherRequest->update([
                ...$validated,
                'email' => $validated['email'] ?? $user->email,
                'budget' => null,
                'selected_teacher_profile_id' => $previousTeacher?->getKey(),
                'teacher_response_status' => $previousTeacher ? $teacherRequest->teacher_response_status : null,
                'teacher_responded_at' => $previousTeacher ? $teacherRequest->teacher_responded_at : null,
                'teacher_decline_comment' => $previousTeacher ? $teacherRequest->teacher_decline_comment : null,
                'training_code' => null,
                'teacher_quote_monthly_fee' => $feeQuote['amount'] ?? null,
                'teacher_proposed_monthly_fee' => null,
                'agreed_monthly_fee' => $agreedFee,
                'fee_snapshot' => $feeSnapshot,
                'fee_agreed_by' => null,
                'fee_agreed_at' => $agreedFee === null ? null : now(),
                'parent_fee_approved_at' => null,
            ]);

            User::query()
                ->whereHas('userRole', fn ($query) => $query->where('role', 'admin'))
                ->get()
                ->each(fn (User $admin) => $admin->notify(new TeacherRequestSubmittedNotification($teacherRequest, true)));

            return redirect()->route('parent.dashboard')
                ->with('success', 'Training request updated.');
        }

        $resubmittedAt = now();

        DB::transaction(function () use ($teacherRequest, $user, $previousTeacher, $validated, $resubmittedAt): void {
            $feeQuote = app(TrainingFeeResolver::class)->resolve($validated, $previousTeacher);
            $agreedFee = $validated['parent_proposed_monthly_fee'] ?? $feeQuote['amount'] ?? null;
            $feeSnapshot = $feeQuote['snapshot'] ?? [];
            $feeSnapshot['parent_proposed_monthly_fee'] = $validated['parent_proposed_monthly_fee'] ?? null;
            $feeSnapshot['agreed_monthly_fee'] = $agreedFee;

            $teacherRequest->update([
                ...$validated,
                'email' => $validated['email'] ?? $user->email,
                'budget' => null,
                'selected_teacher_profile_id' => $previousTeacher->getKey(),
                'teacher_response_status' => 'pending',
                'teacher_responded_at' => null,
                'teacher_decline_comment' => null,
                'resubmitted_at' => $resubmittedAt,
                'training_code' => null,
                'teacher_quote_monthly_fee' => $feeQuote['amount'] ?? null,
                'teacher_proposed_monthly_fee' => null,
                'agreed_monthly_fee' => $agreedFee,
                'fee_snapshot' => $feeSnapshot,
                'fee_agreed_by' => null,
                'fee_agreed_at' => $agreedFee === null ? null : now(),
                'parent_fee_approved_at' => null,
            ]);
        });
        $teacherRequest->refresh();

        try {
            TeacherRequestResubmission::query()->create([
                'teacher_request_id' => $teacherRequest->getKey(),
                'user_id' => $user->getKey(),
                'selected_teacher_profile_id' => $previousTeacher->getKey(),
                'request_data' => $teacherRequest->only([
                    'subject',
                    'class',
                    'gender',
                    'student_count',
                    'teaching_mode',
                    'city_id',
                    'township_id',
                    'name',
                    'phone',
                    'email',
                    'address',
                    'latitude',
                    'longitude',
                    'preferred_teacher',
                    'hours_per_day',
                    'parent_proposed_monthly_fee',
                    'teacher_quote_monthly_fee',
                    'teacher_proposed_monthly_fee',
                    'agreed_monthly_fee',
                    'fee_snapshot',
                    'teaching_days',
                    'teaching_time',
                    'notes',
                    'attachment',
                ]),
                'resubmitted_at' => $resubmittedAt,
            ]);
        } catch (QueryException $exception) {
            Log::error('Training request resubmission history could not be recorded.', [
                'teacher_request_id' => $teacherRequest->getKey(),
                'error' => $exception->getMessage(),
            ]);
        }

        User::query()
            ->whereHas('userRole', fn ($query) => $query->where('role', 'admin'))
            ->get()
            ->each(fn (User $admin) => $admin->notify(new TeacherRequestResubmittedNotification($teacherRequest)));
        $user->notify(new TeacherRequestResubmittedNotification($teacherRequest));
        if ($previousTeacher->user) {
            $previousTeacher->user->notify(new TeacherRequestResubmittedNotification($teacherRequest));
        }

        if ($previousTeacher->user) {
            $previousTeacher->user->notify(new TeacherRequestSelectedNotification($teacherRequest));
        }

        return redirect()->route('parent.teacher_requests.matches', $teacherRequest)
            ->with('success', 'Training request updated and resubmitted to the selected teacher.');
    }

    private function canEditRequest(TeacherRequest $teacherRequest): bool
    {
        return $teacherRequest->status === 'pending';
    }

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

    public function approveAgreedFee(Request $request, TeacherRequest $teacherRequest): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->canAccessRoleFeature('parent'), 403, 'Only parent accounts can approve a training fee.');
        abort_unless($teacherRequest->user_id === $user->id, 404);

        $approvalResult = DB::transaction(function () use ($request, $teacherRequest, $user): string {
            $lockedRequest = TeacherRequest::query()
                ->whereKey($teacherRequest->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            abort_unless($lockedRequest->user_id === $user->id, 404);
            abort_unless(
                $lockedRequest->fee_agreed_by !== null && $lockedRequest->agreed_monthly_fee !== null,
                403,
                'There is no admin-set monthly fee to approve.'
            );
            abort_unless($lockedRequest->status !== 'rejected', 403, 'Rejected requests cannot have their fee approved.');

            $submittedFee = $request->input('agreed_monthly_fee');
            $currentFee = number_format((float) $lockedRequest->agreed_monthly_fee, 2, '.', '');
            $submittedFee = is_numeric($submittedFee)
                ? number_format((float) $submittedFee, 2, '.', '')
                : null;
            if ($submittedFee !== $currentFee) {
                return 'changed';
            }

            if ($lockedRequest->parent_fee_approved_at !== null) {
                return 'already_approved';
            }

            $lockedRequest->update(['parent_fee_approved_at' => now()]);

            return 'approved';
        });

        if ($approvalResult === 'changed') {
            return redirect()->route('parent.dashboard')
                ->with('status', 'The monthly fee changed after you opened the page. Please review the current fee before approving it.');
        }

        return back()->with(
            'success',
            $approvalResult === 'already_approved'
                ? 'You have already approved this monthly fee.'
                : 'Monthly training fee approved.',
        );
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
                ->whereDate('annual_membership_expires_at', '>=', today())
                ->whereHas('user', fn ($query) => $query
                    ->whereNotNull('email_verified_at')
                    ->whereHas('userRole', fn ($roleQuery) => $roleQuery->where('role', 'teacher')))
                ->exists();
            abort_unless($teacherCanRespond, 404, 'This teacher is no longer available.');

            if (
                $lockedRequest->selected_teacher_profile_id
                && in_array($lockedRequest->teacher_response_status, ['pending', 'accepted'], true)
                && $lockedRequest->resubmitted_at === null
            ) {
                throw ValidationException::withMessages([
                    'teacher' => 'A selected teacher must respond before you can choose another.',
                ]);
            }

            $feeQuote = app(TrainingFeeResolver::class)->resolve($lockedRequest->toArray(), $teacher);
            $agreedFee = $lockedRequest->parent_proposed_monthly_fee ?? $feeQuote['amount'] ?? null;
            $feeSnapshot = $feeQuote['snapshot'] ?? [];
            $feeSnapshot['parent_proposed_monthly_fee'] = $lockedRequest->parent_proposed_monthly_fee;
            $feeSnapshot['agreed_monthly_fee'] = $agreedFee;

            $lockedRequest->update([
                'selected_teacher_profile_id' => $teacher->id,
                'teacher_response_status' => 'pending',
                'teacher_responded_at' => null,
                'resubmitted_at' => null,
                'teacher_quote_monthly_fee' => $feeQuote['amount'] ?? null,
                'agreed_monthly_fee' => $agreedFee,
                'fee_snapshot' => $feeSnapshot,
                'fee_agreed_by' => null,
                'fee_agreed_at' => $agreedFee === null ? null : now(),
                'parent_fee_approved_at' => null,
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

        $resubmissionRequestIds = TeacherRequestResubmission::query()
            ->where('selected_teacher_profile_id', $teacher->id)
            ->latest('resubmitted_at')
            ->pluck('teacher_request_id');
        $teacherRequests = TeacherRequest::query()
            ->where(function ($query) use ($teacher, $resubmissionRequestIds): void {
                $query->where('selected_teacher_profile_id', $teacher->id)
                    ->orWhereIn('id', $resubmissionRequestIds);
            })
            ->with(['city', 'township'])
            ->orderByRaw('CASE WHEN resubmitted_at IS NOT NULL THEN 0 ELSE 1 END')
            ->latest('resubmitted_at')
            ->latest('updated_at')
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
        $walletBalance = (float) ($user->wallet()->value('balance') ?? 0);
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
        $requestNotificationActivities = $user->notifications()
            ->where('type', TeacherRequestSelectedNotification::class)
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn ($notification) => [
                'type' => 'request_notification',
                'data' => $notification->data,
                'at' => $notification->created_at,
            ]);
        $recentParentDeposits = ParentDeposit::query()
            ->with(['user', 'teacherApprover', 'verifier'])
            ->whereHas('teacherRequest', fn ($query) => $query
                ->where('selected_teacher_profile_id', $teacher->id))
            ->latest('updated_at')
            ->limit(5)
            ->get();
        $depositActivities = $recentParentDeposits->flatMap(function (ParentDeposit $deposit): array {
            $activities = [[
                'type' => 'parent_deposit',
                'event' => 'submitted',
                'data' => $deposit,
                'at' => $deposit->created_at,
            ]];

            if ($deposit->teacher_approved_at) {
                $activities[] = [
                    'type' => 'parent_deposit',
                    'event' => 'teacher_approved',
                    'data' => $deposit,
                    'at' => $deposit->teacher_approved_at,
                ];
            }

            if ($deposit->verified_at) {
                $activities[] = [
                    'type' => 'parent_deposit',
                    'event' => 'admin_reviewed',
                    'data' => $deposit,
                    'at' => $deposit->verified_at,
                ];
            }

            return $activities;
        });
        $recentTeacherPayouts = TeacherPayout::query()
            ->where('teacher_user_id', $user->id)
            ->latest()
            ->limit(5)
            ->get();
        $membershipPayments = TeacherMembershipPayment::query()
            ->with(['reviewer'])
            ->where('teacher_profile_id', $teacher->id)
            ->latest('updated_at')
            ->limit(5)
            ->get();
        $membershipActivities = $membershipPayments->flatMap(function (TeacherMembershipPayment $payment): array {
            $activities = [[
                'type' => 'teacher_membership',
                'event' => 'submitted',
                'data' => $payment,
                'at' => $payment->created_at,
            ]];

            if ($payment->reviewed_at) {
                $activities[] = [
                    'type' => 'teacher_membership',
                    'event' => 'reviewed',
                    'data' => $payment,
                    'at' => $payment->reviewed_at,
                ];
            }

            return $activities;
        });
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
        $recentTeacherActivities = collect()
            ->merge($recentSelectedTeacherRequests->map(fn ($activityRequest) => [
                'type' => 'teacher_request',
                'data' => $activityRequest,
                'at' => $activityRequest->teacher_responded_at ?? $activityRequest->updated_at,
            ]))
            ->merge($depositActivities)
            ->merge($recentTeacherPayouts->map(fn (TeacherPayout $payout) => [
                'type' => 'teacher_payout',
                'data' => $payout,
                'at' => $payout->created_at,
            ]))
            ->merge($membershipActivities)
            ->merge($requestNotificationActivities)
            ->sortByDesc('at')
            ->take(5)
            ->values();

        return view('teacher.dashboard', compact(
            'acceptedTeacherRequests',
            'recentTeacherActivities',
            'walletBalance',
        ));
    }

    public function teacherPaymentVerificationList(Request $request): View
    {
        $user = $request->user();
        abort_unless(
            $user->canAccessRoleFeature('teacher'),
            403,
            'Only approved teacher accounts can view payments.'
        );
        $teacher = $user->teacherProfile()->where('status', 'approved')->firstOrFail();

        $payments = ParentDeposit::query()
            ->leftJoin('teacher_requests', 'parent_deposits.teacher_request_id', '=', 'teacher_requests.id')
            ->leftJoin('subjects', 'teacher_requests.subject', '=', 'subjects.slug')
            ->where('teacher_requests.selected_teacher_profile_id', $teacher->id)
            ->with('user')
            ->select([
                'parent_deposits.*',
                'subjects.name as subject_name',
            ])
            ->latest('parent_deposits.payment_date')
            ->latest('parent_deposits.created_at')
            ->get();

        return view('teacher.payment_verification_list', compact('payments'));
    }

    public function approveTrainingPayment(Request $request, ParentDeposit $parentDeposit): RedirectResponse
    {
        $user = $request->user();
        abort_unless(
            $user->canAccessRoleFeature('teacher'),
            403,
            'Only approved teacher accounts can approve training payments.'
        );
        $teacher = $user->teacherProfile()->where('status', 'approved')->firstOrFail();

        $approved = DB::transaction(function () use ($parentDeposit, $teacher, $user): bool {
            $deposit = ParentDeposit::query()
                ->lockForUpdate()
                ->findOrFail($parentDeposit->id);
            $teacherRequest = TeacherRequest::query()
                ->lockForUpdate()
                ->findOrFail($deposit->teacher_request_id);

            abort_unless(
                (int) $teacherRequest->selected_teacher_profile_id === (int) $teacher->id,
                404,
            );

            if ($deposit->status !== 'pending') {
                return false;
            }

            $deposit->update([
                'status' => 'teacher_approved',
                'teacher_approved_by' => $user->id,
                'teacher_approved_at' => now(),
            ]);

            return true;
        });

        if (! $approved) {
            return back()->withErrors([
                'deposit' => 'This payment is no longer awaiting teacher approval.',
            ]);
        }

        $parentDeposit->refresh()->load('user');
        $parentDeposit->user->notify(new ParentDepositNotification($parentDeposit, 'teacher_approved'));

        User::query()
            ->whereHas('userRole', fn ($query) => $query->where('role', 'admin'))
            ->get()
            ->each(fn (User $admin) => $admin->notify(
                new ParentDepositNotification($parentDeposit, 'admin_teacher_approved')
            ));

        return back()->with('success', 'Training payment approved. It is now awaiting admin verification.');
    }

    public function acceptTeacherRequest(Request $request, TeacherRequest $teacherRequest): RedirectResponse
    {
        $validated = $request->validate([
            'teacher_proposed_monthly_fee' => ['nullable', 'numeric', 'gt:0', 'max:9999999999.99', 'decimal:0,2'],
        ]);

        return $this->respondToTeacherRequest(
            $request,
            $teacherRequest,
            'accepted',
            $validated['teacher_proposed_monthly_fee'] ?? null,
        );
    }

    public function declineTeacherRequest(Request $request, TeacherRequest $teacherRequest): RedirectResponse
    {
        $validated = $request->validate([
            'teacher_decline_comment' => ['required', 'string', 'min:3', 'max:2000'],
        ]);

        $teacherRequest->setAttribute('teacher_decline_comment', $validated['teacher_decline_comment']);

        return $this->respondToTeacherRequest($request, $teacherRequest, 'declined');
    }

    private function respondToTeacherRequest(
        Request $request,
        TeacherRequest $teacherRequest,
        string $responseStatus,
        ?float $teacherProposedMonthlyFee = null,
    ): RedirectResponse {
        $user = $request->user();
        abort_unless($user->canAccessRoleFeature('teacher'), 403, 'Only approved teacher accounts can respond to requests.');
        $teacher = $user->teacherProfile()->where('status', 'approved')->firstOrFail();

        $teacherRequest = DB::transaction(function () use ($request, $teacherRequest, $teacher, $responseStatus, $teacherProposedMonthlyFee): TeacherRequest {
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

            $response = [
                'teacher_response_status' => $responseStatus,
                'teacher_responded_at' => now(),
            ];
            if ($responseStatus === 'accepted' || $responseStatus === 'declined') {
                $response['resubmitted_at'] = null;
            }
            if ($responseStatus === 'declined') {
                $response['teacher_decline_comment'] = $request->string('teacher_decline_comment')->trim()->toString();
            }
            if ($responseStatus === 'accepted') {
                $response['training_code'] = $lockedRequest->training_code
                    ?? 'HS-TR-'.str_pad((string) $lockedRequest->getKey(), 8, '0', STR_PAD_LEFT);
                $response['teacher_proposed_monthly_fee'] = $teacherProposedMonthlyFee;
            }

            $lockedRequest->update($response);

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
            ->whereDate('annual_membership_expires_at', '>=', today())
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
            'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:-180,180'],
            'preferred_teacher' => ['nullable', 'string', 'max:255'],
            'requested_teacher_profile_id' => ['nullable', 'integer', 'exists:teacher_profiles,id'],
            'hours_per_day' => ['required', 'numeric', 'gt:0', 'max:16', 'decimal:0,2'],
            'parent_proposed_monthly_fee' => ['nullable', 'numeric', 'gt:0', 'max:9999999999.99', 'decimal:0,2'],
            'teaching_days' => ['required', 'string', 'max:255'],
            'teaching_time' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('teacher-request-attachments', 'public');
        }

        $requestedTeacherProfileId = $validated['requested_teacher_profile_id'] ?? null;
        $requestedTeacher = null;
        if ($requestedTeacherProfileId) {
            $requestedTeacher = TeacherProfile::query()
                ->whereKey($requestedTeacherProfileId)
                ->where('status', 'approved')
                ->whereDate('annual_membership_expires_at', '>=', today())
                ->first();
            abort_unless($requestedTeacher, 404, 'This teacher is no longer available.');
        }

        $feeQuote = app(TrainingFeeResolver::class)->resolve($validated, $requestedTeacher);
        $agreedFee = $validated['parent_proposed_monthly_fee'] ?? $feeQuote['amount'] ?? null;
        $feeSnapshot = $feeQuote['snapshot'] ?? [];
        $feeSnapshot['parent_proposed_monthly_fee'] = $validated['parent_proposed_monthly_fee'] ?? null;
        $feeSnapshot['agreed_monthly_fee'] = $agreedFee;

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
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'preferred_teacher' => $validated['preferred_teacher'] ?? null,
            'selected_teacher_profile_id' => $requestedTeacherProfileId,
            'hours_per_day' => $validated['hours_per_day'],
            'parent_proposed_monthly_fee' => $validated['parent_proposed_monthly_fee'] ?? null,
            'teacher_quote_monthly_fee' => $feeQuote['amount'] ?? null,
            'agreed_monthly_fee' => $agreedFee,
            'fee_snapshot' => $feeSnapshot,
            'fee_agreed_at' => $agreedFee === null ? null : now(),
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
