<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\AccountProfileController;
use App\Http\Controllers\Auth\AccountPasswordController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminTeacherController;
use App\Http\Controllers\AdminTeacherRequestController;
use App\Http\Controllers\ParentProfileController;
use App\Http\Controllers\TeacherRequestController;
use App\Http\Controllers\TeacherProfileController;
use App\Http\Controllers\TeacherRatingController;
use App\Models\TeacherProfile;
use App\Models\TeacherRequest;
use App\Models\User;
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
            ->with(['city', 'township']);

        if (! empty($filters['q'])) {
            $search = $filters['q'];
            $teachersQuery->where(function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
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
        $teachers = $teachersQuery->latest()->paginate(12)->withQueryString();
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
            $totalApplicants = TeacherProfile::query()->count();
            $totalTeacherRequests = TeacherRequest::query()->count();
            $pendingTeacherRequests = TeacherRequest::query()->where('status', 'pending')->count();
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
                ])
                ->latest('teacher_requests.created_at')
                ->limit(5)
                ->get();

            return view('admin.dashboard', compact(
                'users',
                'totalApplicants',
                'totalTeacherRequests',
                'pendingTeacherRequests',
                'recentTeacherRequests',
            ));
        })->name('admin.dashboard');
        Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users');
        Route::patch('/admin/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('admin.users.role');
        Route::patch('/admin/users/{user}/ban', [AdminUserController::class, 'ban'])->name('admin.users.ban');
        Route::patch('/admin/users/{user}/unban', [AdminUserController::class, 'unban'])->name('admin.users.unban');
        Route::delete('/admin/users/{user}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');
        Route::get('/admin/teacher_verification', function () { return view('admin.teacher_verification'); })->name('admin.teacher_verification');
        Route::get('/admin/payment-verification-list', function () { return view('admin.payment_verification_list'); })->name('admin.payment.verification.list');
        Route::get('/admin/teacher_list', [AdminTeacherController::class, 'index'])->name('admin.teacher_list');
        Route::get('/admin/teachers/{profile}', [AdminTeacherController::class, 'show'])->name('admin.teachers.show');
        Route::get('/admin/teachers/{profile}/documents/{document}', [AdminTeacherController::class, 'downloadDocument'])
            ->where('document', 'nrc(?:-[0-9]+)?|degree(?:-[0-9]+)?|other-[0-9]+|certificate-[0-9]+')
            ->name('admin.teachers.documents.download');
        Route::patch('/admin/teachers/{profile}/approve', [AdminTeacherController::class, 'approve'])->name('admin.teachers.approve');
        Route::patch('/admin/teachers/{profile}/reject', [AdminTeacherController::class, 'reject'])->name('admin.teachers.reject');
        Route::get('/admin/teacher_request_list', [AdminTeacherRequestController::class, 'index'])->name('admin.teacher_request_list');
        Route::patch('/admin/teacher-requests/{teacherRequest}/approve', [AdminTeacherRequestController::class, 'approve'])
            ->name('admin.teacher_requests.approve');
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
                ]);
            $recentTeacherRequests = (clone $recentTeacherRequestsQuery)
                ->latest('teacher_requests.created_at')
                ->limit(5)
                ->get();
            $recentTeacherActivities = (clone $recentTeacherRequestsQuery)
                ->latest('teacher_requests.updated_at')
                ->limit(5)
                ->get();

            return view('parent.dashboard', compact(
                'totalRequests',
                'pendingRequests',
                'approvedRequests',
                'recentTeacherRequests',
                'recentTeacherActivities',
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

            return view('parent.teacher_request', compact('subjects', 'classes', 'cities', 'townships'));
        })->name('parent.teacher_request');
        Route::post('/parent/teacher_request', [TeacherRequestController::class, 'store'])->name('parent.teacher_request.store');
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
                'Only verified basic accounts and teachers without an approved profile can apply as a teacher.'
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
        Route::get('/parent/deposit/setup', function () { return view('parent.deposit_setup'); })->name('parent.deposit.setup');
        Route::get('/parent/teacher/rating', [TeacherRatingController::class, 'index'])
            ->middleware('verified')
            ->name('parent.teacher.rating');
        Route::post('/parent/teacher/rating', [TeacherRatingController::class, 'store'])
            ->middleware('verified')
            ->name('parent.teacher.rating.store');
        Route::get('/parent/teacher/acceptance/confirm', [TeacherRequestController::class, 'parentAcceptanceConfirm'])
            ->name('parent.teacher.acceptance.confirm');
        Route::get('/parent/attendance/tracking', function () { return view('parent.attendance_tracking'); })->name('parent.attendance.tracking');
        Route::get('/parent/student/performance', function () { return view('parent.student_performance'); })->name('parent.student.performance');
        Route::get('/parent/chat', function () { return view('chat.index'); })->name('parent.chat');

        // Teacher Routes
        Route::get('/teacher/dashboard', [TeacherRequestController::class, 'teacherDashboard'])->name('teacher.dashboard');
        Route::post('/teacher/profile/submit', [TeacherProfileController::class, 'store'])->middleware('verified')->name('teacher.profile.store');
        Route::put('/teacher/profile/edit', [TeacherProfileController::class, 'update'])->middleware('verified')->name('teacher.profile.update');
        Route::post('/teacher/profile/photo', [TeacherProfileController::class, 'updatePhoto'])->middleware('verified')->name('teacher.profile.photo.update');
        Route::get('/teacher/profile/documents/{document}', [TeacherProfileController::class, 'downloadOwnDocument'])
            ->where('document', 'nrc(?:-[0-9]+)?|degree(?:-[0-9]+)?|other-[0-9]+|certificate-[0-9]+')
            ->name('teacher.profile.documents.download');
        Route::delete('/teacher/profile/documents/{document}', [TeacherProfileController::class, 'deleteOwnDocument'])
            ->where('document', 'nrc(?:-[0-9]+)?|degree(?:-[0-9]+)?|other-[0-9]+|certificate-[0-9]+')
            ->name('teacher.profile.documents.delete');
        Route::get('/teacher/profile/detail', function (Request $request) {
            $profile = $request->user()?->teacherProfile()
                ->with(['city', 'township'])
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

            return view('teacher.profile_detail', compact(
                'profile',
                'subjects',
                'classes',
                'preferredTownships',
                'teachingVideoUrl',
                'youtubeId'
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
        Route::get('/teacher/parent/requests', [TeacherRequestController::class, 'teacherRequests'])->name('teacher.parent.requests');
        Route::patch('/teacher/parent/requests/{teacherRequest}/accept', [TeacherRequestController::class, 'acceptTeacherRequest'])
            ->name('teacher.parent.requests.accept');
        Route::patch('/teacher/parent/requests/{teacherRequest}/decline', [TeacherRequestController::class, 'declineTeacherRequest'])
            ->name('teacher.parent.requests.decline');
        Route::get('/teacher/check-in-out', function () { return view('teacher.check_in_out'); })->name('teacher.check.in.out');
        Route::get('/teacher/attendance/tracking', function () { return view('teacher.attendance_tracking'); })->name('teacher.attendance.tracking');
        Route::get('/teacher/student/performance', function () { return view('teacher.student_performance'); })->name('teacher.student.performance');
        Route::get('/teacher/payment/verification/list', function () { return view('teacher.payment_verification_list'); })->name('teacher.payment.verification.list');
        Route::get('/teacher/chat', function () { return view('chat.index'); })->name('teacher.chat');

        // Shared Chat Route
        Route::get('/chat', function () { return view('chat.index'); })->name('chat.index');
    });

    Route::get('/clear-cache', function() {
        \Illuminate\Support\Facades\Artisan::call('optimize:clear');
        return "Cache cleared successfully!";
    });

});