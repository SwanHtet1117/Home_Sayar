<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\AccountProfileController;
use App\Http\Controllers\Auth\AccountPasswordController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminTeacherController;
use App\Http\Controllers\AdminTeacherMembershipPaymentController;
use App\Http\Controllers\AdminTeacherRequestController;
use App\Http\Controllers\AdminTrainingFeeController;
use App\Http\Controllers\AdminCatalogController;
use App\Http\Controllers\AdminParentDepositController;
use App\Http\Controllers\AdminTeacherPayoutController;
use App\Http\Controllers\ParentProfileController;
use App\Http\Controllers\TeacherRequestController;
use App\Http\Controllers\TeacherProfileController;
use App\Http\Controllers\TeacherTrainingFeeController;
use App\Http\Controllers\TeacherMembershipPaymentController;
use App\Http\Controllers\TeacherPayoutController;
use App\Http\Controllers\TeacherRatingController;
use App\Models\TeacherProfile;
use App\Models\TeacherMembershipPayment;
use App\Models\ParentDeposit;
use App\Models\TeacherPayout;
use App\Models\TeacherRequest;
use App\Models\TrainingFeeRate;
use App\Models\User;
use App\Notifications\TeacherMembershipPaymentReviewedNotification;
use App\Notifications\TeacherApplicationApprovedNotification;
use App\Notifications\TeacherSelectionStatusNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes (Wrapped in 'web' middleware group for Session Support)
|--------------------------------------------------------------------------
*/
Route::middleware(['web'])->group(function () {

    // 1. Public Pages
    Route::get('/', function () { return view('home'); })->name('home');
    Route::get('/about-us', function () { return view('about_us'); })->name('about.us');
    Route::get('/events', function () { return view('events'); })->name('events');
    Route::get('/blogs', function () { return view('blogs'); })->name('blogs');
    Route::get('/teachers/faq', function () { return view('teacher.faq'); })->name('teachers.faq');

    Route::get('/parents/faq', function () { return view('parent.faq'); })->name('parents.faq');
    Route::get('/marketplace', function () { return view('marketplace'); })->name('marketplace');
    Route::get('/jobs', function () { return view('jobs'); })->name('jobs');
    Route::get('/contact-us', function () { return view('contact_us'); })->name('contact.us');
    Route::get('/parent/search/teacher', function (Request $request) {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'subject' => ['nullable', 'string', 'exists:subjects,slug'],
            'city' => ['nullable', 'integer', 'exists:cities,id'],
            'township' => ['nullable', 'integer', 'exists:townships,id'],
            'mode' => ['nullable', 'in:onsite,online'],
        ]);

        $subjects = DB::table('subjects')
            ->join('subject_categories', 'subjects.category_id', '=', 'subject_categories.id')
            ->select('subjects.*', 'subject_categories.name as category_name')
            ->orderBy('subject_categories.name')
            ->orderBy('subjects.name')
            ->get();
        $cities = DB::table('cities')->orderBy('name')->get();
        $townships = DB::table('townships')->orderBy('name')->get();

        $teachersQuery = TeacherProfile::query()
            ->where('status', 'approved')
            ->whereDate('annual_membership_expires_at', '>=', today())
            ->whereHas('user', fn ($query) => $query
                ->whereNotNull('email_verified_at')
                ->whereHas('userRole', fn ($roleQuery) => $roleQuery->where('role', 'teacher')))
            ->with([
                'city',
                'township',
                'teacherLevel',
                'trainingFeeRates.subject',
                'trainingFeeRates.schoolClass',
            ]);

        if (! empty($filters['q'])) {
            $search = $filters['q'];
            $teachersQuery->where(function ($query) use ($search): void {
                $query->where('teacher_code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('degree', 'like', "%{$search}%")
                    ->orWhere('university_school', 'like', "%{$search}%")
                    ->orWhere('other_subjects', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['subject'])) {
            $subjectId = (int) DB::table('subjects')->where('slug', $filters['subject'])->value('id');
            $teachersQuery->where(function ($query) use ($subjectId): void {
                $query->whereJsonContains('preferred_subject_ids', (string) $subjectId)
                    ->orWhereJsonContains('preferred_subject_ids', $subjectId);
            });
        }

        if (! empty($filters['city'])) {
            $cityTownshipIds = DB::table('townships')
                ->where('city_id', $filters['city'])
                ->pluck('id');

            $teachersQuery->where(function ($query) use ($filters, $cityTownshipIds): void {
                $query->where('city_id', $filters['city']);
                foreach ($cityTownshipIds as $townshipId) {
                    $query->orWhereJsonContains('preferred_township_ids', (string) $townshipId)
                        ->orWhereJsonContains('preferred_township_ids', $townshipId);
                }
            });
        }

        if (! empty($filters['township'])) {
            $townshipId = (int) $filters['township'];
            $teachersQuery->where(function ($query) use ($townshipId): void {
                $query->where('township_id', $townshipId)
                    ->orWhereJsonContains('preferred_township_ids', (string) $townshipId)
                    ->orWhereJsonContains('preferred_township_ids', $townshipId);
            });
        }

        if (! empty($filters['mode'])) {
            $teachersQuery->whereJsonContains('teaching_modes', $filters['mode']);
        }

        $teachersQuery->withAvg('ratings', 'rating')
            ->withCount('ratings');
        $teachers = $teachersQuery
            ->orderByRaw('COALESCE(ratings_avg_rating, 0) DESC')
            ->orderByDesc('ratings_count')
            ->latest()
            ->paginate(12)
            ->withQueryString();
        $teacherProfiles = $teachers->getCollection();
        $teacherLevelIds = $teacherProfiles->pluck('teacher_level_id')->filter()->unique()->values();
        $defaultTrainingFeeRates = TrainingFeeRate::query()
            ->with(['subject', 'schoolClass', 'teacherLevel'])
            ->whereNull('teacher_profile_id')
            ->where('rate_type', TrainingFeeRate::TYPE_DEFAULT)
            ->where(function ($query) use ($teacherLevelIds): void {
                $query->whereNull('teacher_level_id');
                if ($teacherLevelIds->isNotEmpty()) {
                    $query->orWhereIn('teacher_level_id', $teacherLevelIds);
                }
            })
            ->get();
        foreach ($teacherProfiles as $teacher) {
            $subjectIds = collect($teacher->preferred_subject_ids ?? [])->map(fn ($id) => (int) $id);
            $classIds = collect($teacher->preferred_class_ids ?? [])->map(fn ($id) => (int) $id);
            $defaultRates = $defaultTrainingFeeRates->filter(fn (TrainingFeeRate $rate): bool => $subjectIds->contains((int) $rate->subject_id)
                && $classIds->contains((int) $rate->class_id)
                && ($rate->teacher_level_id === null || (int) $rate->teacher_level_id === (int) $teacher->teacher_level_id));
            $teacherRates = $teacher->trainingFeeRates->filter(fn (TrainingFeeRate $rate): bool => $subjectIds->contains((int) $rate->subject_id)
                && $classIds->contains((int) $rate->class_id));
            $teacher->setAttribute(
                'display_training_fee_rates',
                $teacherRates->concat($defaultRates)
                    ->sortBy(fn (TrainingFeeRate $rate): string => implode('|', [
                        $rate->subject?->name ?? '',
                        $rate->schoolClass?->name ?? '',
                        $rate->teaching_mode ?? '',
                        (string) $rate->hours_per_day,
                        (string) $rate->student_count,
                    ]))
                    ->values(),
            );
        }
        $subjectIds = $teachers->getCollection()
            ->flatMap(fn (TeacherProfile $teacher) => $teacher->preferred_subject_ids ?? [])
            ->unique()
            ->values();
        $classIds = $teachers->getCollection()
            ->flatMap(fn (TeacherProfile $teacher) => $teacher->preferred_class_ids ?? [])
            ->unique()
            ->values();
        $townshipIds = $teachers->getCollection()
            ->flatMap(fn (TeacherProfile $teacher) => $teacher->preferred_township_ids ?? [])
            ->unique()
            ->values();
        $subjectNames = DB::table('subjects')->whereIn('id', $subjectIds)->pluck('name', 'id');
        $classNames = DB::table('classes')->whereIn('id', $classIds)->pluck('name', 'id');
        $townshipNames = DB::table('townships')->whereIn('id', $townshipIds)->pluck('name', 'id');

        return view('parent.search_teacher', compact(
            'subjects',
            'cities',
            'townships',
            'teachers',
            'filters',
            'subjectNames',
            'classNames',
            'townshipNames'
        ));
    })->name('parent.search_teacher');
    Route::middleware(['auth', 'verified'])->group(function () {
        Route::get('/parent/feedback', function (Request $request) {
            abort_unless(
                $request->user()->canAccessRoleFeature('parent'),
                403,
                'Only parent accounts can access the parent feedback page.'
            );

            return view('feedback.parent_feedback');
        })->name('parent.feedback');

        Route::get('/teacher/feedback', function (Request $request) {
            abort_unless(
                $request->user()->canAccessRoleFeature('teacher'),
                403,
                'Only teacher accounts can access the teacher feedback page.'
            );

            return view('feedback.teacher_feedback');
        })->name('teacher.feedback');
    });

    // 2. Authentication Routes (Guest Only)
    Route::middleware('guest')->group(function () {
        Route::get('/login', function () { return view('authentication.login'); })->name('login');
        Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:6,1')->name('login.store');
        Route::get('/login/otp', [LoginController::class, 'showOtpForm'])->name('login.otp');
        Route::post('/login/otp', [LoginController::class, 'verifyOtp'])->middleware('throttle:10,1')->name('login.otp.verify');
        Route::post('/login/otp/resend', [LoginController::class, 'resendOtp'])->middleware('throttle:6,1')->name('login.otp.resend');

        Route::get('/register', function () { return view('authentication.register'); })->name('register');
        Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

        Route::get('/password/reset', function () { return view('authentication.password_reset'); })->name('password.request');
        Route::post('/password/reset', [PasswordResetController::class, 'sendResetLink'])->middleware('throttle:6,1')->name('password.email');
        Route::get('/password/reset/verify', function () { return view('authentication.password_reset_email_verify'); })->name('password.reset.email.verify');
        Route::get('/password/reset/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
        Route::post('/password/reset/update', [PasswordResetController::class, 'reset'])->middleware('throttle:10,1')->name('password.update');
    });

    // 3. Email Verification Routes
    Route::middleware('auth')->group(function () {
        Route::get('/email/verify', function () { return view('authentication.verify_email'); })->name('verification.notice');
        Route::post('/email/verification-notification', function (Request $request) {
            $request->user()->sendEmailVerificationNotification();
            return back()->with('status', 'verification-link-sent');
        })->middleware('throttle:6,1')->name('verification.send');
    });

    Route::get('/email/verify/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['auth', 'signed'])
        ->name('verification.verify');

    // 4. Authenticated Protected Routes (Requires Login)
    Route::middleware('auth')->group(function () {
        Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
        Route::get('/notifications/feed', function (Request $request) {
            $user = $request->user();
            $reviewedPayments = TeacherMembershipPayment::query()
                ->where('user_id', $user->getKey())
                ->whereIn('status', ['approved', 'rejected'])
                ->get();

            if ($reviewedPayments->isNotEmpty()) {
                $notifiedPaymentIds = $user->notifications()
                    ->where('type', TeacherMembershipPaymentReviewedNotification::class)
                    ->get(['data'])
                    ->map(fn ($notification) => (string) ($notification->data['teacher_membership_payment_id'] ?? ''))
                    ->all();

                foreach ($reviewedPayments as $payment) {
                    if (! in_array((string) $payment->getKey(), $notifiedPaymentIds, true)) {
                        $user->notify(new TeacherMembershipPaymentReviewedNotification($payment));
                        $notifiedPaymentIds[] = (string) $payment->getKey();
                    }
                }
            }

            if ($user->role === 'teacher') {
                $approvedProfile = TeacherProfile::query()
                    ->where('user_id', $user->getKey())
                    ->where('status', 'approved')
                    ->first();

                if ($approvedProfile) {
                    $hasApprovalNotification = $user->notifications()
                        ->where('type', TeacherApplicationApprovedNotification::class)
                        ->get(['data'])
                        ->contains(
                            fn ($notification) => (string) ($notification->data['teacher_profile_id'] ?? '')
                                === (string) $approvedProfile->getKey(),
                        );

                    if (! $hasApprovalNotification) {
                        $user->notify(new TeacherApplicationApprovedNotification($approvedProfile));
                    }
                }
            }

            $notifications = $user->notifications()->latest()->limit(8)->get();

            return response()->json([
                'unreadCount' => $user->unreadNotifications()->count(),
                'html' => view('partials.notification_items', compact('notifications'))->render(),
            ]);
        })->name('notifications.feed');
        Route::post('/notifications/read-all', function (Request $request) {
            $request->user()->unreadNotifications()->update(['read_at' => now()]);

            return back();
        })->name('notifications.read-all');
        Route::post('/notifications/{notification}/read', function (Request $request, string $notification) {
            $userNotification = $request->user()->notifications()->whereKey($notification)->firstOrFail();
            $userNotification->markAsRead();

            return back();
        })->name('notifications.read');
        Route::get('/account/profile', [AccountProfileController::class, 'edit'])->name('account.profile.edit');
        Route::put('/account/profile', [AccountProfileController::class, 'update'])->name('account.profile.update');
        Route::get('/account/settings/password', [AccountPasswordController::class, 'edit'])->name('account.password.edit');
        Route::put('/account/settings/password', [AccountPasswordController::class, 'update'])->name('account.password.update');

        // Admin Routes
        Route::get('/admin/dashboard', function (Request $request) {
            if (! $request->user()->hasVerifiedEmail()) {
                return redirect()->route('verification.notice');
            }

            abort_unless(
                $request->user()->role === 'admin',
                403,
                'Only verified admin users can access the admin dashboard.'
            );

            $users = User::with('userRole')->latest()->take(5)->get();
            $recentTeachers = TeacherProfile::query()
                ->with(['user', 'city', 'township'])
                ->latest()
                ->limit(5)
                ->get();
            $recentTeacherSubjectIds = $recentTeachers
                ->flatMap(fn (TeacherProfile $profile) => $profile->preferred_subject_ids ?? [])
                ->filter()
                ->unique()
                ->values();
            $recentTeacherSubjects = DB::table('subjects')
                ->whereIn('id', $recentTeacherSubjectIds)
                ->pluck('name', 'id');
            $totalApplicants = TeacherProfile::query()->count();
            $totalTeacherRequests = TeacherRequest::query()->count();
            $pendingTeacherRequests = TeacherRequest::query()->where('status', 'pending')->count();
            $walletBalance = (float) ($request->user()->wallet()->value('balance') ?? 0);
            $recentTeacherRequests = TeacherRequest::query()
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
                ->latest('teacher_requests.created_at')
                ->limit(5)
                ->get();
            $recentParentDeposits = ParentDeposit::query()
                ->with(['user', 'teacherApprover', 'verifier'])
                ->latest('updated_at')
                ->limit(5)
                ->get();
            $recentParentDepositActivities = $recentParentDeposits->flatMap(function (ParentDeposit $deposit): array {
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
                ->latest()
                ->limit(5)
                ->get();
            $recentMembershipPayments = TeacherMembershipPayment::query()
                ->with(['user', 'teacherProfile', 'reviewer'])
                ->latest('updated_at')
                ->limit(5)
                ->get();
            $recentMembershipActivities = $recentMembershipPayments->flatMap(function (TeacherMembershipPayment $payment): array {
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
            $recentAdminActivities = collect()
                ->merge($recentTeacherRequests->map(fn ($activity) => [
                    'type' => 'teacher_request',
                    'data' => $activity,
                    'at' => $activity->resubmitted_at
                        ?? $activity->teacher_responded_at
                        ?? $activity->updated_at
                        ?? $activity->created_at,
                ]))
                ->merge($recentParentDepositActivities)
                ->merge($recentTeacherPayouts->map(fn ($payout) => [
                    'type' => 'teacher_payout',
                    'data' => $payout,
                    'at' => $payout->created_at,
                ]))
                ->merge($recentMembershipActivities)
                ->sortByDesc('at')
                ->take(5)
                ->values();

            return view('admin.dashboard', compact(
                'users',
                'recentTeachers',
                'recentTeacherSubjects',
                'totalApplicants',
                'totalTeacherRequests',
                'pendingTeacherRequests',
                'walletBalance',
                'recentTeacherRequests',
                'recentAdminActivities',
            ));
        })->name('admin.dashboard');
        Route::get('/admin/catalog', [AdminCatalogController::class, 'index'])->name('admin.catalog.index');
        Route::post('/admin/catalog/courses', [AdminCatalogController::class, 'storeSubject'])->name('admin.catalog.subjects.store');
        Route::patch('/admin/catalog/courses/{subject}', [AdminCatalogController::class, 'updateSubject'])->name('admin.catalog.subjects.update');
        Route::delete('/admin/catalog/courses/{subject}', [AdminCatalogController::class, 'deleteSubject'])->name('admin.catalog.subjects.delete');
        Route::post('/admin/catalog/classes', [AdminCatalogController::class, 'storeClass'])->name('admin.catalog.classes.store');
        Route::patch('/admin/catalog/classes/{schoolClass}', [AdminCatalogController::class, 'updateClass'])->name('admin.catalog.classes.update');
        Route::delete('/admin/catalog/classes/{schoolClass}', [AdminCatalogController::class, 'deleteClass'])->name('admin.catalog.classes.delete');
        Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users');
        Route::patch('/admin/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('admin.users.role');
        Route::patch('/admin/users/{user}/ban', [AdminUserController::class, 'ban'])->name('admin.users.ban');
        Route::patch('/admin/users/{user}/unban', [AdminUserController::class, 'unban'])->name('admin.users.unban');
        Route::delete('/admin/users/{user}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');
        Route::get('/admin/teacher_verification', function () { return view('admin.teacher_verification'); })->name('admin.teacher_verification');
        Route::get('/admin/payment-verification-list', [AdminParentDepositController::class, 'index'])
            ->name('admin.payment.verification.list');
        Route::patch('/admin/parent-deposits/{parentDeposit}/verify', [AdminParentDepositController::class, 'review'])
            ->name('admin.parent-deposits.review');
        Route::get('/admin/training-fees', [AdminTrainingFeeController::class, 'index'])
            ->name('admin.training-fees.index');
        Route::post('/admin/training-fees/levels', [AdminTrainingFeeController::class, 'storeLevel'])
            ->name('admin.training-fees.levels.store');
        Route::patch('/admin/training-fees/levels/{level}', [AdminTrainingFeeController::class, 'updateLevel'])
            ->name('admin.training-fees.levels.update');
        Route::delete('/admin/training-fees/levels/{level}', [AdminTrainingFeeController::class, 'deleteLevel'])
            ->name('admin.training-fees.levels.delete');
        Route::post('/admin/training-fees/assign-level', [AdminTrainingFeeController::class, 'assignLevel'])
            ->name('admin.training-fees.levels.assign');
        Route::post('/admin/training-fees/rates', [AdminTrainingFeeController::class, 'storeRate'])
            ->name('admin.training-fees.rates.store');
        Route::patch('/admin/training-fees/rates/{rate}', [AdminTrainingFeeController::class, 'updateRate'])
            ->name('admin.training-fees.rates.update');
        Route::delete('/admin/training-fees/rates/{rate}', [AdminTrainingFeeController::class, 'deleteRate'])
            ->name('admin.training-fees.rates.delete');
        Route::get('/admin/teacher-payouts/create', [AdminTeacherPayoutController::class, 'create'])
            ->name('admin.teacher-payouts.create');
        Route::post('/admin/teacher-payouts', [AdminTeacherPayoutController::class, 'store'])
            ->name('admin.teacher-payouts.store');
        Route::get('/admin/parent-deposits/{parentDeposit}/receipt', [AdminParentDepositController::class, 'downloadReceipt'])
            ->name('admin.parent-deposits.receipt');
        Route::get('/admin/teacher_list', [AdminTeacherController::class, 'index'])->name('admin.teacher_list');
        Route::get('/admin/teachers/{profile}', [AdminTeacherController::class, 'show'])->name('admin.teachers.show');
        Route::get('/admin/teachers/{profile}/documents/{document}', [AdminTeacherController::class, 'downloadDocument'])
            ->where('document', 'nrc(?:-[0-9]+)?|degree(?:-[0-9]+)?|household-[0-9]+|other-[0-9]+|certificate-[0-9]+')
            ->name('admin.teachers.documents.download');
        Route::patch('/admin/teachers/{profile}/approve', [AdminTeacherController::class, 'approve'])->name('admin.teachers.approve');
        Route::patch('/admin/teachers/{profile}/reject', [AdminTeacherController::class, 'reject'])->name('admin.teachers.reject');
        Route::patch('/admin/teacher-membership-payments/{payment}/review', [AdminTeacherMembershipPaymentController::class, 'review'])
            ->name('admin.teacher-membership-payments.review');
        Route::get('/admin/teacher-membership-payments/{payment}/receipt', [AdminTeacherMembershipPaymentController::class, 'downloadReceipt'])
            ->name('admin.teacher-membership-payments.receipt');
        Route::get('/admin/teacher_request_list', [AdminTeacherRequestController::class, 'index'])->name('admin.teacher_request_list');
        Route::patch('/admin/teacher-requests/{teacherRequest}/approve', [AdminTeacherRequestController::class, 'approve'])
            ->name('admin.teacher_requests.approve');
        Route::patch('/admin/teacher-requests/{teacherRequest}/fee', [AdminTeacherRequestController::class, 'agreeFee'])
            ->name('admin.teacher_requests.fee');
        Route::get('/admin/teacher-requests/{teacherRequest}/attachment', [AdminTeacherRequestController::class, 'downloadAttachment'])
            ->name('admin.teacher_requests.attachment');
        Route::get('/admin/attendance-verification', function () { return view('admin.attendance_verification'); })->name('admin.attendance.verification');
        Route::get('/admin/feedback/list', function () { return view('admin.feedback_list'); })->name('admin.feedback.list');
        Route::get('/admin/teacher/rating/list', function () { return view('admin.teacher_rating_list'); })->name('admin.teacher.rating.list');

        // Parent Routes
        Route::get('/parent/dashboard', function (Request $request) {
            if (! $request->user()->hasVerifiedEmail()) {
                return redirect()->route('verification.notice');
            }

            abort_unless(
                $request->user()->canAccessRoleFeature('parent'),
                403,
                'Only verified parent users can access the parent dashboard.'
            );

            $userId = $request->user()->id;
            $totalRequests = TeacherRequest::query()->where('user_id', $userId)->count();
            $pendingRequests = TeacherRequest::query()
                ->where('user_id', $userId)
                ->where('status', 'pending')
                ->count();
            $approvedRequests = TeacherRequest::query()
                ->where('user_id', $userId)
                ->where('status', 'approved')
                ->count();
            $totalPayments = ParentDeposit::query()
                ->where('user_id', $userId)
                ->where('status', 'approved')
                ->sum('amount');
            $recentTeacherRequestsQuery = TeacherRequest::query()
                ->leftJoin('subjects', 'teacher_requests.subject', '=', 'subjects.slug')
                ->leftJoin('classes', 'teacher_requests.class', '=', 'classes.slug')
                ->leftJoin('cities', 'teacher_requests.city_id', '=', 'cities.id')
                ->leftJoin('townships', 'teacher_requests.township_id', '=', 'townships.id')
                ->leftJoin('teacher_profiles as selected_teacher_profiles', 'teacher_requests.selected_teacher_profile_id', '=', 'selected_teacher_profiles.id')
                ->where('teacher_requests.user_id', $userId)
                ->select([
                    'teacher_requests.*',
                    'subjects.name as subject_name',
                    'classes.name as class_name',
                    'cities.name as city_name',
                    'townships.name as township_name',
                    'selected_teacher_profiles.name as selected_teacher_name',
                    'selected_teacher_profiles.teacher_code as selected_teacher_code',
                ]);
            $recentTeacherRequests = (clone $recentTeacherRequestsQuery)
                ->latest('teacher_requests.created_at')
                ->limit(5)
                ->get();
            $recentTeacherActivities = (clone $recentTeacherRequestsQuery)
                ->latest('teacher_requests.updated_at')
                ->limit(5)
                ->get();
            $requestNotificationActivities = $request->user()->notifications()
                ->where('type', TeacherSelectionStatusNotification::class)
                ->latest()
                ->limit(5)
                ->get()
                ->map(fn ($notification) => [
                    'type' => 'request_notification',
                    'data' => $notification->data,
                    'at' => $notification->created_at,
                ]);
            $recentDeposits = ParentDeposit::query()
                ->with(['teacherApprover', 'verifier'])
                ->where('user_id', $userId)
                ->latest('updated_at')
                ->limit(5)
                ->get();
            $paymentHistory = ParentDeposit::query()
                ->leftJoin('teacher_requests', 'parent_deposits.teacher_request_id', '=', 'teacher_requests.id')
                ->leftJoin('subjects', 'teacher_requests.subject', '=', 'subjects.slug')
                ->leftJoin('teacher_profiles as payment_teacher_profiles', 'teacher_requests.selected_teacher_profile_id', '=', 'payment_teacher_profiles.id')
                ->where('parent_deposits.user_id', $userId)
                ->select([
                    'parent_deposits.*',
                    'subjects.name as subject_name',
                    'payment_teacher_profiles.name as selected_teacher_name',
                    'payment_teacher_profiles.teacher_code as selected_teacher_code',
                ])
                ->latest('parent_deposits.payment_date')
                ->latest('parent_deposits.created_at')
                ->get();
            $recentActivities = $recentTeacherActivities
                ->map(fn ($activity) => [
                    'type' => 'teacher_request',
                    'data' => $activity,
                    'at' => $activity->teacher_responded_at
                        ?? ($activity->selected_teacher_profile_id ? $activity->updated_at : $activity->created_at),
                ])
                ->merge($recentDeposits->flatMap(function (ParentDeposit $deposit): array {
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
                }))
                ->merge($requestNotificationActivities)
                ->sortByDesc('at')
                ->take(5)
                ->values();

            return view('parent.dashboard', compact(
                'totalRequests',
                'pendingRequests',
                'approvedRequests',
                'totalPayments',
                'recentTeacherRequests',
                'recentActivities',
                'paymentHistory',
            ));
        })->name('parent.dashboard');
        Route::get('/parent/profile/create', function (Request $request) {
            if (! $request->user()->hasVerifiedEmail()) {
                return redirect()->route('verification.notice');
            }

            abort_unless(
                $request->user()->canApplyForRole('parent')
                    && in_array($request->user()->role, ['basic', 'teacher'], true),
                403,
                'Only verified basic or teacher accounts can apply for a parent profile.'
            );

            $cities = DB::table('cities')->orderBy('name')->get();
            $townships = DB::table('townships')->orderBy('name')->get();

            return view('parent.profile_create', compact('cities', 'townships'));
        })->name('parent.profile.create');
        Route::post('/parent/profile/create', [ParentProfileController::class, 'store'])->name('parent.profile.store');
        Route::get('/parent/profile/settings', [ParentProfileController::class, 'edit'])->name('parent.profile.settings');
        Route::put('/parent/profile/settings', [ParentProfileController::class, 'update'])->name('parent.profile.update');
        Route::get('/parent/teacher_request', function (Request $request) {
            if (! $request->user()->hasVerifiedEmail()) {
                return redirect()->route('verification.notice');
            }

            abort_unless(
                $request->user()->canAccessRoleFeature('parent'),
                403,
                'Only parent accounts can request training.'
            );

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
            $requestedTeacherProfileId = $request->integer('requested_teacher_profile_id') ?: null;
            $preferredTeacher = null;
            if ($requestedTeacherProfileId) {
                $preferredTeacher = TeacherProfile::query()
                    ->whereKey($requestedTeacherProfileId)
                    ->where('status', 'approved')
                    ->whereDate('annual_membership_expires_at', '>=', today())
                    ->value('name');
                abort_unless($preferredTeacher, 404, 'This teacher is no longer available.');
            }
            $requestSubject = $request->string('subject')->toString() ?: null;
            $requestMode = $request->string('mode')->toString() ?: null;

            return view('parent.teacher_request', compact(
                'subjects',
                'classes',
                'cities',
                'townships',
                'preferredTeacher',
                'requestedTeacherProfileId',
                'requestSubject',
                'requestMode',
            ));
        })->name('parent.teacher_request');
        Route::post('/parent/teacher_request', [TeacherRequestController::class, 'store'])->name('parent.teacher_request.store');
        Route::get('/parent/teacher-requests/{teacherRequest}/edit', [TeacherRequestController::class, 'edit'])
            ->name('parent.teacher_requests.edit');
        Route::post('/parent/teacher-requests/{teacherRequest}/resubmit', [TeacherRequestController::class, 'update'])
            ->name('parent.teacher_requests.update');
        Route::delete('/parent/teacher-requests/{teacherRequest}', [TeacherRequestController::class, 'destroy'])
            ->name('parent.teacher_requests.destroy');
        Route::get('/parent/teacher-requests/{teacherRequest}/matches', [TeacherRequestController::class, 'matches'])
            ->name('parent.teacher_requests.matches');
        Route::post('/parent/teacher-requests/{teacherRequest}/teachers/{teacher}/select', [TeacherRequestController::class, 'chooseTeacher'])
            ->name('parent.teacher_requests.choose');
        Route::get('/teacher/profile/submit', function (Request $request) {
            if (! $request->user()->hasVerifiedEmail()) {
                return redirect()->route('verification.notice');
            }

            abort_unless(
                $request->user()->canApplyForTeacherProfile(),
                403,
                'A teacher application is already pending or approved. You can apply again only after it is rejected.'
            );

            $subjects = DB::table('subjects')
                ->join('subject_categories', 'subjects.category_id', '=', 'subject_categories.id')
                ->select('subjects.*', 'subject_categories.name as category_name')
                ->orderBy('subject_categories.name')
                ->orderBy('subjects.name')
                ->get();
            $classes = DB::table('classes')
                ->leftJoin('class_groups', 'classes.group_id', '=', 'class_groups.id')
                ->select('classes.*', 'class_groups.name as group_name')
                ->orderBy('class_groups.sort_order')
                ->orderBy('class_groups.name')
                ->orderBy('classes.sort_order')
                ->get();
            $cities = DB::table('cities')->orderBy('name')->get();
            $townships = DB::table('townships')->orderBy('name')->get();

            return view('teacher.profile_submit', compact('subjects', 'classes', 'cities', 'townships'));
        })->name('teacher.profile.submit');
        Route::get('/parent/deposit/setup', fn () => redirect()->route('parent.teacher.acceptance.confirm'))
            ->name('parent.deposit.setup');
        Route::post('/parent/deposit/setup', fn () => redirect()->route('parent.teacher.acceptance.confirm'))
            ->name('parent.deposit.store');
        Route::get('/parent/teacher/rating', [TeacherRatingController::class, 'index'])
            ->middleware('verified')
            ->name('parent.teacher.rating');
        Route::post('/parent/teacher/rating', [TeacherRatingController::class, 'store'])
            ->middleware('verified')
            ->name('parent.teacher.rating.store');
        Route::get('/parent/teacher/acceptance/confirm', [TeacherRequestController::class, 'parentAcceptanceConfirm'])
            ->name('parent.teacher.acceptance.confirm');
        Route::patch('/parent/teacher-requests/{teacherRequest}/fee-approval', [TeacherRequestController::class, 'approveAgreedFee'])
            ->name('parent.teacher_requests.fee.approve');
        Route::get('/parent/attendance/tracking', function () { return view('parent.attendance_tracking'); })->name('parent.attendance.tracking');
        Route::get('/parent/student/performance', function () { return view('parent.student_performance'); })->name('parent.student.performance');
        Route::get('/parent/chat', function () { return view('chat.index'); })->name('parent.chat');

        // Teacher Routes
        Route::get('/teacher/dashboard', [TeacherRequestController::class, 'teacherDashboard'])->name('teacher.dashboard');
        Route::post('/teacher/profile/submit', [TeacherProfileController::class, 'store'])->middleware('verified')->name('teacher.profile.store');
        Route::put('/teacher/profile/edit', [TeacherProfileController::class, 'update'])->middleware('verified')->name('teacher.profile.update');
        Route::post('/teacher/membership-payments', [TeacherMembershipPaymentController::class, 'store'])
            ->middleware('verified')
            ->name('teacher.membership-payments.store');
        Route::post('/teacher/profile/photo', [TeacherProfileController::class, 'updatePhoto'])->middleware('verified')->name('teacher.profile.photo.update');
        Route::get('/teacher/profile/documents/{document}', [TeacherProfileController::class, 'downloadOwnDocument'])
            ->where('document', 'nrc(?:-[0-9]+)?|degree(?:-[0-9]+)?|household-[0-9]+|other-[0-9]+|certificate-[0-9]+')
            ->name('teacher.profile.documents.download');
        Route::delete('/teacher/profile/documents/{document}', [TeacherProfileController::class, 'deleteOwnDocument'])
            ->where('document', 'nrc(?:-[0-9]+)?|degree(?:-[0-9]+)?|household-[0-9]+|other-[0-9]+|certificate-[0-9]+')
            ->name('teacher.profile.documents.delete');
        Route::get('/teacher/profile/detail', function (Request $request) {
            $profile = $request->user()?->teacherProfile()
                ->with(['city', 'township', 'membershipPayments.reviewer'])
                ->withAvg('ratings', 'rating')
                ->withCount('ratings')
                ->first();
            $subjects = $profile
                ? DB::table('subjects')->whereIn('id', $profile->preferred_subject_ids ?? [])->pluck('name')
                : collect();
            $classes = $profile
                ? DB::table('classes')
                    ->whereIn('id', $profile->preferred_class_ids ?? [])
                    ->orderBy('sort_order')
                    ->orderBy('name')
                    ->pluck('name')
                : collect();
            $preferredTownships = $profile
                ? DB::table('townships')->whereIn('id', $profile->preferred_township_ids ?? [])->pluck('name')
                : collect();
            $youtubeId = null;
            $teachingVideoUrl = $profile?->teaching_video;

            if ($teachingVideoUrl) {
                $parts = parse_url($teachingVideoUrl);
                $host = strtolower($parts['host'] ?? '');
                parse_str($parts['query'] ?? '', $query);

                if (str_contains($host, 'youtu.be')) {
                    $youtubeId = trim($parts['path'] ?? '', '/');
                } elseif (str_contains($host, 'youtube.com') || str_contains($host, 'youtube-nocookie.com')) {
                    if (! empty($query['v'])) {
                        $youtubeId = $query['v'];
                    } elseif (preg_match('#/(?:embed|shorts)/([^/?]+)#', $parts['path'] ?? '', $matches)) {
                        $youtubeId = $matches[1];
                    }
                }
            }

            $payoutMethodLabels = [
                'kpay' => 'KPay',
                'cb_pay' => 'CB Pay',
                'aya_pay' => 'AYA Pay',
                'bank_transfer' => 'Bank transfer',
                'other' => 'Other',
            ];
            $payoutMethod = $profile?->payout_payment_method;
            $payoutMethodLabel = $payoutMethod
                ? ($payoutMethodLabels[$payoutMethod] ?? ucfirst(str_replace('_', ' ', $payoutMethod)))
                : 'Not provided';
            $hasPayoutDetails = (bool) (
                $payoutMethod
                || $profile?->payout_account_name
                || $profile?->payout_account_number
                || $profile?->payout_bank_name
                || $profile?->payout_other_details
            );
            $uploadedDocumentCount = count($profile?->nrc_file ?? [])
                + count($profile?->degree_file ?? [])
                + count($profile?->household_registration_file ?? [])
                + count($profile?->other_files ?? [])
                + count($profile?->other_certificates ?? []);

            return view('teacher.profile_detail', compact(
                'profile',
                'subjects',
                'classes',
                'preferredTownships',
                'teachingVideoUrl',
                'youtubeId',
                'payoutMethodLabel',
                'hasPayoutDetails',
                'uploadedDocumentCount',
            ));
        })->name('teacher.profile.detail');
        Route::get('/teacher/profile/edit', function (Request $request) {
            $profile = $request->user()?->teacherProfile()->first();
            $teachingVideoUrl = $profile?->teaching_video;
            $youtubeId = null;

            if ($teachingVideoUrl) {
                $parts = parse_url($teachingVideoUrl);
                $host = strtolower($parts['host'] ?? '');
                parse_str($parts['query'] ?? '', $query);

                if (str_contains($host, 'youtu.be')) {
                    $youtubeId = trim($parts['path'] ?? '', '/');
                } elseif (str_contains($host, 'youtube.com') || str_contains($host, 'youtube-nocookie.com')) {
                    if (! empty($query['v'])) {
                        $youtubeId = $query['v'];
                    } elseif (preg_match('#/(?:embed|shorts)/([^/?]+)#', $parts['path'] ?? '', $matches)) {
                        $youtubeId = $matches[1];
                    }
                }
            }

            $subjects = DB::table('subjects')
                ->join('subject_categories', 'subjects.category_id', '=', 'subject_categories.id')
                ->select('subjects.*', 'subject_categories.name as category_name')
                ->orderBy('subject_categories.name')
                ->orderBy('subjects.name')
                ->get();
            $classes = DB::table('classes')
                ->leftJoin('class_groups', 'classes.group_id', '=', 'class_groups.id')
                ->select('classes.*', 'class_groups.name as group_name')
                ->orderBy('class_groups.sort_order')
                ->orderBy('class_groups.name')
                ->orderBy('classes.sort_order')
                ->get();
            $cities = DB::table('cities')->orderBy('name')->get();
            $townships = DB::table('townships')->orderBy('name')->get();

            return view('teacher.profile_edit', compact(
                'profile',
                'subjects',
                'classes',
                'cities',
                'townships',
                'teachingVideoUrl',
                'youtubeId'
            ));
        })->name('teacher.profile.edit');
        Route::get('/teacher/training-fees', [TeacherTrainingFeeController::class, 'index'])
            ->name('teacher.training-fees.index');
        Route::post('/teacher/training-fees', [TeacherTrainingFeeController::class, 'store'])
            ->name('teacher.training-fees.store');
        Route::get('/teacher/training-fees/{rate}/edit', [TeacherTrainingFeeController::class, 'edit'])
            ->name('teacher.training-fees.edit');
        Route::put('/teacher/training-fees/{rate}', [TeacherTrainingFeeController::class, 'update'])
            ->name('teacher.training-fees.update');
        Route::delete('/teacher/training-fees/{rate}', [TeacherTrainingFeeController::class, 'delete'])
            ->name('teacher.training-fees.delete');
        Route::get('/teacher/parent/requests', [TeacherRequestController::class, 'teacherRequests'])->name('teacher.parent.requests');
        Route::patch('/teacher/parent/requests/{teacherRequest}/accept', [TeacherRequestController::class, 'acceptTeacherRequest'])
            ->name('teacher.parent.requests.accept');
        Route::patch('/teacher/parent/requests/{teacherRequest}/decline', [TeacherRequestController::class, 'declineTeacherRequest'])
            ->name('teacher.parent.requests.decline');
        Route::get('/teacher/check-in-out', function () { return view('teacher.check_in_out'); })->name('teacher.check.in.out');
        Route::get('/teacher/attendance/tracking', function () { return view('teacher.attendance_tracking'); })->name('teacher.attendance.tracking');
        Route::get('/teacher/student/performance', function () { return view('teacher.student_performance'); })->name('teacher.student.performance');
        Route::get('/teacher/payment/verification/list', [TeacherRequestController::class, 'teacherPaymentVerificationList'])
            ->name('teacher.payment.verification.list');
        Route::get('/teacher/payout-history', [TeacherPayoutController::class, 'index'])
            ->name('teacher.payouts.history');
        Route::get('/teacher/payouts/{teacherPayout}/receipt', [TeacherPayoutController::class, 'downloadReceipt'])
            ->name('teacher.payouts.receipt');
        Route::patch('/teacher/parent-deposits/{parentDeposit}/approve', [TeacherRequestController::class, 'approveTrainingPayment'])
            ->name('teacher.parent-deposits.approve');
        Route::get('/teacher/chat', function () { return view('chat.index'); })->name('teacher.chat');

        // Shared Chat Route
        Route::get('/chat', function () { return view('chat.index'); })->name('chat.index');
    });

    Route::get('/clear-cache', function() {
        \Illuminate\Support\Facades\Artisan::call('optimize:clear');
        return "Cache cleared successfully!";
    });

});