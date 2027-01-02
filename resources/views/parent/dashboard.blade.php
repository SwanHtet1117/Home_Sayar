<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomeSayar|Parent Dashboard</title>
    <link rel="icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    @include('partials.navigation')
    <div class="p-6 bg-gradient-to-br from-green-50 via-emerald-50 to-teal-50 min-h-screen">
        <div class="max-w-7xl mx-auto">
            <div class="flex items-center justify-between mb-6 gap-4">
                <div class="flex items-center">
                    <svg class="w-8 h-8 mr-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <h2 class="text-2xl font-bold text-gray-800">Parent Dashboard</h2>
                </div>
                <button type="button" class="sos-trigger inline-flex items-center rounded-full bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-red-200 transition hover:bg-red-700 focus:outline-none focus:ring-4 focus:ring-red-200">
                    <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 0v2m0-2h.01M17.657 16.657A9 9 0 106.343 7.343a9 9 0 0011.314 9.314z"></path>
                    </svg>
                    SOS
                </button>
            </div>

            @if (session('success'))
                <div class="mb-6 flex items-start rounded-xl border border-green-200 border-l-4 bg-white px-4 py-4 text-green-900 shadow-md" role="status" aria-live="polite">
                    <div class="mr-3 flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full bg-green-100">
                        <svg class="h-5 w-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold">Success</p>
                        <p class="mt-1 text-sm text-green-700">{{ session('success') }}</p>
                    </div>
                </div>
            @endif
            @if (session('status'))
                <div class="mb-6 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900 shadow-sm" role="status" aria-live="polite">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Requests -->
                <div class="bg-white shadow-lg rounded-2xl p-6 border border-gray-100 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">စုစုပေါင်း တောင်းဆိုမှုများ</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalRequests }}</p>
                        </div>
                        <div class="h-14 w-14 rounded-full bg-blue-100 flex items-center justify-center">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-sm">
                        <span class="text-blue-600 font-semibold">အားလုံး</span>
                        <span class="text-gray-500 ml-2">တောင်းဆိုမှုများ</span>
                    </div>
                </div>

                <!-- Requests ready for teacher matching -->
                <div class="bg-white shadow-lg rounded-2xl p-6 border border-gray-100 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Approved requests</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $approvedRequests }}</p>
                        </div>
                        <div class="h-14 w-14 rounded-full bg-green-100 flex items-center justify-center">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-sm">
                        <span class="text-green-600 font-semibold">Ready</span>
                        <span class="text-gray-500 ml-2">to find teachers</span>
                    </div>
                </div>

                <!-- Active Requests -->
                <div class="bg-white shadow-lg rounded-2xl p-6 border border-gray-100 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">ဆက်လက် လုပ်ဆောင်ဆဲ</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $pendingRequests }}</p>
                        </div>
                        <div class="h-14 w-14 rounded-full bg-yellow-100 flex items-center justify-center">
                            <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-sm">
                        <span class="text-yellow-600 font-semibold">စောင့်ဆိုင်းနေသည်</span>
                        <span class="text-gray-500 ml-2">အကြောင်းကြား</span>
                    </div>
                </div>

                <!-- Total Payments -->
                <div class="bg-white shadow-lg rounded-2xl p-6 border border-gray-100 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">စုစုပေါင်း ပေးဆောင်မှု</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">{{ rtrim(rtrim(number_format((float) $totalPayments / 1000, 2), '0'), '.') }}K</p>
                        </div>
                        <div class="h-14 w-14 rounded-full bg-purple-100 flex items-center justify-center">
                            <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-sm">
                        <span class="text-purple-600 font-semibold">ကျပ်</span>
                        <span class="text-gray-500 ml-2">ပေးဆောင်ပြီး</span>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Quick Actions -->
                <div class="bg-white shadow-lg rounded-2xl p-6 border border-gray-100">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        လျင်မြန်သော လုပ်ဆောင်ချက်များ
                    </h3>
                    <div class="grid grid-cols-2 gap-4">
                        <a href="/parent/search/teacher" class="flex items-center p-4 bg-green-50 rounded-xl hover:bg-green-100 transition-colors duration-200">
                            <div class="h-10 w-10 rounded-full bg-green-500 flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">ဆရာ ရှာရန်</p>
                                <p class="text-xs text-gray-500">Search Teacher</p>
                            </div>
                        </a>
                        <a href="/parent/profile/settings" class="flex items-center p-4 bg-blue-50 rounded-xl hover:bg-blue-100 transition-colors duration-200">
                            <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">ပရိုဖိုင်း</p>
                                <p class="text-xs text-gray-500">My Profile</p>
                            </div>
                        </a>
                        <a href="{{ route('parent.teacher_request') }}" class="flex items-center p-4 bg-purple-50 rounded-xl hover:bg-purple-100 transition-colors duration-200">
                            <div class="h-10 w-10 rounded-full bg-purple-500 flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">ဆရာတောင်းဆိုမှု</p>
                                <p class="text-xs text-gray-500">Teacher Request</p>
                            </div>
                        </a>
                        <a href="{{ route('parent.teacher.acceptance.confirm') }}" class="group flex items-center rounded-xl border border-blue-200 bg-gradient-to-r from-blue-50 via-white to-cyan-50 p-4 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-blue-300 hover:shadow-md">
                            <div class="mr-3 flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-600 shadow-sm transition group-hover:bg-blue-700">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-2M9 5a2 2 0 012-2h2a2 2 0 012 2v2H9V5z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 14 2 2 4-4"></path>
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-gray-800">ဆရာ လက်ခံမှု</p>
                                <p class="text-xs text-blue-700">Teacher Request Status</p>
                            </div>
                            <svg class="ml-2 h-4 w-4 shrink-0 text-blue-600 transition group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                        <a href="/parent/teacher/rating" class="flex items-center p-4 bg-yellow-50 rounded-xl hover:bg-yellow-100 transition-colors duration-200">
                            <div class="h-10 w-10 rounded-full bg-yellow-500 flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118L2.077 10.11c-.783-.57-.38-1.81.588-1.81h4.915a1 1 0 00.95-.69l1.519-4.674z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">ဆရာ Rating</p>
                                <p class="text-xs text-gray-500">Rate Teacher</p>
                            </div>
                        </a>
                        <a href="{{ route('parent.feedback') }}" class="flex items-center p-4 bg-indigo-50 rounded-xl hover:bg-indigo-100 transition-colors duration-200">
                            <div class="h-10 w-10 rounded-full bg-indigo-500 flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16h6M5 6h14a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Feedback</p>
                                <p class="text-xs text-gray-500">Periodic Feedback</p>
                            </div>
                        </a>
                        <a href="/parent/attendance/tracking" class="flex items-center p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors duration-200">
                            <div class="h-10 w-10 rounded-full bg-gray-500 flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Attendance Teacher</p>
                                <p class="text-xs text-gray-500">Tracking</p>
                            </div>
                        </a>
                        <a href="{{ route('parent.student.performance') }}" class="flex items-center p-4 bg-yellow-50 rounded-xl hover:bg-yellow-100 transition-colors duration-200">
                            <div class="h-10 w-10 rounded-full bg-yellow-500 flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Performance</p>
                                <p class="text-xs text-gray-500">Student Reports</p>
                            </div>
                        </a>
                        <a href="{{ route('parent.chat') }}" class="flex items-center p-4 bg-green-50 rounded-xl hover:bg-green-100 transition-colors duration-200">
                            <div class="h-10 w-10 rounded-full bg-green-500 flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Messages</p>
                                <p class="text-xs text-gray-500">Chat with Teachers</p>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="bg-white shadow-lg rounded-2xl p-6 border border-gray-100">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Recent Activity</h3>
                    <div class="space-y-4">
                        @forelse ($recentActivities as $activity)
                            @if ($activity['type'] === 'parent_deposit')
                                @php
                                    $activityDeposit = $activity['data'];
                                    $depositStatusLabel = match ($activity['event']) {
                                        'teacher_approved' => 'approved by teacher, awaiting admin verification',
                                        'admin_reviewed' => $activityDeposit->status === 'approved' ? 'approved by admin' : 'rejected by admin',
                                        default => 'awaiting teacher approval',
                                    };
                                    $depositMethodLabel = match ($activityDeposit->payment_method) {
                                        'kpay' => 'KPay',
                                        'cb_pay' => 'CB Pay',
                                        'aya_pay' => 'AYA Pay',
                                        default => 'bank transfer',
                                    };
                                    $depositActivityColor = match ($activity['event']) {
                                        'teacher_approved' => 'bg-blue-100 text-blue-700',
                                        'admin_reviewed' => $activityDeposit->status === 'approved' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600',
                                        default => 'bg-yellow-100 text-yellow-700',
                                    };
                                @endphp
                                <div class="flex items-start">
                                    <div class="mr-3 mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full {{ $depositActivityColor }}">
                                        <span class="text-sm font-bold" aria-hidden="true">₭</span>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm text-gray-800">
                                            Your {{ number_format((float) $activityDeposit->amount, 2) }} MMK {{ $depositMethodLabel }} deposit
                                            ({{ $activityDeposit->training_code }}) is {{ $depositStatusLabel }}.
                                        </p>
                                        <p class="text-xs text-gray-500">{{ $activity['at']?->diffForHumans() ?? '—' }}</p>
                                    </div>
                                </div>
                            @elseif ($activity['type'] === 'request_notification')
                                @php
                                    $notificationData = $activity['data'];
                                    $notificationStatus = $notificationData['response_status'] ?? null;
                                    $notificationColor = $notificationStatus === 'accepted'
                                        ? 'bg-green-100 text-green-600'
                                        : ($notificationStatus === 'declined'
                                            ? 'bg-red-100 text-red-600'
                                            : 'bg-blue-100 text-blue-600');
                                    $notificationIcon = $notificationStatus === 'accepted'
                                        ? '✓'
                                        : ($notificationStatus === 'declined' ? '!' : '•');
                                @endphp
                                <div class="flex items-start">
                                    <div class="mr-3 mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full {{ $notificationColor }}">
                                        <span class="text-sm font-bold" aria-hidden="true">{{ $notificationIcon }}</span>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm font-semibold text-gray-800">{{ $notificationData['title'] ?? 'Teacher request update' }}</p>
                                        <p class="text-sm text-gray-800">{{ $notificationData['message'] ?? '' }}</p>
                                        <p class="text-xs text-gray-500">{{ $activity['at']?->diffForHumans() ?? '—' }}</p>
                                    </div>
                                </div>
                            @else
                                @php
                                    $activityRequest = $activity['data'];
                                    $activitySubject = $activityRequest->subject_name ?? $activityRequest->subject;
                                    $activityTeacher = $activityRequest->selected_teacher_name ?: 'your selected teacher';
                                    if ($activityRequest->selected_teacher_code) {
                                        $activityTeacher .= ' · '.$activityRequest->selected_teacher_code;
                                    }
                                @endphp
                                <div class="flex items-start">
                                    <div class="mr-3 mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full {{ $activityRequest->teacher_response_status === 'accepted' ? 'bg-green-100 text-green-600' : ($activityRequest->teacher_response_status === 'declined' ? 'bg-red-100 text-red-600' : 'bg-blue-100 text-blue-600') }}">
                                        <span class="text-sm font-bold" aria-hidden="true">{{ $activityRequest->teacher_response_status === 'accepted' ? '✓' : ($activityRequest->teacher_response_status === 'declined' ? '!' : '•') }}</span>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm text-gray-800">
                                            @if ($activityRequest->teacher_response_status === 'accepted')
                                                {{ $activityTeacher }} accepted your {{ $activitySubject }} request; the admin will finalize the monthly fee.
                                            @elseif ($activityRequest->teacher_response_status === 'declined')
                                                {{ $activityTeacher }} declined your {{ $activitySubject }} request.
                                            @elseif ($activityRequest->teacher_response_status === 'pending')
                                                Waiting for {{ $activityTeacher }} to respond to your {{ $activitySubject }} request.
                                            @else
                                                You submitted a request for {{ $activitySubject }}.
                                            @endif
                                        </p>
                                        <p class="text-xs text-gray-500">{{ $activity['at']?->diffForHumans() ?? '—' }}</p>
                                    </div>
                                </div>
                            @endif
                        @empty
                            <p class="py-4 text-sm text-gray-500">No recent activity.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Recent Requests Table -->
            <div class="bg-white shadow-lg rounded-2xl overflow-hidden border border-gray-100 mb-8">
                <div class="bg-gradient-to-r from-green-500 to-emerald-600 px-6 py-4 flex items-center justify-between">
                    <h3 class="text-xl font-bold text-white">လတ်တလော တောင်းဆိုမှုများ</h3>
                    <a href="{{ route('parent.teacher_request') }}" class="text-white text-sm hover:underline">အသစ်ထပ်ထည့်ရန် →</a>
                </div>
                <div class="p-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">ဘာသာရပ် / အတန်း</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">မြို့ / မြို့နယ်</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">သင်ကြားမှုပုံစံ</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Request status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Teacher response</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">ဆရာရှာရန်</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($recentTeacherRequests as $teacherRequest)
                                <tr class="hover:bg-green-50 transition-colors duration-200">
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        <div class="font-medium text-gray-900">{{ $teacherRequest->subject_name ?? $teacherRequest->subject }}</div>
                                        <div class="text-gray-500">{{ $teacherRequest->class_name ?? $teacherRequest->class }}</div>
                                        <div class="mt-1 text-xs text-gray-600 font-bold bg-gray-100 px-2 py-1 rounded-full inline-block">
                                            @if ($teacherRequest->agreed_monthly_fee)
                                                Monthly fee: {{ number_format((float) $teacherRequest->agreed_monthly_fee, 2) }} MMK/month
                                            @elseif ($teacherRequest->parent_proposed_monthly_fee)
                                                Proposed: {{ number_format((float) $teacherRequest->parent_proposed_monthly_fee, 2) }} MMK/month
                                            @else
                                                Monthly fee not set
                                            @endif
                                        </div>
                                        @if ($teacherRequest->fee_agreed_by && $teacherRequest->status !== 'rejected')
                                            @if ($teacherRequest->parent_fee_approved_at)
                                                <p class="mt-2 text-xs font-semibold text-green-700">You approved this admin-set fee.</p>
                                            @else
                                                <div class="mt-2">
                                                    <p class="mb-2 text-xs font-semibold text-amber-700">Your approval is required for this fee.</p>
                                                    <form method="POST" action="{{ route('parent.teacher_requests.fee.approve', $teacherRequest) }}" onsubmit="return confirm('Do you approve the monthly training fee of {{ number_format((float) $teacherRequest->agreed_monthly_fee, 2) }} MMK?');">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="agreed_monthly_fee" value="{{ $teacherRequest->agreed_monthly_fee }}">
                                                        <button type="submit" class="rounded-lg bg-green-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-green-700">
                                                            Approve monthly fee
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ collect([$teacherRequest->city_name, $teacherRequest->township_name])->filter()->join(', ') ?: '—' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $teacherRequest->teaching_mode === 'online' ? 'Online' : 'အိမ်တိုင်ရာရောက်' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex rounded-full px-2 py-1 text-xs font-semibold {{ $teacherRequest->status === 'approved' ? 'bg-green-100 text-green-800' : ($teacherRequest->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                            {{ $teacherRequest->status === 'pending' ? 'စောင့်ဆိုင်းနေသည်' : ucfirst($teacherRequest->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex rounded-full px-2 py-1 text-xs font-semibold {{ $teacherRequest->teacher_response_status === 'accepted' ? 'bg-green-100 text-green-800' : ($teacherRequest->teacher_response_status === 'declined' ? 'bg-red-100 text-red-800' : ($teacherRequest->teacher_response_status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-700')) }}">
                                            {{ match ($teacherRequest->teacher_response_status) {
                                                'pending' => 'Awaiting teacher',
                                                'accepted' => 'Accepted',
                                                'declined' => 'Declined',
                                                default => 'Not selected',
                                            } }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                        <div class="flex items-center justify-end gap-3">
                                            @if ($teacherRequest->status === 'pending')
                                                <a href="{{ route('parent.teacher_requests.edit', $teacherRequest) }}" class="font-semibold text-blue-700 underline hover:text-blue-900">
                                                    Edit request
                                                </a>
                                            @endif
                                            @if ($teacherRequest->status === 'approved')
                                                <a href="{{ route('parent.teacher_requests.matches', $teacherRequest->id) }}" class="font-semibold text-green-700 underline hover:text-green-900">
                                                    Find teachers
                                                </a>
                                                @if (in_array($teacherRequest->teacher_response_status, ['pending', 'declined'], true))
                                                    <form method="POST" action="{{ route('parent.teacher_requests.destroy', $teacherRequest->id) }}" onsubmit="return confirm('Delete this training request?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="font-semibold text-red-700 hover:text-red-900">Delete</button>
                                                    </form>
                                                @endif
                                            @elseif ($teacherRequest->status === 'rejected')
                                                <span class="text-red-700">Not approved</span>
                                            @else
                                                <span class="text-yellow-700">Awaiting admin approval</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">
                                        တင်ပြထားသော ဆရာတောင်းဆိုမှု မရှိသေးပါ။
                                        <a href="{{ route('parent.teacher_request') }}" class="ml-1 font-semibold text-green-700 hover:underline">တောင်းဆိုမှု အသစ်တင်ရန်</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Payment History Table -->
            <div class="bg-white shadow-lg rounded-2xl overflow-hidden border border-gray-100">
                <div class="bg-gradient-to-r from-purple-500 to-indigo-600 px-6 py-4">
                    <h3 class="text-xl font-bold text-white">ပေးဆောင်မှု မှတ်တမ်း</h3>
                </div>
                <div class="p-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">ဆရာအမည်</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">သင်တန်းကုဒ်</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">ဘာသာရပ်</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">ပမာဏ</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">ရက်စွဲ</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">အခြေအနေ</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($paymentHistory as $payment)
                                @php
                                    [$paymentStatusLabel, $paymentStatusClass] = match ($payment->status) {
                                        'approved' => ['✓ ပေးဆောင်ပြီး', 'bg-green-100 text-green-800'],
                                        'rejected' => ['ငြင်းပယ်ခံရသည်', 'bg-red-100 text-red-800'],
                                        'teacher_approved' => ['ဆရာ အတည်ပြုပြီး၊ စီမံခန့်ခွဲသူ စစ်ဆေးရန်', 'bg-blue-100 text-blue-800'],
                                        default => ['စစ်ဆေးနေသည်', 'bg-yellow-100 text-yellow-800'],
                                    };
                                @endphp
                                <tr class="hover:bg-purple-50 transition-colors duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $payment->selected_teacher_name ?: '—' }}
                                        @if ($payment->selected_teacher_code)
                                            <span class="text-xs text-gray-500">· {{ $payment->selected_teacher_code }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-700">{{ $payment->training_code ?: '—' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $payment->subject_name ?: '—' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-800">{{ number_format((float) $payment->amount, 2) }} ကျပ်</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $payment->payment_date?->format('Y-m-d') ?? '—' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $paymentStatusClass }}">{{ $paymentStatusLabel }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">
                                        ပေးဆောင်မှုမှတ်တမ်း မရှိသေးပါ။
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div id="parentSosModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-4">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-red-500">Emergency</p>
                    <h3 class="mt-1 text-2xl font-bold text-gray-900">One-Tap SOS</h3>
                </div>
                <button type="button" id="closeParentSosModal" class="rounded-full border border-gray-200 p-2 text-gray-500 transition hover:bg-gray-100 hover:text-gray-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <div class="rounded-xl border border-red-100 bg-red-50 p-4 text-sm text-red-700">
                This will notify your child's teacher, school contact and emergency support immediately.
            </div>

            <div class="mt-5 space-y-3 text-sm text-gray-600">
                <div class="flex items-center justify-between rounded-lg bg-gray-50 px-3 py-2">
                    <span>Safety status</span>
                    <span class="font-semibold text-red-600">Urgent help needed</span>
                </div>
                <div class="flex items-center justify-between rounded-lg bg-gray-50 px-3 py-2">
                    <span>Contact</span>
                    <span class="font-semibold text-gray-800">Primary guardian</span>
                </div>
            </div>

            <div class="mt-6 flex gap-3">
                <button type="button" id="closeParentSosModalSecondary" class="flex-1 rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-100">Cancel</button>
                <button type="button" id="confirmParentSos" class="flex-1 rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700">Send Alert</button>
            </div>
        </div>
    </div>

    <div id="parentSosToast" class="fixed bottom-6 left-1/2 z-50 hidden -translate-x-1/2 rounded-full bg-gray-900 px-4 py-2 text-sm font-medium text-white shadow-lg">
        SOS alert sent to school support.
    </div>

    <button type="button" class="sos-trigger fixed bottom-6 right-6 z-40 flex h-16 w-16 items-center justify-center rounded-full bg-red-600 text-lg font-bold text-white shadow-2xl shadow-red-300 transition hover:scale-105 hover:bg-red-700 focus:outline-none focus:ring-4 focus:ring-red-200">
        SOS
    </button>

    @include('partials.footer')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('parentSosModal');
            const toast = document.getElementById('parentSosToast');
            const triggerButtons = document.querySelectorAll('.sos-trigger');
            const closeButtons = [
                document.getElementById('closeParentSosModal'),
                document.getElementById('closeParentSosModalSecondary')
            ];
            const confirmButton = document.getElementById('confirmParentSos');

            const openModal = () => {
                if (modal) {
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                }
            };

            const closeModal = () => {
                if (modal) {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }
            };

            triggerButtons.forEach(function (button) {
                button.addEventListener('click', openModal);
            });

            closeButtons.forEach(function (button) {
                if (button) {
                    button.addEventListener('click', closeModal);
                }
            });

            if (confirmButton) {
                confirmButton.addEventListener('click', function () {
                    closeModal();
                    if (toast) {
                        toast.classList.remove('hidden');
                        setTimeout(function () {
                            toast.classList.add('hidden');
                        }, 2500);
                    }
                });
            }
        });
    </script>
</body>
</html>