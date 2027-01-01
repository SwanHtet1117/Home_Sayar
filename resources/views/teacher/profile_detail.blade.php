<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomeSayar|Teacher Profile</title>
    <link rel="icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    @include('partials.navigation')
    <div class="p-6 bg-gradient-to-br from-green-50 via-emerald-50 to-teal-50 min-h-screen">
        <div class="max-w-5xl mx-auto">
            <!-- Header -->
            <div class="flex items-center mb-6">
                <svg class="w-8 h-8 mr-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                <h2 class="text-2xl font-bold text-gray-800">Teacher Profile (ဆရာပရိုဖိုင်း)</h2>
            </div>

            <!-- Profile Card -->
            <div class="bg-white shadow-lg rounded-2xl overflow-hidden border border-gray-100">
                <!-- Profile Header -->
                <div class="bg-gradient-to-r from-green-500 to-emerald-600 px-6 py-8">
                    @if (session('success'))
                        <div class="mb-4 rounded-lg border border-green-200 bg-white px-4 py-3 text-sm font-medium text-green-800" role="status">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if ($errors->has('payment') || $errors->has('payment_method') || $errors->has('payment_date') || $errors->has('sender_account') || $errors->has('transaction_code') || $errors->has('receipt') || $errors->has('notes'))
                        <div class="mb-4 rounded-lg border border-red-200 bg-white px-4 py-3 text-sm font-medium text-red-700" role="alert">
                            Please correct the annual membership payment fields and try again.
                        </div>
                    @endif
                    @if ($errors->has('profile_photo'))
                        <div class="mb-4 rounded-lg border border-red-200 bg-white px-4 py-3 text-sm font-medium text-red-700" role="alert">
                            {{ $errors->first('profile_photo') }}
                        </div>
                    @endif
                    <div class="flex items-center">
                        <form method="POST" action="{{ route('teacher.profile.photo.update') }}" enctype="multipart/form-data">
                            @csrf
                            <label for="teacher-profile-photo" class="group relative block h-24 w-24 cursor-pointer rounded-full focus-within:ring-2 focus-within:ring-white focus-within:ring-offset-2 focus-within:ring-offset-green-600" title="Upload teacher profile photo">
                                <span id="teacher-profile-photo-preview" class="block h-24 w-24 overflow-hidden rounded-full bg-white shadow-lg">
                                    @if ($profile?->profile_photo)
                                        <img src="{{ asset('storage/' . ltrim($profile->profile_photo, '/')) }}" alt="Teacher profile photo" class="h-full w-full object-cover">
                                    @else
                                        <span class="flex h-full w-full items-center justify-center text-green-600">
                                            <svg class="w-14 h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                        </span>
                                    @endif
                                </span>
                                <span class="absolute -bottom-1 -right-1 flex h-8 w-8 items-center justify-center rounded-full border-2 border-white bg-green-700 text-white shadow-md transition group-hover:bg-green-800" aria-label="Upload profile photo">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8h3l2-3h8l2 3h3v11H3V8z"></path>
                                        <circle cx="12" cy="13" r="3"></circle>
                                    </svg>
                                </span>
                                <input type="file" id="teacher-profile-photo" name="profile_photo" accept="image/*" class="hidden">
                            </label>
                        </form>
                        <div class="ml-6 text-white">
                            <h3 class="text-2xl font-bold mb-1">{{ $profile?->name ?: auth()->user()->name }}</h3>
                            @if ($profile?->teacher_code)
                                <p class="text-sm font-medium text-white">Teacher code: {{ $profile->teacher_code }}</p>
                            @endif
                            <p class="text-emerald-700">{{ $profile?->career_level ?: 'Teacher' }}</p>
                            <p class="text-emerald-700 text-sm">
                                {{ $profile?->gender ? ($profile->gender === 'male' ? 'ဆရာ (Male)' : 'ဆရာမ (Female)') : 'Gender not provided' }}
                            </p>
                            <div class="flex items-center mt-2">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                                <span class="text-sm">{{ $profile?->phone ?: 'Phone not provided' }}</span>
                            </div>
                        </div>
                        <div class="ml-auto flex flex-col items-end gap-3">
                            @php
                                $ratingAverage = (float) ($profile?->ratings_avg_rating ?? 0);
                                $ratingCount = (int) ($profile?->ratings_count ?? 0);
                                $roundedRating = $ratingCount ? (int) round($ratingAverage) : 0;
                            @endphp
                            <div class="flex items-center gap-2 rounded-full bg-white/15 px-3 py-1.5" aria-label="{{ $ratingCount ? 'Rating: '.number_format($ratingAverage, 1).' out of 5 from '.$ratingCount.' parent ratings' : 'No parent ratings yet' }}">
                                <span class="text-sm font-semibold text-emerald-700">
                                    {{ $ratingCount ? number_format($ratingAverage, 1) : 'No ratings' }}
                                </span>
                                @if ($ratingCount)
                                    <div class="flex items-center space-x-0.5" aria-hidden="true">
                                        @for ($star = 1; $star <= 5; $star++)
                                            <svg class="h-4 w-4 {{ $star <= $roundedRating ? 'text-yellow-500' : 'text-gray-400' }}" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                            </svg>
                                        @endfor
                                    </div>
                                    <span class="text-xs text-emerald-700">({{ $ratingCount }})</span>
                                @endif
                            </div>
                            <span class="px-4 py-2 bg-green-100 text-green-800 rounded-full text-sm font-semibold shadow-lg">
                                {{ $profile?->status === 'approved' ? '✓ Verified' : ucfirst($profile?->status ?: 'Pending') }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Profile Content -->
                <div class="p-6">
                    @php($latestMembershipPayment = $profile?->membershipPayments->sortByDesc('created_at')->first())
                    @if (! $profile?->hasActiveAnnualMembership() || $latestMembershipPayment?->status !== 'approved')
                    <section class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-5">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Annual teacher membership</h3>
                                <p class="mt-1 text-red-700 font-small">Annual fee: {{ number_format(\App\Http\Controllers\TeacherMembershipPaymentController::ANNUAL_FEE) }} MMK</p>
                                @if ($profile?->hasActiveAnnualMembership())
                                    <p class="mt-2 text-sm font-semibold text-green-800">Valid through {{ $profile->annual_membership_expires_at->format('Y-m-d') }}</p>
                                @elseif ($profile?->isAnnualMembershipExpired())
                                    <p class="mt-2 text-sm font-semibold text-red-700">Expired on {{ $profile->annual_membership_expires_at->format('Y-m-d') }}</p>
                                @else
                                    <p class="mt-2 text-sm font-semibold text-amber-800">Not active — parent search and matching require an approved application and a valid annual membership.</p>
                                @endif
                                @if ($latestMembershipPayment)
                                    <p class="mt-2 text-sm text-gray-700">
                                        Latest payment: <span class="font-semibold">{{ ucfirst($latestMembershipPayment->status) }}</span>
                                        · {{ number_format((float) $latestMembershipPayment->amount) }} MMK
                                        · {{ $latestMembershipPayment->transaction_code }}
                                    </p>
                                @endif
                            </div>
                            @if (in_array($profile?->status, ['pending', 'approved'], true) && $latestMembershipPayment?->status !== 'pending')
                                <form method="POST" action="{{ route('teacher.membership-payments.store') }}" enctype="multipart/form-data" class="w-full space-y-4 rounded-lg border border-green-200 bg-white p-4">
                                    @csrf
                                    <h4 class="font-semibold text-gray-800">Submit annual fee payment</h4>
                                    <div class="grid gap-4 md:grid-cols-2">
                                        <div>
                                            <label for="membership-payment-method" class="mb-1 block text-sm font-medium text-gray-700">Payment method</label>
                                            <select id="membership-payment-method" name="payment_method" required class="w-full rounded-lg border border-green-300 bg-white px-3 py-2">
                                                <option value="kpay" @selected(old('payment_method', 'kpay') === 'kpay')>KPay</option>
                                                <option value="cb_pay" @selected(old('payment_method') === 'cb_pay')>CB Pay</option>
                                                <option value="aya_pay" @selected(old('payment_method') === 'aya_pay')>AYA Pay</option>
                                                <option value="bank_transfer" @selected(old('payment_method') === 'bank_transfer')>Bank transfer</option>
                                            </select>
                                            @error('payment_method') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                        </div>
                                        <div>
                                            <label for="membership-payment-date" class="mb-1 block text-sm font-medium text-gray-700">Payment date</label>
                                            <input id="membership-payment-date" type="date" name="payment_date" value="{{ old('payment_date') }}" max="{{ now()->toDateString() }}" required class="w-full rounded-lg border border-green-300 bg-white px-3 py-2">
                                            @error('payment_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                        </div>
                                        <div>
                                            <label for="membership-sender-account" class="mb-1 block text-sm font-medium text-gray-700">Sender account / phone</label>
                                            <input id="membership-sender-account" type="text" name="sender_account" maxlength="100" value="{{ old('sender_account') }}" class="w-full rounded-lg border border-green-300 bg-white px-3 py-2">
                                            @error('sender_account') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                        </div>
                                        <div>
                                            <label for="membership-transaction-code" class="mb-1 block text-sm font-medium text-gray-700">Transaction code</label>
                                            <input id="membership-transaction-code" type="text" name="transaction_code" maxlength="100" value="{{ old('transaction_code') }}" required class="w-full rounded-lg border border-green-300 bg-white px-3 py-2">
                                            @error('transaction_code') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                        </div>
                                        <div class="md:col-span-2">
                                            <label for="membership-receipt" class="mb-1 block text-sm font-medium text-gray-700">Payment receipt (JPG, PNG, PDF; max 5MB)</label>
                                            <input id="membership-receipt" type="file" name="receipt" accept="image/jpeg,image/png,application/pdf" required class="block w-full text-sm text-gray-600">
                                            @error('receipt') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                        </div>
                                        <div class="md:col-span-2">
                                            <label for="membership-notes" class="mb-1 block text-sm font-medium text-gray-700">Notes</label>
                                            <textarea id="membership-notes" name="notes" rows="2" maxlength="2000" class="w-full rounded-lg border border-green-300 bg-white px-3 py-2">{{ old('notes') }}</textarea>
                                            @error('notes') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                        </div>
                                    </div>
                                    @error('payment') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                                    <button type="submit" class="rounded-lg bg-green-600 px-5 py-2 text-sm font-semibold text-white transition hover:bg-green-700">
                                        Submit payment for verification
                                    </button>
                                </form>
                            @elseif ($latestMembershipPayment?->status === 'pending')
                                <p class="rounded-lg bg-yellow-100 px-4 py-3 text-sm font-medium text-yellow-800">Your membership payment is awaiting admin verification.</p>
                            @endif
                        </div>
                    </section>
                    @endif
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Teaching Subjects -->
                        <div class="bg-gray-50 rounded-xl p-4">
                            <h4 class="text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                                သင်ကြားသည့် ဘာသာရပ်များ
                            </h4>
                            <div class="space-y-2">
                                @foreach ($subjects as $subject)
                                    <div class="flex items-center">
                                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                                        <span class="text-sm text-gray-700">{{ $subject }}</span>
                                    </div>
                                @endforeach
                                @if ($subjects->isEmpty() && ! $profile?->other_subjects)
                                    <p class="text-sm text-gray-500">Not provided</p>
                                @endif
                                @if ($profile?->other_subjects)
                                    <div class="mt-3 border-t border-gray-200 pt-2">
                                        <p class="text-xs font-medium font-bold text-emerald-700">Other Subjects</p>
                                        <p class="whitespace-pre-line text-sm text-gray-700">{{ $profile->other_subjects }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                                <!-- Preferred Classes -->
                                <div class="bg-gray-50 rounded-xl p-4">
                                    <h4 class="text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                        <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422A12.083 12.083 0 0118 16.5C18 18.985 15.314 21 12 21s-6-2.015-6-4.5c0-1.978.72-3.713 1.84-4.922L12 14z"></path>
                                        </svg>
                                        ဦးစားပေး သင်ကြားနိုင်သည့် အတန်းများ
                                    </h4>
                                    <div class="flex flex-wrap gap-2">
                                        @forelse ($classes as $class)
                                            <span class="px-3 py-1 bg-green-100 text-emerald-700 rounded-full text-xs font-medium">{{ $class }}</span>                                            
                                        @empty
                                            <span class="text-sm text-gray-500">Not provided</span>
                                        @endforelse
                                    </div>
                                </div>

                        <!-- Teaching Townships -->
                        <div class="bg-gray-50 rounded-xl p-4">
                            <h4 class="text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                သင်ကြားနိုင်သည့် မြို့နယ်များ
                            </h4>
                            <div class="flex flex-wrap gap-2">
                                @forelse ($preferredTownships as $township)
                                    <span class="px-3 py-1 bg-green-100 text-emerald-700 rounded-full text-xs font-medium">{{ $township }}</span>
                                @empty
                                    <span class="text-sm text-gray-500">Not provided</span>
                                @endforelse
                            </div>
                        </div>

                        <!-- Teaching Modes -->
                        <div class="bg-gray-50 rounded-xl p-4">
                            <h4 class="text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                                သင်ကြားမှုပုံစံ
                            </h4>
                            <div class="flex space-x-3">
                                @forelse ($profile?->teaching_modes ?? [] as $mode)
                                    <span class="px-3 py-1 {{ $mode === 'online' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700' }} rounded-lg text-xs font-medium">
                                        {{ $mode === 'onsite' ? 'On-site' : ucfirst($mode) }}
                                    </span>
                                @empty
                                    <span class="text-sm text-gray-500">Not provided</span>
                                @endforelse
                            </div>
                        </div>

                        <!-- Fees -->
                        <div class="bg-gray-50 rounded-xl p-4">
                            <h4 class="text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                သင်တန်းကြေး
                            </h4>
                            <p class="text-2xl font-bold text-green-600">Negotiable</p>
                            <p class="mt-1 text-xs text-gray-500">Agreed for each training request with admin assistance.</p>
                            <a href="{{ route('teacher.training-fees.index') }}" class="mt-2 inline-flex text-sm font-semibold text-green-700 underline hover:text-green-900">Manage my fee rules</a>
                        </div>

                        <!-- Contact Information -->
                        <div class="bg-gray-50 rounded-xl p-4">
                            <h4 class="text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                                ဆက်သွယ်ရန် အချက်အလက်များ
                            </h4>
                            <div class="space-y-2">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                    <span class="text-sm text-gray-700">{{ $profile?->phone ?: 'Not provided' }}</span>
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                    <span class="text-sm text-gray-700">{{ ($profile?->email ?: auth()->user()->email) ?: 'Not provided' }}</span>
                                </div>
                                <div class="flex items-start">
                                    <svg class="w-4 h-4 mr-2 text-green-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    <span class="text-sm text-gray-700">
                                        {{ collect([$profile?->detail_address, $profile?->township?->name, $profile?->city?->name])->filter()->join(', ') ?: 'Not provided' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Information -->
                    <section class="mt-6 rounded-xl bg-gray-50 p-4">
                        <h4 class="mb-1 text-sm font-semibold text-gray-800">Payout information</h4>
                        <p class="mb-4 text-xs text-gray-600">Private receiving details saved for your training-fee payouts.</p>
                        @if ($hasPayoutDetails)
                            <dl class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                                <div>
                                    <dt class="text-xs text-gray-500">Preferred method</dt>
                                    <dd class="mt-1 font-medium text-gray-900">{{ $payoutMethodLabel }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs text-gray-500">Account holder</dt>
                                    <dd class="mt-1 break-words font-medium text-gray-900">{{ $profile?->payout_account_name ?: 'Not provided' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs text-gray-500">Bank / wallet provider</dt>
                                    <dd class="mt-1 break-words font-medium text-gray-900">{{ $profile?->payout_bank_name ?: 'Not provided' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs text-gray-500">Account / phone number</dt>
                                    <dd class="mt-1 break-all font-medium text-gray-900">{{ $profile?->payout_account_number ?: 'Not provided' }}</dd>
                                </div>
                                <div class="sm:col-span-2 lg:col-span-3">
                                    <dt class="text-xs text-gray-500">Additional payout details</dt>
                                    <dd class="mt-1 whitespace-pre-line break-words text-gray-900">{{ $profile?->payout_other_details ?: 'Not provided' }}</dd>
                                </div>
                            </dl>
                        @else
                            <p class="text-sm text-gray-600">No payout information added yet. Use Edit Profile to add your receiving details.</p>
                        @endif
                    </section>

                    <!-- Education and Personal Details -->
                    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-gray-50 rounded-xl p-4">
                            <h4 class="text-sm font-semibold text-gray-700 mb-3">ပညာရေးအချက်အလက်</h4>
                            <dl class="space-y-2 text-sm">
                                <div class="flex justify-between gap-4"><dt class="text-gray-500">Degree</dt><dd class="text-right font-medium text-gray-700">{{ $profile?->degree ?: 'Not provided' }}</dd></div>
                                <div class="flex justify-between gap-4"><dt class="text-gray-500">Graduated year</dt><dd class="text-right font-medium text-gray-700">{{ $profile?->graduated_at?->format('Y-m-d') ?: 'Not provided' }}</dd></div>
                                <div class="flex justify-between gap-4"><dt class="text-gray-500">University / School</dt><dd class="text-right font-medium text-gray-700">{{ $profile?->university_school ?: 'Not provided' }}</dd></div>
                            </dl>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4">
                            <h4 class="text-sm font-semibold text-gray-700 mb-3">Additional profile information</h4>
                            <dl class="space-y-2 text-sm">
                                <div class="flex justify-between gap-4"><dt class="text-gray-500">Date of birth</dt><dd class="text-right font-medium text-gray-700">{{ $profile?->dob?->format('Y-m-d') ?: 'Not provided' }}</dd></div>
                                <div class="flex justify-between gap-4"><dt class="text-gray-500">Nationality</dt><dd class="text-right font-medium text-gray-700">{{ $profile?->nationality ?: 'Not provided' }}</dd></div>
                                <div class="flex justify-between gap-4"><dt class="text-gray-500">NRC / Passport</dt><dd class="text-right font-medium text-gray-700">{{ $profile?->nrc ?: 'Not provided' }}</dd></div>
                                <div class="flex justify-between gap-4"><dt class="text-gray-500">Experience</dt><dd class="text-right font-medium text-gray-700">{{ $profile?->experience_year ?: 'Not provided' }}</dd></div>
                                <div class="flex justify-between gap-4">
                                    <dt class="text-gray-500">Social media</dt>
                                    <dd class="text-right font-medium text-gray-700">
                                        @if ($profile?->social_media_link)
                                            <a href="{{ $profile->social_media_link }}" target="_blank" rel="noopener noreferrer" class="break-all text-green-700 underline hover:text-green-900">
                                                {{ $profile->social_media_link }}
                                            </a>
                                        @else
                                            Not provided
                                        @endif
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <!-- About Section -->
                    <div class="mt-6 bg-gray-50 rounded-xl p-4">
                        <h4 class="text-sm font-semibold text-gray-700 mb-3 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            သင်ကြားမှုအတွေ့အကြုံ
                        </h4>
                        <p class="text-sm text-gray-600 leading-relaxed">
                            {{ $profile?->experience ?: 'No teaching experience information provided.' }}
                        </p>
                    </div>

                    <!-- Documents Section -->
                    <div class="mt-6 bg-gray-50 rounded-xl p-4">
                        <div class="mb-3 flex items-center justify-between gap-3">
                            <h4 class="flex items-center text-sm font-semibold text-gray-700">
                                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                တင်ထားသော စာရွက်များ
                            </h4>
                            <span class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-800">
                                စုစုပေါင်း {{ $uploadedDocumentCount }} ဖိုင်
                            </span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            @foreach (($profile?->nrc_file ?? []) as $index => $file)
                            <div class="flex items-center p-3 bg-white rounded-lg border border-green-200">
                                <svg class="w-6 h-6 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <div>
                                    <p class="text-xs font-medium text-gray-700">NRC ကတ်ပြား {{ $index + 1 }}</p>
                                    <a href="{{ route('teacher.profile.documents.download', 'nrc-'.$index) }}" class="text-xs font-medium text-green-700 underline hover:text-green-900">
                                        Download document
                                    </a>
                                </div>
                            </div>
                            @endforeach
                            @foreach (($profile?->degree_file ?? []) as $index => $file)
                            <div class="flex items-center p-3 bg-white rounded-lg border border-green-200">
                                <svg class="w-6 h-6 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <div>
                                    <p class="text-xs font-medium text-gray-700">ဘွဲ့လက်မှတ် {{ $index + 1 }}</p>
                                    <a href="{{ route('teacher.profile.documents.download', 'degree-'.$index) }}" class="text-xs font-medium text-green-700 underline hover:text-green-900">
                                        Download document
                                    </a>
                                </div>
                            </div>
                            @endforeach
                            @foreach (($profile?->other_certificates ?? []) as $index => $file)
                            <div class="flex items-center p-3 bg-white rounded-lg border border-green-200">
                                <svg class="w-6 h-6 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <div>
                                    <p class="text-xs font-medium text-gray-700">အခြားလက်မှတ်များ {{ $index + 1 }}</p>
                                    <a href="{{ route('teacher.profile.documents.download', 'certificate-'.$index) }}" class="text-xs font-medium text-green-700 underline hover:text-green-900">
                                        Download document
                                    </a>
                                </div>
                            </div>
                            @endforeach
                            @foreach (($profile?->household_registration_file ?? []) as $index => $file)
                            <div class="flex items-center p-3 bg-white rounded-lg border border-green-200">
                                <svg class="w-6 h-6 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <div>
                                    <p class="text-xs font-medium text-gray-700">form-66/အိမ်ထောင်စုစာရင်း {{ $index + 1 }}</p>
                                    <a href="{{ route('teacher.profile.documents.download', 'household-'.$index) }}" class="text-xs font-medium text-green-700 underline hover:text-green-900">
                                        Download document
                                    </a>
                                </div>
                            </div>
                            @endforeach
                            @foreach (($profile?->other_files ?? []) as $index => $file)
                            <div class="flex items-center p-3 bg-white rounded-lg border border-green-200">
                                <svg class="w-6 h-6 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <div>
                                    <p class="text-xs font-medium text-gray-700">CV/Work Experiences {{ $index + 1 }}</p>
                                    <a href="{{ route('teacher.profile.documents.download', 'other-'.$index) }}" class="text-xs font-medium text-green-700 underline hover:text-green-900">
                                        Download document
                                    </a>
                                </div>
                            </div>
                            @endforeach
                            @if (empty($profile?->nrc_file) && empty($profile?->degree_file) && empty($profile?->household_registration_file) && empty($profile?->other_files) && empty($profile?->other_certificates))
                                <p class="text-sm text-gray-500">No documents uploaded</p>
                            @endif
                        </div>
                    </div> 

                    <!-- Teaching Video -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mt-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Teacher Video Clips
                        </h3>
                        @if ($teachingVideoUrl)
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="group relative aspect-video w-full max-w-xs overflow-hidden rounded-xl border border-green-200 bg-gray-900 shadow-sm">
                                    @if ($youtubeId)
                                        <img
                                            id="teacher-video-thumbnail"
                                            src="https://img.youtube.com/vi/{{ $youtubeId }}/hqdefault.jpg"
                                            alt="Teacher video thumbnail"
                                            class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                        >
                                        <button
                                            type="button"
                                            id="teacher-video-play"
                                            class="absolute inset-0 flex items-center justify-center bg-black/20 transition hover:bg-black/30"
                                            aria-label="Play teacher video"
                                        >
                                            <span class="flex h-16 w-16 items-center justify-center rounded-full bg-red-600 text-white shadow-lg transition group-hover:scale-110">
                                                <svg class="ml-1 h-8 w-8" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="M8 5v14l11-7z"></path>
                                                </svg>
                                            </span>
                                        </button>
                                    @else
                                        <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-green-700 to-emerald-900">
                                            <svg class="h-20 w-20 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                        <a
                                            href="{{ $teachingVideoUrl }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="absolute inset-0 flex items-center justify-center bg-black/20 transition hover:bg-black/30"
                                            aria-label="Open teacher video"
                                        >
                                            <span class="flex h-16 w-16 items-center justify-center rounded-full bg-green-600 text-white shadow-lg transition group-hover:scale-110">
                                                <svg class="ml-1 h-8 w-8" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="M8 5v14l11-7z"></path>
                                                </svg>
                                            </span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @else
                            <p class="text-sm text-gray-500">No teaching video provided</p>
                        @endif
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end space-x-3">
                    <a href="{{ route('teacher.dashboard') }}" class="px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-semibold rounded-lg transition-all duration-200 transform hover:scale-105 shadow-md hover:shadow-lg">
                        Cancel
                    </a>
                    <a href="{{ route('teacher.profile.edit') }}" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-all duration-200 transform hover:scale-105 shadow-md hover:shadow-lg">
                        Edit Profile
                    </a>                    
                </div>
            </div>
        </div>
    </div>
    @include('partials.footer')
    <script>
        const teacherPhotoInput = document.getElementById('teacher-profile-photo');

        if (teacherPhotoInput) {
            teacherPhotoInput.addEventListener('change', function (event) {
                const file = event.target.files[0];

                if (!file) {
                    return;
                }

                const reader = new FileReader();
                reader.onload = function (loadEvent) {
                    document.getElementById('teacher-profile-photo-preview').innerHTML =
                        `<img src="${loadEvent.target.result}" alt="Profile photo preview" class="h-full w-full object-cover">`;
                };
                reader.readAsDataURL(file);
                event.target.closest('form').submit();
            });
        }

        @if ($youtubeId)
        const teacherVideoPlay = document.getElementById('teacher-video-play');

        if (teacherVideoPlay) {
            teacherVideoPlay.addEventListener('click', function () {
                const card = teacherVideoPlay.closest('.aspect-video');
                card.innerHTML = `
                    <iframe
                        src="https://www.youtube-nocookie.com/embed/{{ $youtubeId }}?autoplay=1&rel=0"
                        class="h-full w-full"
                        title="Teacher video clip"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen
                    ></iframe>
                `;
            });
        }
        @endif
    </script>
</body>
</html>