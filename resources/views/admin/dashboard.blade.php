<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomeSayar|Admin Dashboard</title>
    <link rel="icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .admin-dashboard {
            background:
                radial-gradient(ellipse at 4% 0%, rgba(16, 185, 129, 0.13), transparent 34rem),
                linear-gradient(135deg, #f8fbf9 0%, #f1f7f4 52%, #f8fafc 100%);
        }

        .dashboard-titlebar {
            background: linear-gradient(120deg, #064e3b 0%, #047857 58%, #0f766e 100%);
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 18px 38px rgba(6, 78, 59, 0.18);
        }

        .dashboard-stat-card {
            position: relative;
            overflow: hidden;
            border-radius: 1.25rem;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
            transition: transform 180ms ease, box-shadow 180ms ease;
        }

        .dashboard-stat-card::before {
            position: absolute;
            top: 0;
            right: 0;
            left: 0;
            height: 4px;
            background: linear-gradient(90deg, #10b981, #6ee7b7);
            content: "";
        }

        .dashboard-stat-card:nth-child(2)::before {
            background: linear-gradient(90deg, #059669, #6ee7b7);
        }

        .dashboard-stat-card:nth-child(3)::before {
            background: linear-gradient(90deg, #d97706, #fcd34d);
        }

        .dashboard-stat-card:nth-child(4)::before {
            background: linear-gradient(90deg, #7c3aed, #c4b5fd);
        }

        .dashboard-stat-card:nth-child(5)::before {
            background: linear-gradient(90deg, #0f766e, #5eead4);
        }

        .dashboard-stat-card:nth-child(6)::before {
            background: linear-gradient(90deg, #2563eb, #93c5fd);
        }

        .dashboard-stat-card:nth-child(7)::before {
            background: linear-gradient(90deg, #4f46e5, #c7d2fe);
        }

        .dashboard-stat-card:nth-child(8)::before {
            background: linear-gradient(90deg, #e11d48, #fecdd3);
        }

        .dashboard-stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 32px rgba(15, 23, 42, 0.1);
        }

        .dashboard-panel,
        .dashboard-table {
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 1.25rem;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.06);
        }

        .dashboard-action {
            border: 1px solid #e8efeb;
            background: rgba(255, 255, 255, 0.88);
            box-shadow: 0 3px 10px rgba(15, 23, 42, 0.03);
            transition: transform 160ms ease, box-shadow 160ms ease, border-color 160ms ease;
        }

        .dashboard-action:hover {
            transform: translateY(-2px);
            border-color: #a7f3d0;
            background: #fff;
            box-shadow: 0 10px 20px rgba(6, 78, 59, 0.08);
        }

        .dashboard-action-payout {
            border-color: #e1dedef0;
        }

        .dashboard-action-payout:hover {
            border-color: #47e5abe6;
        }

        .dashboard-activity-list > div {
            padding-bottom: 1rem;
            border-bottom: 1px solid #eef2f0;
        }

        .dashboard-activity-list > div:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }

        .dashboard-table-wrap {
            overflow-x: auto;
        }

        .dashboard-table thead {
            background: #f5faf7;
        }

        @media (prefers-reduced-motion: reduce) {
            .dashboard-stat-card,
            .dashboard-action {
                transition: none;
            }

            .dashboard-stat-card:hover,
            .dashboard-action:hover {
                transform: none;
            }
        }
    </style>
</head>
<body>
    @include('partials.navigation')
    <div class="admin-dashboard min-h-screen p-4 sm:p-6">
        <div class="max-w-7xl mx-auto">
            <div class="dashboard-titlebar mb-6 flex flex-col gap-4 rounded-2xl px-5 py-5 text-white sm:flex-row sm:items-center sm:justify-between sm:px-7">
                <div class="flex items-center">
                    <div class="mr-4 flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl bg-white bg-opacity-10">
                        <svg class="h-7 w-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="mb-1 text-xs font-semibold uppercase tracking-widest text-green-100">HomeSayar • Admin</p>
                        <h2 class="text-2xl font-bold leading-tight sm:text-3xl">Admin Dashboard</h2>
                        <p class="mt-1 text-sm text-green-100">Platform overview and daily operations</p>
                    </div>
                </div>
                <div class="flex items-center self-start rounded-xl border border-white border-opacity-20 bg-white bg-opacity-10 px-4 py-3 text-sm font-medium sm:self-auto">
                    <svg class="mr-2 h-5 w-5 text-green-100" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    {{ now()->format('F j, Y') }}
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="dashboard-stats mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <!-- Total Teachers -->
                <div class="dashboard-stat-card bg-white p-4 border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">စုစုပေါင်း ဆရာများ</p>
                            <p class="text-2xl font-bold text-gray-800 mt-2">156</p>
                        </div>
                        <div class="h-12 w-12 rounded-full bg-blue-100 flex items-center justify-center">
                            <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-3 flex items-center text-sm">
                        <span class="text-green-600 font-semibold">+12%</span>
                        <span class="text-gray-500 ml-2">ယခင်လမှ</span>
                    </div>
                </div>

                <!-- Total Parents -->
                <div class="dashboard-stat-card bg-white p-4 border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">စုစုပေါင်း မိဘများ</p>
                            <p class="text-2xl font-bold text-gray-800 mt-2">342</p>
                        </div>
                        <div class="h-12 w-12 rounded-full bg-green-100 flex items-center justify-center">
                            <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-3 flex items-center text-sm">
                        <span class="text-green-600 font-semibold">+8%</span>
                        <span class="text-gray-500 ml-2">ယခင်လမှ</span>
                    </div>
                </div>

                <!-- Total Students -->
                <div class="dashboard-stat-card bg-white p-4 border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Total Students</p>
                            <p class="mt-2 text-2xl font-bold text-gray-800">0</p>
                        </div>
                        <div class="h-12 w-12 rounded-full bg-indigo-100 flex items-center justify-center">
                            <svg class="h-7 w-7 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0v6m-6-3.5c1.5 1.5 3.5 2.5 6 2.5s4.5-1 6-2.5"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-3 flex items-center text-sm">
                        <span class="text-gray-500">Registered students</span>
                    </div>
                </div>

                <!-- Total Applicants -->
                <div class="dashboard-stat-card bg-white p-4 border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Total Applicants</p>
                            <p class="mt-2 text-2xl font-bold text-gray-800">{{ number_format($totalApplicants ?? 0) }}</p>
                        </div>
                        <div class="h-12 w-12 rounded-full bg-rose-100 flex items-center justify-center">
                            <svg class="h-7 w-7 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l5 5v11a2 2 0 01-2 2zM14 3v5h5"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-3 flex items-center text-sm">
                        <span class="text-gray-500">Teacher profile applicants</span>
                    </div>
                </div>

                <!-- Pending Verifications -->
                <div class="dashboard-stat-card bg-white p-4 border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">စစ်ဆေးရန် လိုအပ်သည်</p>
                            <p class="text-2xl font-bold text-gray-800 mt-2">23</p>
                        </div>
                        <div class="h-12 w-12 rounded-full bg-yellow-100 flex items-center justify-center">
                            <svg class="w-7 h-7 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-3 flex items-center text-sm">
                        <span class="text-yellow-600 font-semibold">အရေးကြီး</span>
                        <span class="text-gray-500 ml-2">လုပ်ဆောင်ရန် လိုအပ်သည်</span>
                    </div>
                </div>

                <!-- Teacher Requests -->
                <div class="dashboard-stat-card bg-white p-4 border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">ဆရာ တောင်းဆိုမှုများ</p>
                            <p class="text-2xl font-bold text-gray-800 mt-2">{{ number_format($totalTeacherRequests) }}</p>
                        </div>
                        <div class="h-12 w-12 rounded-full bg-purple-100 flex items-center justify-center">
                            <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-3 flex items-center text-sm">
                        <span class="text-purple-600 font-semibold">{{ number_format($pendingTeacherRequests) }}</span>
                        <span class="text-gray-500 ml-2">စောင့်ဆိုင်းနေသည်</span>
                    </div>
                </div>

                <!-- Currently Online -->
                <div class="dashboard-stat-card bg-white p-4 border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">လက်ရှိ အွန်လိုင်း</p>
                            <p class="text-2xl font-bold text-gray-800 mt-2">28</p>
                        </div>
                        <div class="h-12 w-12 rounded-full bg-teal-100 flex items-center justify-center">
                            <svg class="w-7 h-7 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-3 flex items-center text-sm">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2 animate-pulse"></span>
                        <span class="text-teal-600 font-semibold">အသက်သွင်း</span>
                    </div>
                </div>

                <!-- Total Income -->
                <div class="dashboard-stat-card bg-white p-4 border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Total Income</p>
                            <p class="mt-2 text-2xl font-bold text-gray-800">MMK {{ rtrim(rtrim(number_format($walletBalance / 1000, 2), '0'), '.') }}K</p>
                        </div>
                        <div class="h-12 w-12 rounded-full bg-blue-100 flex items-center justify-center">
                            <svg class="h-7 w-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-3.314 0-6 1.343-6 3s2.686 3 6 3 6 1.343 6 3-2.686 3-6 3m0-12c3.314 0 6 1.343 6 3M12 8V5m0 15v-3m9-5H3"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-3 flex items-center text-sm">
                        <span class="text-gray-500">Current admin wallet balance</span>
                    </div>
                </div>                

            </div>

            <!-- Quick Links -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Quick Actions -->
                <div class="dashboard-panel bg-white p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        လျင်မြန်သော လုပ်ဆောင်ချက်များ
                    </h3>
                    <div class="grid grid-cols-2 gap-4">
                        <a href="{{ route('admin.catalog.index') }}" class="dashboard-action flex items-center rounded-xl p-4">
                            <div class="mr-3 flex h-10 w-10 items-center justify-center rounded-full bg-purple-500">
                                <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v12m6-6H6m15 6V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2h14a2 2 0 002-2z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Class &amp; Course Management</p>
                                <p class="text-xs text-gray-500">Manage classes and courses</p>
                            </div>
                        </a>
                        <a href="/admin/teacher_list" class="dashboard-action flex items-center p-4 rounded-xl">
                            <div class="h-10 w-10 rounded-full bg-green-500 flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">ဆရာ စာရင်း</p>
                                <p class="text-xs text-gray-500">Teacher List</p>
                            </div>
                        </a>
                        <a href="{{ route('admin.teacher-payouts.create') }}" class="dashboard-action dashboard-action-payout flex w-full items-center rounded-xl p-4 text-left">
                            <div class="mr-3 flex h-10 w-10 bg-red-500 items-center justify-center rounded-full bg-emerald-600">
                                <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-green-900">ဆရာ လစာထုတ်ပေးရန်</p>
                                <p class="text-xs text-green-800">Record Teacher Payout</p>
                            </div>
                        </a>
                        <a href="{{ route('admin.teacher_request_list') }}" class="dashboard-action flex items-center p-4 rounded-xl">
                            <div class="h-10 w-10 rounded-full bg-indigo-500 flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 12h6m-6 4h6"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">ဆရာ တောင်းဆိုမှု အခြေအနေ</p>
                                <p class="text-xs text-gray-500">Teacher Request Status</p>
                            </div>
                        </a>
                        <a href="/admin/payment-verification-list" class="dashboard-action flex items-center p-4 rounded-xl">
                            <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 1.343-3 3v1H7a2 2 0 00-2 2v4a2 2 0 002 2h10a2 2 0 002-2v-4a2 2 0 00-2-2h-2v-1c0-1.657-1.343-3-3-3zm0 0V5m0 0a2 2 0 100 4 2 2 0 000-4z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">ငွေပေးချေမှု စစ်ဆေးမှု</p>
                                <p class="text-xs text-gray-500">Payments</p>
                            </div>
                        </a>
                        <a href="/admin/attendance-verification" class="dashboard-action flex items-center p-4 rounded-xl">
                            <div class="h-10 w-10 rounded-full bg-red-500 flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Attendance စစ်ဆေးရန်</p>
                                <p class="text-xs text-gray-500">Attendances</p>
                            </div>
                        </a>
                        <a href="/admin/teacher/rating/list" class="dashboard-action flex items-center p-4 rounded-xl">
                            <div class="h-10 w-10 rounded-full bg-yellow-500 flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Rating စစ်ဆေးရန်</p>
                                <p class="text-xs text-gray-500">Verify Rating</p>
                            </div>
                        </a>
                        <a href="/admin/feedback/list" class="dashboard-action flex items-center p-4 rounded-xl">
                            <div class="h-10 w-10 rounded-full bg-indigo-500 flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Feedback စစ်ဆေးရန်</p>
                                <p class="text-xs text-gray-500">Verify Feedback</p>
                            </div>
                        </a>
                        <!-- User Management -->
                        <a href="/admin/users" class="dashboard-action flex items-center p-4 rounded-xl">
                            <div class="h-10 w-10 rounded-full bg-gray-500 flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">အသုံးပြုသူ စီမံခန့်ခွဲမှု</p>
                                <p class="text-xs text-gray-500">User Management</p>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="dashboard-panel bg-white p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Recent Activity</h3>
                    <div class="dashboard-activity-list space-y-4">
                        @forelse ($recentAdminActivities as $activity)
                            @if ($activity['type'] === 'parent_deposit')
                                @php
                                    $activityDeposit = $activity['data'];
                                    $depositMethodLabel = match ($activityDeposit->payment_method) {
                                        'kpay' => 'KPay',
                                        'cb_pay' => 'CB Pay',
                                        'aya_pay' => 'AYA Pay',
                                        default => 'bank transfer',
                                    };
                                    $depositStatusLabel = match ($activityDeposit->status) {
                                        'approved' => 'approved',
                                        'rejected' => 'rejected',
                                        'teacher_approved' => 'teacher approved, awaiting admin verification',
                                        default => 'awaiting teacher approval',
                                    };
                                @endphp
                                <div class="flex items-start">
                                    <div class="mr-3 mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full {{ $activityDeposit->status === 'approved' ? 'bg-green-100 text-green-600' : ($activityDeposit->status === 'rejected' ? 'bg-red-100 text-red-600' : ($activityDeposit->status === 'teacher_approved' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700')) }}">
                                        <span class="text-sm font-bold" aria-hidden="true">₭</span>
                                    </div>
                                    <div class="flex-1">
                                        @if ($activity['event'] === 'submitted')
                                            <p class="text-sm text-gray-800">
                                                {{ $activityDeposit->user->name }} submitted a {{ number_format((float) $activityDeposit->amount, 2) }} MMK {{ $depositMethodLabel }} deposit.
                                            </p>
                                            <p class="text-xs text-gray-600">{{ $activityDeposit->training_code }} · {{ $depositStatusLabel }}</p>
                                        @elseif ($activity['event'] === 'teacher_approved')
                                            <p class="text-sm text-gray-800">
                                                {{ $activityDeposit->teacherApprover?->name ?? 'Teacher' }} approved {{ $activityDeposit->user->name }}'s {{ number_format((float) $activityDeposit->amount, 2) }} MMK training payment.
                                            </p>
                                            <p class="text-xs text-gray-600">{{ $activityDeposit->training_code }} · Teacher approved</p>
                                        @else
                                            <p class="text-sm text-gray-800">
                                                {{ $activityDeposit->verifier?->name ?? 'Admin' }} {{ $activityDeposit->status === 'approved' ? 'verified' : 'rejected' }} {{ $activityDeposit->user->name }}'s {{ number_format((float) $activityDeposit->amount, 2) }} MMK training payment.
                                            </p>
                                            <p class="text-xs text-gray-600">{{ $activityDeposit->training_code }} · Admin {{ $activityDeposit->status === 'approved' ? 'verified' : 'rejected' }}</p>
                                        @endif
                                        <p class="text-xs text-gray-500">{{ $activity['at']?->diffForHumans() ?? '—' }}</p>
                                    </div>
                                </div>
                            @elseif ($activity['type'] === 'teacher_membership')
                                @php
                                    $membershipPayment = $activity['data'];
                                    $membershipStatusLabel = ucfirst($membershipPayment->status);
                                @endphp
                                <div class="flex items-start">
                                    <div class="mr-3 mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full {{ $membershipPayment->status === 'approved' ? 'bg-green-100 text-green-700' : ($membershipPayment->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                                        <span class="text-sm font-bold" aria-hidden="true">₭</span>
                                    </div>
                                    <div class="flex-1">
                                        @if ($activity['event'] === 'submitted')
                                            <p class="text-sm text-gray-800">
                                                {{ $membershipPayment->user->name }} submitted an annual membership payment.
                                            </p>
                                            <p class="text-xs text-gray-600">
                                                {{ number_format((float) $membershipPayment->amount) }} MMK · {{ $membershipPayment->transaction_code }} · Pending admin review
                                            </p>
                                        @else
                                            <p class="text-sm text-gray-800">
                                                {{ $membershipPayment->reviewer?->name ?? 'Admin' }} {{ $membershipPayment->status === 'approved' ? 'approved' : 'rejected' }} {{ $membershipPayment->user->name }}'s annual membership payment.
                                            </p>
                                            <p class="text-xs text-gray-600">
                                                {{ number_format((float) $membershipPayment->amount) }} MMK · {{ $membershipPayment->transaction_code }} · {{ $membershipStatusLabel }}
                                            </p>
                                        @endif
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
                                            You transferred {{ number_format((float) $activityPayout->amount, 2) }} MMK to {{ $activityPayout->teacher_name }}.
                                        </p>
                                        <p class="text-xs text-gray-600">
                                            {{ $activityPayout->teacher_code }} · {{ $activityPayout->training_code }} · Reference {{ $activityPayout->transaction_code }}
                                        </p>
                                        <p class="text-xs text-gray-500">{{ $activity['at']?->diffForHumans() ?? '—' }}</p>
                                    </div>
                                </div>
                            @else
                                @php
                                    $activityRequest = $activity['data'];
                                    $teacherResponse = match ($activityRequest->teacher_response_status) {
                                        'pending' => 'Awaiting teacher response',
                                        'accepted' => 'Teacher accepted',
                                        'declined' => 'Teacher declined',
                                        default => 'No teacher selected',
                                    };
                                @endphp
                                <div class="flex items-start">
                                    <div class="mr-3 mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-indigo-600">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2m-3 7h3m-3 4h3"></path>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm text-gray-800">Parent request submitted by {{ $activityRequest->name }}.</p>
                                        <p class="text-xs text-gray-600">
                                            {{ $activityRequest->subject_name ?? $activityRequest->subject }} ·
                                            {{ $activityRequest->class_name ?? $activityRequest->class }} ·
                                            {{ $teacherResponse }}
                                            @if ($activityRequest->selected_teacher_name)
                                                ({{ $activityRequest->selected_teacher_name }}{{ $activityRequest->selected_teacher_code ? ' · '.$activityRequest->selected_teacher_code : '' }})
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

            <!-- Recent Teacher Requests Table -->
            <div class="dashboard-table mb-8 overflow-hidden bg-white">
                <div class="bg-gradient-to-r from-purple-500 to-indigo-600 px-6 py-4 flex items-center justify-between">
                    <h3 class="text-xl font-bold text-white">လတ်တလော ဆရာတောင်းဆိုမှုများ</h3>
                    <a href="{{ route('admin.teacher_request_list') }}" class="text-white text-sm hover:underline">အားလုံးကြည့်ရန် →</a>
                </div>
                <div class="dashboard-table-wrap p-4 sm:p-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">မိဘ</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">လိုအပ်ချက်</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">နေရာ</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">သင်ကြားမှုပုံစံ</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">တင်ပြသည့်ရက်</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">ဖိုင်</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($recentTeacherRequests as $teacherRequest)
                                <tr class="align-top hover:bg-green-50">
                                    <td class="px-5 py-4 text-sm">
                                        <div class="font-semibold text-gray-900">{{ $teacherRequest->name }}</div>
                                        <div class="text-gray-500">{{ $teacherRequest->phone }}</div>
                                    </td>
                                    <td class="px-5 py-4 text-sm">
                                        <div class="font-medium text-gray-900">{{ $teacherRequest->subject_name ?? $teacherRequest->subject }}</div>
                                        <div class="text-gray-500">{{ $teacherRequest->class_name ?? $teacherRequest->class }}</div>
                                    </td>
                                    <td class="px-5 py-4 text-sm text-gray-600">
                                        {{ collect([$teacherRequest->township_name, $teacherRequest->city_name])->filter()->join(', ') ?: '—' }}
                                    </td>
                                    <td class="px-5 py-4 text-sm text-gray-600">
                                        {{ $teacherRequest->teaching_mode === 'online' ? 'Online' : 'အိမ်တိုင်ရာရောက်' }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                        {{ $teacherRequest->created_at?->format('Y-m-d H:i') ?? '—' }}
                                        <div class="mt-1 text-xs">{{ ucfirst($teacherRequest->status) }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-sm">
                                        @if ($teacherRequest->attachment)
                                            <a href="{{ route('admin.teacher_requests.attachment', $teacherRequest) }}" class="font-semibold text-green-700 underline hover:text-green-900">Download</a>
                                        @else
                                            <span class="text-gray-400">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-10 text-center text-sm text-gray-500">
                                        ဆရာတောင်းဆိုမှု မရှိသေးပါ။
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recent Teachers Table -->
            <div class="dashboard-table overflow-hidden bg-white">
                <div class="bg-gradient-to-r from-green-500 to-emerald-600 px-6 py-4 flex items-center justify-between">
                    <h3 class="text-xl font-bold text-white">လတ်တလော ဆရာများ</h3>
                    <a href="/admin/teacher_list" class="text-white text-sm hover:underline">အားလုံးကြည့်ရန် →</a>
                </div>
                <div class="dashboard-table-wrap p-4 sm:p-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">ဆရာအမည်</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">ဘာသာရပ်</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">မြို့နယ်</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">အခြေအနေ</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($recentTeachers as $teacher)
                                <tr class="transition-colors duration-200 hover:bg-green-50">
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="flex items-center">
                                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-100 text-green-600">
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7-7h14a7 7 0 00-7-7z"></path>
                                                </svg>
                                            </div>
                                            <div class="ml-3">
                                                <a href="{{ route('admin.teachers.show', $teacher) }}" class="text-sm font-medium text-gray-900 hover:text-green-700">
                                                    {{ $teacher->name }}
                                                </a>
                                                <div class="text-xs text-gray-500">{{ $teacher->teacher_code ?: 'No teacher code' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ collect($teacher->preferred_subject_ids ?? [])->map(fn ($subjectId) => $recentTeacherSubjects->get($subjectId))->filter()->join(', ') ?: ($teacher->other_subjects ?: '—') }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                        {{ $teacher->township?->name ?: $teacher->city?->name ?: '—' }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        @if ($teacher->user?->isBanned())
                                            <span class="inline-flex rounded-full bg-red-100 px-2 py-1 text-xs font-semibold leading-5 text-red-800">Banned</span>
                                        @elseif ($teacher->status === 'approved' && $teacher->hasActiveAnnualMembership())
                                            <span class="inline-flex rounded-full bg-green-100 px-2 py-1 text-xs font-semibold leading-5 text-green-800">Approved · Membership active</span>
                                        @elseif ($teacher->status === 'approved' && $teacher->isAnnualMembershipExpired())
                                            <span class="inline-flex rounded-full bg-red-100 px-2 py-1 text-xs font-semibold leading-5 text-red-800">Membership expired</span>
                                        @elseif ($teacher->status === 'approved')
                                            <span class="inline-flex rounded-full bg-amber-100 px-2 py-1 text-xs font-semibold leading-5 text-amber-800">Membership unpaid</span>
                                        @else
                                            <span class="inline-flex rounded-full bg-gray-100 px-2 py-1 text-xs font-semibold leading-5 text-gray-800">{{ ucfirst($teacher->status) }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">
                                        No teacher applications have been submitted yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </div>
    @include('partials.footer')
</body>
</html>