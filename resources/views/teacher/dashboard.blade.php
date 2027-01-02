<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomeSayar|Teacher Dashboard</title>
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    <h2 class="text-2xl font-bold text-gray-800">Teacher Dashboard</h2>
                </div>
                <button type="button" class="sos-trigger inline-flex items-center rounded-full bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-red-200 transition hover:bg-red-700 focus:outline-none focus:ring-4 focus:ring-red-200">
                    <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 0v2m0-2h.01M17.657 16.657A9 9 0 106.343 7.343a9 9 0 0011.314 9.314z"></path>
                    </svg>
                    SOS
                </button>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Profile Views -->
                <div class="bg-white shadow-lg rounded-2xl p-6 border border-gray-100 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">ပရိုဖိုင်း ကြည့်ရှုမှု</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">1,234</p>
                        </div>
                        <div class="h-14 w-14 rounded-full bg-blue-100 flex items-center justify-center">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-sm">
                        <span class="text-green-600 font-semibold">+15%</span>
                        <span class="text-gray-500 ml-2">ယခင်လမှ</span>
                    </div>
                </div>

                <!-- Parent Requests -->
                <div class="bg-white shadow-lg rounded-2xl p-6 border border-gray-100 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">မိဘ တောင်းဆိုမှုများ</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">18</p>
                        </div>
                        <div class="h-14 w-14 rounded-full bg-green-100 flex items-center justify-center">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-sm">
                        <span class="text-green-600 font-semibold">+3</span>
                        <span class="text-gray-500 ml-2">ယနေ့</span>
                    </div>
                </div>

                <!-- Active Students -->
                <div class="bg-white shadow-lg rounded-2xl p-6 border border-gray-100 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">လက်ရှိ ကျောင်းသားများ</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">7</p>
                        </div>
                        <div class="h-14 w-14 rounded-full bg-yellow-100 flex items-center justify-center">
                            <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-sm">
                        <span class="text-yellow-600 font-semibold">အသက်သွင်း</span>
                        <span class="text-gray-500 ml-2">သင်ကြားနေသည်</span>
                    </div>
                </div>

                <!-- Total Earnings -->
                <div class="bg-white shadow-lg rounded-2xl p-6 border border-gray-100 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">စုစုပေါင်း ဝင်ငွေ</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">{{ rtrim(rtrim(number_format($walletBalance / 1000, 2), '0'), '.') }}K</p>
                        </div>
                        <div class="h-14 w-14 rounded-full bg-purple-100 flex items-center justify-center">
                            <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-sm">
                        <span class="text-purple-600 font-semibold">ကျပ်</span>
                        <span class="text-gray-500 ml-2">Wallet balance</span>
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
                        <a href="/teacher/profile/detail" class="group flex items-center rounded-xl border border-transparent bg-green-50 p-4 transition-all duration-200 hover:-translate-y-0.5 hover:border-green-200 hover:bg-green-100 hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-500 focus-visible:ring-offset-2">
                            <div class="h-10 w-10 rounded-full bg-green-500 flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">ပရိုဖိုင်း</p>
                                <p class="text-xs text-gray-500">My Profile</p>
                            </div>
                        </a>
                        <a href="{{ route('teacher.training-fees.index') }}" class="group flex items-center rounded-xl border border-transparent bg-blue-50 p-4 transition-all duration-200 hover:-translate-y-0.5 hover:border-blue-200 hover:bg-blue-100 hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">
                            <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">သင်တန်းကြေး စီမံရန်</p>
                                <p class="text-xs text-gray-500">Manage Training Fee</p>
                            </div>
                        </a>
                        <a href="/teacher/parent/requests" class="group flex items-center rounded-xl border border-transparent bg-purple-50 p-4 transition-all duration-200 hover:-translate-y-0.5 hover:border-purple-200 hover:bg-purple-100 hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-purple-500 focus-visible:ring-offset-2">
                            <div class="h-10 w-10 rounded-full bg-purple-500 flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">တောင်းဆိုမှုများ</p>
                                <p class="text-xs text-gray-500">Requests</p>
                            </div>
                        </a>
                        <a href="/teacher/attendance/tracking" class="group flex items-center rounded-xl border border-transparent bg-yellow-50 p-4 transition-all duration-200 hover:-translate-y-0.5 hover:border-yellow-200 hover:bg-yellow-100 hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-500 focus-visible:ring-offset-2">
                            <div class="h-10 w-10 rounded-full bg-yellow-500 flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Attendance</p>
                                <p class="text-xs text-gray-500">Track Students</p>
                            </div>
                        </a>
                        <a href="/teacher/payment/verification/list" class="group flex items-center rounded-xl border border-transparent bg-red-50 p-4 transition-all duration-200 hover:-translate-y-0.5 hover:border-red-200 hover:bg-red-100 hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-2">
                            <div class="h-10 w-10 rounded-full bg-red-500 flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 1.343-3 3v1H7a2 2 0 00-2 2v4a2 2 0 002 2h10a2 2 0 002-2v-4a2 2 0 00-2-2h-2v-1c0-1.657-1.343-3-3-3zm0 0V5m0 0a2 2 0 100 4 2 2 0 000-4z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">သင်တန်းလစာ</p>
                                <p class="text-xs text-gray-500">Review Payment</p>
                            </div>
                        </a>
                        <a href="{{ route('teacher.payouts.history') }}" class="group flex items-center rounded-xl border border-transparent bg-gray-50 p-4 transition-all duration-200 hover:-translate-y-0.5 hover:border-emerald-200 hover:bg-emerald-50 hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2">
                            <div class="mr-3 flex h-10 w-10 items-center justify-center rounded-full bg-gray-600 transition-colors duration-200 group-hover:bg-emerald-600">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M5 4h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2zm3 9h4m-4 4h8"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800 transition-colors duration-200 group-hover:text-emerald-800">Review Payout</p>
                                <p class="text-xs text-gray-500 transition-colors duration-200 group-hover:text-emerald-700">Payout History</p>
                            </div>
                        </a>
                        <a href="{{ route('teacher.feedback') }}" class="group flex items-center rounded-xl border border-transparent bg-indigo-50 p-4 transition-all duration-200 hover:-translate-y-0.5 hover:border-indigo-200 hover:bg-indigo-100 hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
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
                        <a href="{{ route('teacher.check.in.out') }}" class="group flex items-center rounded-xl border border-transparent bg-purple-50 p-4 transition-all duration-200 hover:-translate-y-0.5 hover:border-purple-200 hover:bg-purple-100 hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-purple-500 focus-visible:ring-offset-2">
                            <div class="h-10 w-10 rounded-full bg-purple-500 flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Check-In/Out</p>
                                <p class="text-xs text-gray-500">Attendance & Safety</p>
                            </div>
                        </a>
                        <a href="{{ route('teacher.chat') }}" class="group flex items-center rounded-xl border border-transparent bg-green-50 p-4 transition-all duration-200 hover:-translate-y-0.5 hover:border-green-200 hover:bg-green-100 hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-500 focus-visible:ring-offset-2">
                            <div class="h-10 w-10 rounded-full bg-green-500 flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Messages</p>
                                <p class="text-xs text-gray-500">Chat with Parents</p>
                            </div>
                        </a>
                        <a href="{{ route('teacher.student.performance') }}" class="group flex items-center rounded-xl border border-transparent bg-gray-50 p-4 transition-all duration-200 hover:-translate-y-0.5 hover:border-gray-200 hover:bg-gray-100 hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gray-500 focus-visible:ring-offset-2">
                            <div class="h-10 w-10 rounded-full bg-gray-500 flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Performance</p>
                                <p class="text-xs text-gray-500">Student Reports</p>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="bg-white shadow-lg rounded-2xl p-6 border border-gray-100">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Recent Activity</h3>
                    <div class="space-y-4">
                        @forelse ($recentTeacherActivities as $activity)
                            @if ($activity['type'] === 'parent_deposit')
                                @php
                                    $activityDeposit = $activity['data'];
                                    $depositEventLabel = match ($activity['event']) {
                                        'teacher_approved' => 'Teacher approved',
                                        'admin_reviewed' => $activityDeposit->status === 'approved' ? 'Admin verified' : 'Admin rejected',
                                        default => 'Payment submitted',
                                    };
                                    $depositActivityMessage = match ($activity['event']) {
                                        'teacher_approved' => 'You approved '.$activityDeposit->user->name.'\'s '.number_format((float) $activityDeposit->amount, 2).' MMK training payment.',
                                        'admin_reviewed' => ($activityDeposit->verifier?->name ?? 'Admin').' '.($activityDeposit->status === 'approved' ? 'verified' : 'rejected').' '.$activityDeposit->user->name.'\'s '.number_format((float) $activityDeposit->amount, 2).' MMK training payment.',
                                        default => $activityDeposit->user->name.' submitted a '.number_format((float) $activityDeposit->amount, 2).' MMK payment for your training.',
                                    };
                                    $depositActivityColor = match ($activity['event']) {
                                        'teacher_approved' => 'bg-blue-100 text-blue-700',
                                        'admin_reviewed' => $activityDeposit->status === 'approved' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700',
                                        default => 'bg-yellow-100 text-yellow-700',
                                    };
                                    $depositActivityIcon = match ($activity['event']) {
                                        'teacher_approved' => '✓',
                                        'admin_reviewed' => $activityDeposit->status === 'approved' ? '✓' : '!',
                                        default => '•',
                                    };
                                @endphp
                                <div class="flex items-start">
                                    <div class="mr-3 mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full {{ $depositActivityColor }}">
                                        <span class="text-sm font-bold" aria-hidden="true">{{ $depositActivityIcon }}</span>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm text-gray-800">{{ $depositActivityMessage }}</p>
                                        <p class="text-xs text-gray-600">{{ $activityDeposit->training_code }} · {{ $depositEventLabel }}</p>
                                        <p class="text-xs text-gray-500">{{ $activity['at']?->diffForHumans() ?? '—' }}</p>
                                    </div>
                                </div>
                            @elseif ($activity['type'] === 'teacher_membership')
                                @php
                                    $membershipPayment = $activity['data'];
                                    $isMembershipReview = $activity['event'] === 'reviewed';
                                    $membershipApproved = $membershipPayment->status === 'approved';
                                @endphp
                                <div class="flex items-start">
                                    <div class="mr-3 mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full {{ $isMembershipReview ? ($membershipApproved ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700') : 'bg-yellow-100 text-yellow-700' }}">
                                        <span class="text-sm font-bold" aria-hidden="true">{{ $isMembershipReview ? ($membershipApproved ? '✓' : '!') : '₭' }}</span>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm text-gray-800">
                                            @if ($isMembershipReview)
                                                {{ $membershipPayment->reviewer?->name ?? 'Admin' }} {{ $membershipApproved ? 'approved' : 'rejected' }} your annual membership payment.
                                            @else
                                                You submitted an annual membership payment for admin review.
                                            @endif
                                        </p>
                                        <p class="text-xs text-gray-600">
                                            {{ number_format((float) $membershipPayment->amount) }} MMK · {{ $membershipPayment->transaction_code }} · {{ ucfirst($membershipPayment->status) }}
                                        </p>
                                        <p class="text-xs text-gray-500">{{ $activity['at']?->diffForHumans() ?? '—' }}</p>
                                    </div>
                                </div>
                            @elseif ($activity['type'] === 'teacher_payout')
                                @php
                                    $activityPayout = $activity['data'];
                                @endphp
                                <div class="flex items-start">
                                    <div class="mr-3 mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-green-100 text-green-700">
                                        <span class="text-sm font-bold" aria-hidden="true">₭</span>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm text-gray-800">
                                            You received {{ number_format((float) $activityPayout->amount, 2) }} MMK for training {{ $activityPayout->training_code }}.
                                        </p>
                                        <p class="text-xs text-gray-600">
                                            {{ $activityPayout->teacher_code }} · Reference {{ $activityPayout->transaction_code }}
                                        </p>
                                        <p class="text-xs text-gray-500">{{ $activity['at']?->diffForHumans() ?? '—' }}</p>
                                    </div>
                                </div>
                            @elseif ($activity['type'] === 'request_notification')
                                @php
                                    $notificationData = $activity['data'];
                                @endphp
                                <div class="flex items-start">
                                    <div class="mr-3 mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-700">
                                        <span class="text-sm font-bold" aria-hidden="true">•</span>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm font-semibold text-gray-800">{{ $notificationData['title'] ?? 'New teacher request' }}</p>
                                        <p class="text-sm text-gray-800">{{ $notificationData['message'] ?? '' }}</p>
                                        <p class="text-xs text-gray-500">{{ $activity['at']?->diffForHumans() ?? '—' }}</p>
                                    </div>
                                </div>
                            @else
                                @php
                                    $activityRequest = $activity['data'];
                                @endphp
                                <div class="flex items-start">
                                    <div class="mr-3 mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full {{ $activityRequest->teacher_response_status === 'accepted' ? 'bg-green-100 text-green-600' : ($activityRequest->teacher_response_status === 'declined' ? 'bg-red-100 text-red-600' : 'bg-yellow-100 text-yellow-700') }}">
                                        <span class="text-sm font-bold" aria-hidden="true">{{ $activityRequest->teacher_response_status === 'accepted' ? '✓' : ($activityRequest->teacher_response_status === 'declined' ? '!' : '•') }}</span>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm text-gray-800">
                                            @if ($activityRequest->teacher_response_status === 'accepted')
                                                You accepted a request from {{ $activityRequest->name }}; the admin will finalize the monthly fee.
                                            @elseif ($activityRequest->teacher_response_status === 'declined')
                                                You declined a request from {{ $activityRequest->name }}.
                                            @else
                                                {{ $activityRequest->name }} selected you for a tutoring request.
                                            @endif
                                        </p>
                                        <p class="text-xs text-gray-600">
                                            {{ $activityRequest->subject_name ?? $activityRequest->subject }} ·
                                            {{ $activityRequest->class_name ?? $activityRequest->class }}
                                        </p>
                                        <p class="text-xs text-gray-500">{{ $activity['at']?->diffForHumans() ?? '—' }}</p>
                                    </div>
                                </div>
                            @endif
                        @empty
                            <p class="py-4 text-sm text-gray-500">No recent parent request activity.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-lg rounded-2xl overflow-hidden border border-gray-100">
                <div class="bg-gradient-to-r from-green-500 to-emerald-600 px-6 py-4 flex items-center justify-between">
                    <h3 class="text-xl font-bold text-white">Accepted parent requests</h3>
                    <a href="{{ route('teacher.parent.requests') }}" class="text-white text-sm hover:underline">All requests →</a>
                </div>
                <div class="overflow-x-auto p-6">
                    @if ($acceptedTeacherRequests->isNotEmpty())
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-700">Parent and contact</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-700">Subject / class</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-700">Location / schedule</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-700">Accepted</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-700">Training code</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach ($acceptedTeacherRequests as $acceptedRequest)
                                    <tr>
                                        <td class="px-4 py-4 text-sm text-gray-700">
                                            <div class="font-semibold text-gray-900">{{ $acceptedRequest->name }}</div>
                                            <div>{{ $acceptedRequest->phone }}</div>
                                            <div>{{ $acceptedRequest->email }}</div>
                                        </td>
                                        <td class="px-4 py-4 text-sm text-gray-700">
                                            <div class="font-semibold">{{ $acceptedRequest->subject_name ?? $acceptedRequest->subject }}</div>
                                            <div>{{ $acceptedRequest->class_name ?? $acceptedRequest->class }}</div>
                                            <div class="mt-1 text-xs">
                                                Agreed fee:
                                                {{ $acceptedRequest->agreed_monthly_fee ? number_format((float) $acceptedRequest->agreed_monthly_fee, 2).' MMK/month' : 'Awaiting admin finalization' }}
                                            </div>
                                        </td>
                                        <td class="px-4 py-4 text-sm text-gray-700">
                                            <div>{{ collect([$acceptedRequest->township_name, $acceptedRequest->city_name])->filter()->join(', ') ?: 'Location not listed' }}</div>
                                            <div class="text-gray-500">
                                                {{ $acceptedRequest->teaching_mode === 'online' ? 'Online' : 'On-site' }} ·
                                                {{ $acceptedRequest->teaching_days }} · {{ $acceptedRequest->teaching_time }}
                                            </div>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-600">
                                            {{ $acceptedRequest->teacher_responded_at?->format('Y-m-d H:i') ?? '—' }}
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-4 font-mono text-sm font-semibold text-green-800">
                                            {{ $acceptedRequest->training_code }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="py-8 text-center text-sm text-gray-600">You do not have any accepted parent requests yet.</p>
                    @endif
                </div>
            </div>

            <!-- Period Feedback Section -->
            <div class="bg-white shadow-lg rounded-2xl overflow-hidden border border-gray-100 mt-8">
                <div class="bg-gradient-to-r from-green-500 to-emerald-600 px-6 py-4 flex items-center justify-between">
                    <h3 class="text-xl font-bold text-white">သင်ကြားမှု ကာလ အကြံပြုချက်များ</h3>
                    <a href="#" class="text-white text-sm hover:underline">အားလုံးကြည့်ရန် →</a>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <!-- Feedback Item 1 -->
                        <div class="border border-gray-200 rounded-xl p-4 hover:shadow-md transition-shadow duration-200">
                            <div class="flex items-start justify-between mb-3">
                                <div class="flex items-center">
                                    <div class="h-12 w-12 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-lg">
                                        မ
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-semibold text-gray-900">မေသန္တာ</p>
                                        <p class="text-xs text-gray-500">ရူပဗေဒ - ကမာရွတ်</p>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <div class="flex">
                                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                    </div>
                                    <span class="ml-2 text-sm font-semibold text-gray-700">5.0</span>
                                </div>
                            </div>
                            <p class="text-sm text-gray-600 mb-2">ဆရာမက အလွန် ကောင်းမွန်စွာ သင်ကြားပေးတယ်။ ကျောင်းသား နားလည်လွယ်ပြီး စိတ်ဝင်စားဖို့ ကောင်းတယ်။</p>
                            <p class="text-xs text-gray-400">၂ ရက် အကြာက</p>
                        </div>

                        <!-- Feedback Item 2 -->
                        <div class="border border-gray-200 rounded-xl p-4 hover:shadow-md transition-shadow duration-200">
                            <div class="flex items-start justify-between mb-3">
                                <div class="flex items-center">
                                    <div class="h-12 w-12 rounded-full bg-green-100 flex items-center justify-center text-green-600 font-bold text-lg">
                                        က
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-semibold text-gray-900">ကျော်ဇော်</p>
                                        <p class="text-xs text-gray-500">သင်္ချာ - ရန်ကင်း</p>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <div class="flex">
                                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                        <svg class="w-5 h-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                    </div>
                                    <span class="ml-2 text-sm font-semibold text-gray-700">4.0</span>
                                </div>
                            </div>
                            <p class="text-sm text-gray-600 mb-2">သင်ကြားမှု ကောင်းပါတယ်။ အချိန် ပိုနေရင် ပိုကောင်းမှာ ပါ။</p>
                            <p class="text-xs text-gray-400">၅ ရက် အကြာက</p>
                        </div>

                        <!-- Feedback Item 3 -->
                        <div class="border border-gray-200 rounded-xl p-4 hover:shadow-md transition-shadow duration-200">
                            <div class="flex items-start justify-between mb-3">
                                <div class="flex items-center">
                                    <div class="h-12 w-12 rounded-full bg-purple-100 flex items-center justify-center text-purple-600 font-bold text-lg">
                                        သ
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-semibold text-gray-900">သန်းထွန်း</p>
                                        <p class="text-xs text-gray-500">အင်္ဂလိပ်စာ - ဗဟန်း</p>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <div class="flex">
                                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                    </div>
                                    <span class="ml-2 text-sm font-semibold text-gray-700">5.0</span>
                                </div>
                            </div>
                            <p class="text-sm text-gray-600 mb-2">အလွန် ကောင်းပါတယ်။ ကျောင်းသား တို့ အတွက် အထောက်အကူ ပြုတဲ့ ဆရာမ ဖြစ်ပါတယ်။</p>
                            <p class="text-xs text-gray-400">၁ ပတ် အကြာက</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="teacherSosModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-4">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-red-500">Emergency</p>
                    <h3 class="mt-1 text-2xl font-bold text-gray-900">One-Tap SOS</h3>
                </div>
                <button type="button" id="closeTeacherSosModal" class="rounded-full border border-gray-200 p-2 text-gray-500 transition hover:bg-gray-100 hover:text-gray-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <div class="rounded-xl border border-red-100 bg-red-50 p-4 text-sm text-red-700">
                This will trigger an urgent emergency alert to the school admin and your emergency contacts.
            </div>

            <div class="mt-5 space-y-3 text-sm text-gray-600">
                <div class="flex items-center justify-between rounded-lg bg-gray-50 px-3 py-2">
                    <span>Safety status</span>
                    <span class="font-semibold text-red-600">Needs help</span>
                </div>
                <div class="flex items-center justify-between rounded-lg bg-gray-50 px-3 py-2">
                    <span>Location</span>
                    <span class="font-semibold text-gray-800">Current classroom</span>
                </div>
            </div>

            <div class="mt-6 flex gap-3">
                <button type="button" id="closeTeacherSosModalSecondary" class="flex-1 rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-100">Cancel</button>
                <button type="button" id="confirmTeacherSos" class="flex-1 rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700">Send Alert</button>
            </div>
        </div>
    </div>

    <div id="teacherSosToast" class="fixed bottom-6 left-1/2 z-50 hidden -translate-x-1/2 rounded-full bg-gray-900 px-4 py-2 text-sm font-medium text-white shadow-lg">
        SOS alert sent to school support.
    </div>

    <button type="button" class="sos-trigger fixed bottom-6 right-6 z-40 flex h-16 w-16 items-center justify-center rounded-full bg-red-600 text-lg font-bold text-white shadow-2xl shadow-red-300 transition hover:scale-105 hover:bg-red-700 focus:outline-none focus:ring-4 focus:ring-red-200">
        SOS
    </button>

    @include('partials.footer')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('teacherSosModal');
            const toast = document.getElementById('teacherSosToast');
            const triggerButtons = document.querySelectorAll('.sos-trigger');
            const closeButtons = [
                document.getElementById('closeTeacherSosModal'),
                document.getElementById('closeTeacherSosModalSecondary')
            ];
            const confirmButton = document.getElementById('confirmTeacherSos');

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