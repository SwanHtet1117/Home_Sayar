<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomeSayar|Parent Requests for Teacher</title>
    <link rel="icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    @include('partials.navigation')
    <div class="min-h-screen bg-gradient-to-br from-green-50 via-emerald-50 to-teal-50 px-4 py-8 md:px-8">
        <div class="mx-auto max-w-6xl">
            <div class="mb-8 rounded-2xl border border-gray-100 bg-white p-8 shadow-lg">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h2 class="flex items-center text-2xl font-bold text-gray-800">
                            <svg class="mr-2 h-7 w-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            Parent Requests for This Teacher
                        </h2>
                        <p class="mt-2 text-sm text-slate-600">Parent requests that selected you are listed below.</p>
                    </div>
                    <a href="{{ route('teacher.dashboard') }}" class="inline-flex items-center justify-center rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-green-700">
                        Teacher Dashboard
                    </a>
                </div>
            </div>

            @if (session('success'))
                <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->has('request'))
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    {{ $errors->first('request') }}
                </div>
            @endif
            @error('teacher_proposed_monthly_fee')
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    {{ $message }}
                </div>
            @enderror

            <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-lg">
                <div class="bg-gradient-to-r from-green-500 to-emerald-600 px-6 py-4">
                    <h3 class="text-xl font-bold text-white">Requests selected for you</h3>
                </div>
                <div class="p-6">
                    @forelse ($teacherRequests as $teacherRequest)
                        <article class="mb-5 rounded-xl border border-gray-200 p-5 last:mb-0">
                            <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                                <div class="space-y-2 text-sm text-gray-700">
                                    <h4 class="text-lg font-semibold text-gray-900">{{ $teacherRequest->name }}</h4>
                                    <p>
                                        <span class="font-semibold">Subject and class:</span>
                                        {{ $subjectNames->get($teacherRequest->subject, $teacherRequest->subject) }} ·
                                        {{ $classNames->get($teacherRequest->class, $teacherRequest->class) }}
                                    </p>
                                    <p>
                                        <span class="font-semibold">Teaching Location:</span>
                                        {{ collect([$teacherRequest->township?->name, $teacherRequest->city?->name])->filter()->join(', ') ?: 'Not listed' }}
                                    </p>
                                    <p>
                                        <span class="font-semibold">Mode and schedule:</span>
                                        {{ $teacherRequest->teaching_mode === 'online' ? 'Online' : 'On-site' }} ·
                                        {{ $teacherRequest->teaching_days }} · {{ $teacherRequest->teaching_time }}
                                    </p>
                                    <p>
                                        <span class="font-semibold">Students:</span>
                                        {{ $teacherRequest->student_count }}
                                    </p>
                                    <div class="rounded-lg border border-emerald-100 bg-emerald-50 px-3 py-2">
                                        <p>
                                            <span class="font-semibold">Parent's fee proposal:</span>
                                            {{ $teacherRequest->parent_proposed_monthly_fee ? number_format((float) $teacherRequest->parent_proposed_monthly_fee, 2).' MMK/month' : 'Not specified' }}
                                        </p>
                                        <p class="mt-1">
                                            <span class="font-semibold">Current request fee:</span>
                                            {{ $teacherRequest->agreed_monthly_fee ? number_format((float) $teacherRequest->agreed_monthly_fee, 2).' MMK/month' : 'Not set' }}
                                        </p>
                                        @if ($teacherRequest->fee_agreed_by)
                                            <p class="mt-1 text-xs font-semibold {{ $teacherRequest->parent_fee_approved_at ? 'text-green-800' : 'text-amber-800' }}">
                                                Parent approval: {{ $teacherRequest->parent_fee_approved_at ? 'Approved' : 'Awaiting approval' }}
                                            </p>
                                        @endif
                                        <p class="mt-2 text-xs text-gray-600">
                                            The proposal is the amount the parent entered. The current request fee may differ if it came from a rate estimate or was set by an admin.
                                        </p>
                                    </div>
                                    <p>
                                        <span class="font-semibold">Contact:</span>
                                        {{ $teacherRequest->phone }} · {{ $teacherRequest->email }}
                                    </p>
                                    <p>
                                        <span class="font-semibold">Teaching address:</span>
                                        {{ $teacherRequest->address }}
                                    </p>
                                    @if ($teacherRequest->latitude !== null && $teacherRequest->longitude !== null)
                                        <p>
                                            <span class="font-semibold">Applicant GPS location:</span>
                                            <a href="https://www.google.com/maps/search/?api=1&amp;query={{ rawurlencode($teacherRequest->latitude.','.$teacherRequest->longitude) }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-green-700 underline hover:text-green-900">View on map</a>
                                        </p>
                                    @endif
                                    @if ($teacherRequest->notes)
                                        <p><span class="font-semibold">Notes:</span> {{ $teacherRequest->notes }}</p>
                                    @endif
                                </div>
                                <div class="flex shrink-0 flex-col items-start gap-3 md:items-end">
                                    <span class="rounded-full px-3 py-1 text-sm font-semibold {{ $teacherRequest->teacher_response_status === 'completed' ? 'bg-blue-100 text-blue-700' : ($teacherRequest->teacher_response_status === 'accepted' ? 'bg-green-100 text-green-700' : ($teacherRequest->teacher_response_status === 'declined' ? 'bg-gray-100 text-gray-700' : 'bg-yellow-100 text-yellow-700')) }}">
                                        {{ ucfirst($teacherRequest->teacher_response_status) }}
                                    </span>
                                    @if (in_array($teacherRequest->teacher_response_status, ['accepted', 'completed'], true))
                                        <p class="text-sm text-green-800">
                                            <span class="font-semibold">Training code:</span>
                                            <span class="font-mono font-bold">{{ $teacherRequest->training_code }}</span>
                                        </p>
                                    @endif
                                    @if ($teacherRequest->teacher_response_status === 'completed')
                                        <p class="text-sm font-semibold text-blue-800">Request process completed.</p>
                                    @endif
                                    @if ($teacherRequest->teacher_response_status === 'declined' && $teacherRequest->teacher_decline_comment)
                                        <p class="max-w-xs whitespace-pre-line text-right text-sm text-gray-700">
                                            <span class="font-semibold">Decline comment:</span>
                                            {{ $teacherRequest->teacher_decline_comment }}
                                        </p>
                                    @endif
                                    @if ($teacherRequest->resubmitted_at)
                                        <p class="rounded-full bg-purple-100 px-3 py-1 text-sm font-semibold text-purple-800">
                                            Resubmitted {{ $teacherRequest->resubmitted_at->diffForHumans() }}
                                        </p>
                                        <p class="max-w-sm rounded-lg border border-purple-200 bg-purple-50 px-3 py-2 text-sm text-purple-900">
                                            The parent has edited and resubmitted this request for your review.
                                        </p>
                                    @endif
                                    @if ($teacherRequest->teacher_response_status === 'pending')
                                        <div class="flex flex-wrap items-start justify-end gap-2">
                                            <form method="POST" action="{{ route('teacher.parent.requests.accept', $teacherRequest) }}">
                                                @csrf
                                                @method('PATCH')
                                                <label for="teacher-proposed-fee-{{ $teacherRequest->id }}" class="mb-1 block text-left text-xs font-semibold text-gray-700">Monthly fee counteroffer (optional)</label>
                                                <input id="teacher-proposed-fee-{{ $teacherRequest->id }}" type="number" name="teacher_proposed_monthly_fee" min="0.01" step="0.01" value="{{ old('teacher_proposed_monthly_fee', $teacherRequest->teacher_proposed_monthly_fee) }}" class="mb-2 w-56 rounded-lg border border-gray-300 px-3 py-2 text-sm" placeholder="Leave blank to accept request fee">
                                                <button type="submit" class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-green-700">
                                                    Accept
                                                </button>
                                            </form>
                                            <button type="button" id="decline-button-{{ $teacherRequest->id }}" onclick="showDeclineComment({{ $teacherRequest->id }})" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                                                Decline
                                            </button>
                                            <div id="decline-comment-panel-{{ $teacherRequest->id }}" class="hidden basis-full">
                                                <form method="POST" action="{{ route('teacher.parent.requests.decline', $teacherRequest) }}" class="flex flex-col items-end gap-2">
                                                    @csrf
                                                    @method('PATCH')
                                                    <label for="decline-comment-{{ $teacherRequest->id }}" class="text-sm font-medium text-gray-700">Decline comment</label>
                                                    <textarea id="decline-comment-{{ $teacherRequest->id }}" name="teacher_decline_comment" rows="3" maxlength="2000" required minlength="3" placeholder="Explain why you cannot accept this request." class="w-64 rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-700 focus:border-red-400 focus:outline-none focus:ring-2 focus:ring-red-200"></textarea>
                                                    <div class="flex gap-2">
                                                        <button type="button" onclick="hideDeclineComment({{ $teacherRequest->id }})" class="rounded-lg border border-gray-300 px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                                                            Cancel
                                                        </button>
                                                        <button type="submit" class="rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white hover:bg-red-700">
                                                            Confirm decline
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @empty
                        <p class="py-8 text-center text-sm text-gray-600">No parent requests have selected you yet.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
    @include('partials.footer')
    <script>
        function showDeclineComment(requestId) {
            const panel = document.getElementById(`decline-comment-panel-${requestId}`);
            const button = document.getElementById(`decline-button-${requestId}`);
            if (!panel) return;
            panel.classList.remove('hidden');
            if (button) button.classList.add('hidden');
            document.getElementById(`decline-comment-${requestId}`)?.focus();
        }

        function hideDeclineComment(requestId) {
            const panel = document.getElementById(`decline-comment-panel-${requestId}`);
            const button = document.getElementById(`decline-button-${requestId}`);
            if (panel) panel.classList.add('hidden');
            if (button) button.classList.remove('hidden');
        }
    </script>
</body>
</html>
