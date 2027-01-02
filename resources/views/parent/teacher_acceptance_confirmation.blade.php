<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomeSayar | Teacher Request Status</title>
    <link rel="icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="min-h-screen bg-gradient-to-br from-green-50 via-emerald-50 to-teal-50">
    @include('partials.navigation')
    <main class="mx-auto max-w-6xl px-6 py-10">
        <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Teacher request status</h1>
                <p class="mt-1 text-sm text-gray-600">Review the teachers you selected and their responses.</p>
            </div>
            <a href="{{ route('parent.dashboard') }}" class="inline-flex items-center justify-center rounded-lg border border-green-300 bg-green-50 px-4 py-2 text-sm font-semibold text-green-700 transition hover:bg-green-100">
                Parent Dashboard
            </a>
        </div>

        @forelse ($teacherRequests as $teacherRequest)
            <article class="mb-5 rounded-2xl border border-gray-100 bg-white p-6 shadow-lg">
                <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">
                            {{ $teacherRequest->selectedTeacher?->name ?? 'Teacher profile unavailable' }}
                            @if ($teacherRequest->selectedTeacher?->teacher_code)
                                <span class="text-sm font-medium text-gray-500">· {{ $teacherRequest->selectedTeacher->teacher_code }}</span>
                            @endif
                        </h2>
                        <p class="mt-1 text-sm text-gray-600">
                            {{ $teacherRequest->subject_name ?? $teacherRequest->subject }} ·
                            {{ $teacherRequest->class_name ?? $teacherRequest->class }} ·
                            {{ $teacherRequest->teaching_mode === 'online' ? 'Online' : 'On-site' }}
                        </p>
                        <p class="mt-1 text-sm text-gray-600">
                            {{ $teacherRequest->teaching_days }} · {{ $teacherRequest->teaching_time }}
                        </p>
                        <dl class="mt-3 space-y-1 text-sm text-gray-700">
                            <div>
                                <dt class="inline font-semibold">Training fee:</dt>
                                <dd class="inline">
                                    {{ $teacherRequest->agreed_monthly_fee ? number_format((float) $teacherRequest->agreed_monthly_fee, 2).' MMK/month' : 'Negotiable' }}
                                </dd>
                            </div>
                            @if ($teacherRequest->fee_agreed_by)
                                <div>
                                    <dt class="inline font-semibold">Your approval:</dt>
                                    <dd class="inline">{{ $teacherRequest->parent_fee_approved_at ? 'Approved' : 'Required' }}</dd>
                                </div>
                            @endif
                            @if ($teacherRequest->teacher_proposed_monthly_fee)
                                <div><dt class="inline font-semibold">Teacher counteroffer:</dt> <dd class="inline">{{ number_format((float) $teacherRequest->teacher_proposed_monthly_fee, 2) }} MMK/month</dd></div>
                            @endif
                            @if ($teacherRequest->fee_negotiation_notes)
                                <div><dt class="inline font-semibold">Admin note:</dt> <dd class="inline">{{ $teacherRequest->fee_negotiation_notes }}</dd></div>
                            @endif
                        </dl>
                    </div>
                    <span class="inline-flex w-fit rounded-full px-3 py-1 text-sm font-semibold {{ $teacherRequest->teacher_response_status === 'completed' ? 'bg-blue-100 text-blue-800' : ($teacherRequest->teacher_response_status === 'accepted' ? 'bg-green-100 text-green-800' : ($teacherRequest->teacher_response_status === 'declined' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800')) }}">
                        {{ match ($teacherRequest->teacher_response_status) {
                            'accepted' => 'Accepted',
                            'completed' => 'Completed',
                            'declined' => 'Declined',
                            default => 'Awaiting teacher',
                        } }}
                    </span>
                </div>

                @if ($teacherRequest->fee_agreed_by && ! $teacherRequest->parent_fee_approved_at && $teacherRequest->status !== 'rejected')
                    <form method="POST" action="{{ route('parent.teacher_requests.fee.approve', $teacherRequest) }}" class="mt-4" onsubmit="return confirm('Do you approve the monthly training fee of {{ number_format((float) $teacherRequest->agreed_monthly_fee, 2) }} MMK?');">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="agreed_monthly_fee" value="{{ $teacherRequest->agreed_monthly_fee }}">
                        <button type="submit" class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-green-700">
                            Approve monthly fee
                        </button>
                    </form>
                @endif

                @if ($teacherRequest->teacher_response_status === 'completed')
                    <div class="mt-5 rounded-xl bg-blue-50 p-4 text-sm text-blue-900">
                        <p class="font-semibold">Your request process is completed.</p>
                        <p class="mt-2 font-mono font-bold">{{ $teacherRequest->training_code }}</p>
                    </div>
                @elseif ($teacherRequest->teacher_response_status === 'accepted')
                    <div class="mt-5 rounded-xl bg-green-50 p-4">
                        <p class="font-semibold text-green-900">The teacher accepted your request. Your request process is completed.</p>
                        <dl class="mt-3 grid gap-2 text-sm text-gray-700 sm:grid-cols-2">
                            <div>
                                <dt class="inline font-semibold">Training code:</dt>
                                <dd class="inline font-mono font-bold text-green-800">{{ $teacherRequest->training_code }}</dd>
                            </div>
                            <div>
                                <dt class="inline font-semibold">Phone:</dt>
                                <dd class="inline">{{ $teacherRequest->selectedTeacher?->phone ?: 'Not provided' }}</dd>
                            </div>
                            <div>
                                <dt class="inline font-semibold">Email:</dt>
                                <dd class="inline">{{ $teacherRequest->selectedTeacher?->email ?: 'Not provided' }}</dd>
                            </div>
                            <div>
                                <dt class="inline font-semibold">Accepted:</dt>
                                <dd class="inline">{{ $teacherRequest->teacher_responded_at?->format('Y-m-d H:i') ?? '—' }}</dd>
                            </div>
                        </dl>
                    </div>
                @elseif ($teacherRequest->teacher_response_status === 'declined')
                    <div class="mt-5 rounded-xl bg-orange-50 p-4 text-sm text-orange-900">
                        <p>This teacher declined the request. You can choose another teacher from the matches.</p>
                        @if ($teacherRequest->teacher_decline_comment)
                            <p class="mt-2 whitespace-pre-line"><span class="font-semibold">Teacher comment:</span> {{ $teacherRequest->teacher_decline_comment }}</p>
                        @endif
                    </div>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <a href="{{ route('parent.teacher_requests.edit', $teacherRequest) }}" class="inline-flex rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-green-700">
                            Edit and resubmit request
                        </a>
                        <form method="POST" action="{{ route('parent.teacher_requests.destroy', $teacherRequest) }}" onsubmit="return confirm('Delete this training request?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700">
                                Delete request
                            </button>
                        </form>
                        <a href="{{ route('parent.teacher_requests.matches', $teacherRequest->id) }}" class="inline-flex rounded-lg border border-green-300 px-4 py-2 text-sm font-semibold text-green-700 transition hover:bg-green-50">
                            View matches
                        </a>
                    </div>
                @else
                    <div class="mt-5 rounded-xl bg-yellow-50 p-4 text-sm text-yellow-900">
                        <p>The teacher has been notified. This page will show their response when they accept or decline.</p>
                        <a href="{{ route('parent.teacher_requests.edit', $teacherRequest) }}" class="mt-3 inline-flex rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-green-700">
                            Edit and resubmit request
                        </a>
                        <form method="POST" action="{{ route('parent.teacher_requests.destroy', $teacherRequest) }}" class="mt-3" onsubmit="return confirm('Delete this training request?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700">
                                Delete request
                            </button>
                        </form>
                    </div>
                @endif
            </article>
        @empty
            <section class="rounded-2xl border border-gray-100 bg-white px-6 py-12 text-center shadow-lg">
                <h2 class="text-lg font-semibold text-gray-900">No teacher has been selected yet.</h2>
                <p class="mt-2 text-sm text-gray-600">Open one of your requests and choose a teacher from its matches.</p>
                <a href="{{ route('parent.dashboard') }}" class="mt-5 inline-flex rounded-lg bg-green-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-green-700">
                    View my requests
                </a>
            </section>
        @endforelse
    </main>
    @include('partials.footer')
</body>
</html>
