<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomeSayar | Teacher Application</title>
    <link rel="icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    @include('partials.navigation')

    <main class="min-h-screen bg-gradient-to-br from-green-50 via-emerald-50 to-teal-50 px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-5xl">
            @if (session('success'))
                <div class="mb-4 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="status">
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->has('user'))
                <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                    {{ $errors->first('user') }}
                </div>
            @endif

            <a href="{{ route('admin.teacher_list') }}" class="mb-5 inline-flex items-center text-sm font-semibold text-green-700 transition hover:text-green-900">
                <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Back to teacher list
            </a>

            <section class="mb-6 overflow-hidden rounded-2xl border border-green-100 bg-white shadow-lg">
                <div class="flex flex-wrap items-center justify-between gap-4 bg-gradient-to-r from-green-600 to-emerald-600 px-6 py-6 text-white">
                    <div class="flex min-w-0 items-center gap-4">
                        <div class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-full border-2 border-white/70 bg-white/20 shadow-sm">
                            @if ($profile->profile_photo)
                                <img src="{{ asset('storage/' . ltrim($profile->profile_photo, '/')) }}" alt="{{ $profile->name }} profile photo" class="h-full w-full object-cover">
                            @else
                                <svg class="h-10 w-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-green-100">Teacher application</p>
                            <h1 class="mt-1 text-2xl font-bold">{{ $profile->name }}</h1>
                            <p class="mt-1 text-sm font-medium text-green-100">Teacher code: {{ $profile->teacher_code }}</p>
                            <p class="mt-1 text-sm text-green-100">{{ $profile->email ?: 'No email provided' }}</p>
                            @php
                                $ratingAverage = (float) ($profile->ratings_avg_rating ?? 0);
                                $ratingCount = (int) ($profile->ratings_count ?? 0);
                                $roundedRating = $ratingCount ? (int) round($ratingAverage) : 0;
                            @endphp
                            <div class="mt-2 flex items-center gap-2" aria-label="{{ $ratingCount ? 'Rating: '.number_format($ratingAverage, 1).' out of 5 from '.$ratingCount.' parent ratings' : 'No parent ratings yet' }}">
                                @if ($ratingCount)
                                    <span class="text-sm font-semibold text-white">{{ number_format($ratingAverage, 1) }}/5</span>
                                    <div class="flex items-center space-x-0.5" aria-hidden="true">
                                        @for ($star = 1; $star <= 5; $star++)
                                            <svg class="h-4 w-4 {{ $star <= $roundedRating ? 'text-yellow-300' : 'text-green-200' }}" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                            </svg>
                                        @endfor
                                    </div>
                                    <span class="text-xs text-green-100">({{ $ratingCount }} {{ $ratingCount === 1 ? 'rating' : 'ratings' }})</span>
                                @else
                                    <span class="text-sm text-green-100">No parent ratings yet</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        @if (($profile->status ?? 'pending') !== 'pending')
                            <span class="inline-flex items-center justify-center self-center rounded-full bg-white px-3 py-1 text-center text-xs font-semibold text-green-800">
                                {{ ucfirst($profile->status) }}
                            </span>
                        @endif
                        @if ($profile->status === 'pending' && $profile->hasActiveAnnualMembership() && $profile->user && ! $profile->user->is(auth()->user()))
                            <form method="POST" action="{{ route('admin.teachers.approve', $profile) }}" onsubmit="return confirm('Approve this teacher application?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="inline-flex items-center rounded-lg border border-green-600 bg-white px-4 py-2 text-sm font-semibold text-green-700 shadow-sm transition duration-150 ease-in-out hover:-translate-y-0.5 hover:bg-green-600 hover:text-white hover:shadow-md focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-green-600">
                                    Approve application
                                </button>
                            </form>
                        @elseif ($profile->status === 'pending')
                            <span class="rounded-lg bg-yellow-100 px-3 py-2 text-xs font-semibold text-yellow-800">
                                Annual membership payment must be verified before approval.
                            </span>
                        @endif
                        @if ($profile->status !== 'rejected' && $profile->status !== 'approved' && $profile->user && ! $profile->user->is(auth()->user()))
                            <form method="POST" action="{{ route('admin.teachers.reject', $profile) }}" onsubmit="return confirm('Reject this teacher application?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="inline-flex items-center rounded-lg border border-red-600 bg-white px-4 py-2 text-sm font-semibold text-red-700 shadow-sm transition duration-150 ease-in-out hover:-translate-y-0.5 hover:bg-red-600 hover:text-white hover:shadow-md focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-green-600">
                                    Reject application
                                </button>
                            </form>
                        @endif
                        @if ($profile->user?->isBanned())
                            <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">Account banned</span>
                        @endif
                    </div>
                </div>
            </section>

            <div class="space-y-6">
                <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-md">
                    <h2 class="mb-5 text-lg font-semibold text-gray-900">Personal and contact information</h2>
                    <dl class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        <div>
                            <dt class="text-sm text-gray-500">Name</dt>
                            <dd class="mt-1 font-medium text-gray-900">{{ $profile->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Gender</dt>
                            <dd class="mt-1 font-medium text-gray-900">{{ $profile->gender ? ucfirst($profile->gender) : '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Date of birth</dt>
                            <dd class="mt-1 font-medium text-gray-900">{{ $profile->dob?->format('Y-m-d') ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Nationality</dt>
                            <dd class="mt-1 font-medium text-gray-900">{{ $profile->nationality ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">NRC / Passport</dt>
                            <dd class="mt-1 font-medium text-gray-900">{{ $profile->nrc ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Phone</dt>
                            <dd class="mt-1 font-medium text-gray-900">{{ $profile->phone ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Email</dt>
                            <dd class="mt-1 break-words font-medium text-gray-900">{{ $profile->email ?: '—' }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-sm text-gray-500">Social media</dt>
                            <dd class="mt-1 break-words font-medium">
                                @if ($profile->social_media_link)
                                    <a href="{{ $profile->social_media_link }}" target="_blank" rel="noopener noreferrer" class="text-green-700 underline hover:text-green-900">
                                        {{ $profile->social_media_link }}
                                    </a>
                                @else
                                    <span class="text-gray-900">—</span>
                                @endif
                            </dd>
                        </div>
                        <div class="sm:col-span-2 lg:col-span-3">
                            <dt class="text-sm text-gray-500">Current address</dt>
                            <dd class="mt-1 font-medium text-gray-900">
                                {{ collect([$profile->detail_address, $profile->township?->name, $profile->city?->name])->filter()->join(', ') ?: '—' }}
                            </dd>
                        </div>
                    </dl>
                </section>

                <section class="rounded-2xl border border-amber-100 bg-amber-50/50 p-6 shadow-md">
                    <h2 class="mb-4 text-lg font-semibold text-gray-900">Annual membership payment</h2>
                    <p class="mb-4 text-sm text-gray-600">
                        Membership status:
                        @if ($profile->hasActiveAnnualMembership())
                            <span class="font-semibold text-green-700">Valid through {{ $profile->annual_membership_expires_at->format('Y-m-d') }}</span>
                        @elseif ($profile->isAnnualMembershipExpired())
                            <span class="font-semibold text-red-700">Expired on {{ $profile->annual_membership_expires_at->format('Y-m-d') }}</span>
                        @else
                            <span class="font-semibold text-red-700">Unpaid</span>
                        @endif
                    </p>
                    @forelse ($profile->membershipPayments->sortByDesc('created_at') as $payment)
                        <div class="mb-3 rounded-xl border border-amber-100 bg-white p-4">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <dl class="grid gap-x-6 gap-y-2 text-sm sm:grid-cols-2">
                                    <div><dt class="text-gray-500">Applicant</dt><dd class="font-medium text-gray-900">{{ $payment->user->name }}</dd></div>
                                    <div><dt class="text-gray-500">Amount</dt><dd class="font-medium text-gray-900">{{ number_format((float) $payment->amount) }} MMK</dd></div>
                                    <div><dt class="text-gray-500">Payment method</dt><dd class="font-medium text-gray-900">{{ strtoupper(str_replace('_', ' ', $payment->payment_method)) }}</dd></div>
                                    <div><dt class="text-gray-500">Payment date</dt><dd class="font-medium text-gray-900">{{ $payment->payment_date->format('Y-m-d') }}</dd></div>
                                    <div><dt class="text-gray-500">Transaction code</dt><dd class="font-medium text-gray-900">{{ $payment->transaction_code }}</dd></div>
                                    <div><dt class="text-gray-500">Status</dt><dd class="font-semibold {{ $payment->status === 'approved' ? 'text-green-700' : ($payment->status === 'rejected' ? 'text-red-700' : 'text-amber-700') }}">{{ ucfirst($payment->status) }}</dd></div>
                                    @if ($payment->sender_account)
                                        <div><dt class="text-gray-500">Sender account</dt><dd class="font-medium text-gray-900">{{ $payment->sender_account }}</dd></div>
                                    @endif
                                    @if ($payment->notes)
                                        <div class="sm:col-span-2"><dt class="text-gray-500">Notes</dt><dd class="whitespace-pre-line font-medium text-gray-900">{{ $payment->notes }}</dd></div>
                                    @endif
                                </dl>
                                <a href="{{ route('admin.teacher-membership-payments.receipt', $payment) }}" target="_blank" rel="noopener noreferrer" class="text-sm font-semibold text-green-700 underline hover:text-green-900">Open receipt</a>
                            </div>
                            @if ($payment->status === 'pending')
                                <div class="mt-4 flex flex-wrap gap-2 border-t border-gray-100 pt-3">
                                    <form method="POST" action="{{ route('admin.teacher-membership-payments.review', $payment) }}" onsubmit="return confirm('Verify this annual membership payment?');">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="approved">
                                        <button class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">Verify payment</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.teacher-membership-payments.review', $payment) }}" onsubmit="return confirm('Reject this annual membership payment?');">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="rejected">
                                        <button class="rounded-lg border border-red-300 px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-50">Reject payment</button>
                                    </form>
                                </div>
                            @elseif ($payment->reviewer)
                                <p class="mt-3 text-xs text-gray-500">
                                    Reviewed by {{ $payment->reviewer->name }}{{ $payment->reviewed_at ? ' on '.$payment->reviewed_at->format('Y-m-d H:i') : '' }}
                                </p>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">No annual membership payments submitted.</p>
                    @endforelse
                    @if ($errors->has('membership_payment'))
                        <p class="mt-2 text-sm text-red-700">{{ $errors->first('membership_payment') }}</p>
                    @endif
                </section>

                <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-md">
                    <h2 class="mb-5 text-lg font-semibold text-gray-900">Education</h2>
                    <dl class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        <div>
                            <dt class="text-sm text-gray-500">Degree</dt>
                            <dd class="mt-1 font-medium text-gray-900">{{ $profile->degree ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Graduated</dt>
                            <dd class="mt-1 font-medium text-gray-900">{{ $profile->graduated_at?->format('Y-m-d') ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">University / school</dt>
                            <dd class="mt-1 font-medium text-gray-900">{{ $profile->university_school ?: '—' }}</dd>
                        </div>
                    </dl>
                </section>

                <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-md">
                    <h2 class="mb-5 text-lg font-semibold text-gray-900">Teaching application</h2>
                    <dl class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        <div>
                            <dt class="text-sm text-gray-500">Career level</dt>
                            <dd class="mt-1 font-medium text-gray-900">{{ $profile->career_level ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Teaching experience</dt>
                            <dd class="mt-1 font-medium text-gray-900">{{ $profile->experience_year ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Fees</dt>
                            <dd class="mt-1 font-medium text-gray-900">{{ $profile->fees ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Teaching modes</dt>
                            <dd class="mt-1 font-medium text-gray-900">
                                {{ collect($profile->teaching_modes ?? [])->map(fn ($mode) => ucfirst($mode))->join(', ') ?: '—' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Subjects</dt>
                            <dd class="mt-1 font-medium text-gray-900">{{ $subjects->join(', ') ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Other subjects</dt>
                            <dd class="mt-1 whitespace-pre-line font-medium text-gray-900">{{ $profile->other_subjects ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Classes</dt>
                            <dd class="mt-1 font-medium text-gray-900">{{ $classes->join(', ') ?: '—' }}</dd>
                        </div>
                        <div class="sm:col-span-2 lg:col-span-3">
                            <dt class="text-sm text-gray-500">Preferred townships</dt>
                            <dd class="mt-1 font-medium text-gray-900">{{ $preferredTownships->join(', ') ?: '—' }}</dd>
                        </div>
                        <div class="sm:col-span-2 lg:col-span-3">
                            <dt class="text-sm text-gray-500">Experience details</dt>
                            <dd class="mt-1 whitespace-pre-line text-gray-900">{{ $profile->experience ?: '—' }}</dd>
                        </div>
                        <div class="sm:col-span-2 lg:col-span-3">
                            <dt class="text-sm text-gray-500">Teaching video</dt>
                            <dd class="mt-1 break-words">
                                @if ($profile->teaching_video)
                                    <a href="{{ $profile->teaching_video }}" target="_blank" rel="noopener noreferrer" class="text-green-700 underline hover:text-green-900">
                                        {{ $profile->teaching_video }}
                                    </a>
                                @else
                                    <span class="text-gray-900">—</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </section>

                <section class="rounded-2xl border border-emerald-100 bg-emerald-50/50 p-6 shadow-md">
                    <h2 class="mb-4 text-lg font-semibold text-gray-900">Monthly training fee rules</h2>
                    <p class="mb-5 text-sm text-gray-600">Fee rules associated with this teacher, including admin overrides.</p>
                    @forelse ($profile->trainingFeeRates->sortBy(fn ($rate) => implode('|', [
                        $rate->subject?->name ?? '',
                        $rate->schoolClass?->name ?? '',
                        $rate->teaching_mode ?? '',
                        (string) $rate->hours_per_day,
                        (string) $rate->student_count,
                    ])) as $rate)
                        <div class="mb-3 rounded-xl border border-emerald-100 bg-white p-4 transition duration-200 hover:-translate-y-0.5 hover:border-emerald-300 hover:shadow-md hover:bg-green-50 last:mb-0">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $rate->subject?->name ?? 'Course unavailable' }} · {{ $rate->schoolClass?->name ?? 'Class unavailable' }}</p>
                                    <p class="mt-1 text-sm text-gray-600">
                                        {{ $rate->teaching_mode ? ucfirst($rate->teaching_mode) : 'All modes' }} ·
                                        {{ number_format((float) $rate->hours_per_day, 2) }} hr/day ·
                                        {{ $rate->days_per_week ?? '—' }} days/week ·
                                        {{ $rate->student_count }} {{ Str::plural('student', $rate->student_count) }}
                                    </p>
                                    <p class="mt-1 text-xs font-medium text-emerald-800">
                                        {{ match ($rate->rate_type) {
                                            'admin_override' => 'Admin override',
                                            'default' => $rate->teacherLevel ? 'Admin default · '.$rate->teacherLevel->name : 'Admin default',
                                            default => 'Teacher-set rate',
                                        } }}
                                    </p>
                                </div>
                                <span class="font-semibold text-gray-900">{{ number_format((float) $rate->monthly_fee, 2) }} MMK/month</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">No training fee rules are associated with this teacher.</p>
                    @endforelse
                </section>

                <section class="rounded-2xl border border-emerald-100 bg-emerald-50/50 p-6 shadow-md">
                    @php
                        $payoutMethodLabels = [
                            'kpay' => 'KPay',
                            'cb_pay' => 'CB Pay',
                            'aya_pay' => 'AYA Pay',
                            'bank_transfer' => 'Bank transfer',
                            'other' => 'Other',
                        ];
                        $payoutMethod = $profile->payout_payment_method;
                        $payoutMethodLabel = $payoutMethod
                            ? ($payoutMethodLabels[$payoutMethod] ?? ucfirst(str_replace('_', ' ', $payoutMethod)))
                            : '—';
                    @endphp
                    <h2 class="mb-2 text-lg font-semibold text-gray-900">Teacher payout information</h2>
                    <p class="mb-5 text-sm text-gray-600">Private receiving details provided for training-fee payouts.</p>
                    <dl class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        <div>
                            <dt class="text-sm text-gray-500">Preferred payout method</dt>
                            <dd class="mt-1 font-medium text-gray-900">{{ $payoutMethodLabel }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Account holder</dt>
                            <dd class="mt-1 break-words font-medium text-gray-900">{{ $profile->payout_account_name ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Bank / wallet provider</dt>
                            <dd class="mt-1 break-words font-medium text-gray-900">{{ $profile->payout_bank_name ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Account / phone number</dt>
                            <dd class="mt-1 break-all font-medium text-gray-900">{{ $profile->payout_account_number ?: '—' }}</dd>
                        </div>
                        <div class="sm:col-span-2 lg:col-span-3">
                            <dt class="text-sm text-gray-500">Additional payout details</dt>
                            <dd class="mt-1 whitespace-pre-line break-words text-gray-900">{{ $profile->payout_other_details ?: '—' }}</dd>
                        </div>
                    </dl>
                </section>

                <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-md">
                    <div class="mb-5 flex items-center justify-between gap-3">
                        <h2 class="text-lg font-semibold text-gray-900">Uploaded documents</h2>
                        @if ($documents->isNotEmpty())
                            <span class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-800">
                                {{ $documents->count() }} {{ Str::plural('file', $documents->count()) }}
                            </span>
                        @endif
                    </div>
                    @if ($documents->isNotEmpty())
                        <ul class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($documents as $document)
                                <li>
                                    <a href="{{ $document['url'] }}" class="flex h-full items-center gap-3 rounded-xl border border-green-200 bg-green-50/40 p-4 text-green-800 transition hover:border-green-300 hover:bg-green-50 hover:shadow-sm">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-green-100 text-green-700">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 3h7l4 4v14H7zM14 3v5h5M12 11v6m0 0l-3-3m3 3l3-3"></path>
                                            </svg>
                                        </span>
                                        <span class="min-w-0">
                                            <span class="block truncate text-sm font-semibold text-gray-900" title="{{ $document['label'] }}">{{ $document['label'] }}</span>
                                            <span class="mt-1 block text-xs font-medium text-green-700">Download document</span>
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-sm text-gray-500">No documents uploaded.</p>
                    @endif
                </section>
            </div>
        </div>
    </main>
    @include('partials.footer')
</body>
</html>
