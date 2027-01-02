<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomeSayar | Teacher Requests</title>
    <link rel="icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    @include('partials.navigation')
    <main class="min-h-screen bg-gradient-to-br from-green-50 via-emerald-50 to-teal-50 p-6">
        <div class="mx-auto max-w-7xl">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Teacher Requests</h1>
                    <p class="mt-1 text-sm text-gray-600">Parent-submitted requests for tutoring.</p>
                </div>
                <span class="rounded-full bg-green-100 px-4 py-2 text-sm font-semibold text-green-800">
                    {{ $teacherRequests->total() }} requests
                </span>
            </div>

            <form method="GET" action="{{ route('admin.teacher_request_list') }}" class="mb-6 rounded-2xl border border-gray-100 bg-white p-5 shadow-md">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-12 md:items-end">
                    <div class="md:col-span-5">
                        <label for="request-search" class="mb-1 block text-sm font-medium text-gray-700">Search parent</label>
                        <input
                            id="request-search"
                            name="search"
                            type="search"
                            value="{{ request('search') }}"
                            maxlength="100"
                            placeholder="Name, email, or phone number"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-200"
                        >
                    </div>
                    <div class="md:col-span-3">
                        <label for="request-subject" class="mb-1 block text-sm font-medium text-gray-700">Subject</label>
                        <select id="request-subject" name="subject" class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-200">
                            <option value="">All subjects</option>
                            @foreach ($subjects as $subject)
                                <option value="{{ $subject->slug }}" @selected(request('subject') === $subject->slug)>{{ $subject->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label for="request-township" class="mb-1 block text-sm font-medium text-gray-700">Township</label>
                        <select id="request-township" name="township" class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-200">
                            <option value="">All townships</option>
                            @foreach ($townships as $township)
                                <option value="{{ $township->id }}" @selected((string) request('township') === (string) $township->id)>{{ $township->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label for="request-mode" class="mb-1 block text-sm font-medium text-gray-700">Teaching mode</label>
                        <select id="request-mode" name="mode" class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-200">
                            <option value="">All modes</option>
                            <option value="onsite" @selected(request('mode') === 'onsite')>On-site</option>
                            <option value="online" @selected(request('mode') === 'online')>Online</option>
                        </select>
                    </div>
                    <div class="flex gap-3 md:col-span-12">
                        <button type="submit" class="rounded-lg bg-green-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-green-700">
                            Search requests
                        </button>
                        @if (request()->hasAny(['search', 'subject', 'township', 'mode']))
                            <a href="{{ route('admin.teacher_request_list') }}" class="rounded-lg bg-gray-100 px-5 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-200">
                                Clear filters
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            @if (session('success'))
                <div class="mb-4 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="status">
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->has('request'))
                <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                    {{ $errors->first('request') }}
                </div>
            @endif
            @if ($errors->has('agreed_monthly_fee') || $errors->has('fee_negotiation_notes'))
                <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                    {{ $errors->first('agreed_monthly_fee') ?: $errors->first('fee_negotiation_notes') }}
                </div>
            @endif

            <div class="overflow-x-auto rounded-2xl border border-gray-100 bg-white shadow-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Parent</th>
                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Tutoring request</th>
                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Teacher selection</th>
                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Schedule</th>
                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Submitted</th>
                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Attachment</th>
                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($teacherRequests as $teacherRequest)
                            <tr class="align-top hover:bg-green-50">
                                <td class="min-w-48 px-5 py-4">
                                    <div class="font-semibold text-gray-900">{{ $teacherRequest->name }}</div>
                                    <div class="mt-1 text-sm text-gray-600">{{ $teacherRequest->phone }}</div>
                                    <div class="text-sm text-gray-500">{{ $teacherRequest->email }}</div>
                                </td>
                                <td class="min-w-56 px-5 py-4 text-sm text-gray-700">
                                    <div class="font-semibold text-gray-900">{{ $teacherRequest->subject_name ?? $teacherRequest->subject }}</div>
                                    <div>{{ $teacherRequest->class_name ?? $teacherRequest->class }}</div>
                                    <div class="mt-1 text-gray-500">
                                        {{ collect([$teacherRequest->township_name, $teacherRequest->city_name])->filter()->join(', ') ?: 'Location not available' }}
                                    </div>
                                    <details class="mt-2">
                                        <summary class="cursor-pointer text-xs font-semibold text-green-700">More details</summary>
                                        <dl class="mt-2 space-y-1 text-xs text-gray-600">
                                            <div><dt class="inline font-semibold">Student(s):</dt> <dd class="inline">{{ $teacherRequest->student_count }}</dd></div>
                                            <div><dt class="inline font-semibold">Student gender:</dt> <dd class="inline">{{ ucfirst($teacherRequest->gender) }}</dd></div>
                                            <div><dt class="inline font-semibold">Preferred teacher:</dt> <dd class="inline">{{ $teacherRequest->preferred_teacher ?: 'Not specified' }}</dd></div>
                                            <div><dt class="inline font-semibold">Address:</dt> <dd class="inline">{{ $teacherRequest->address }}</dd></div>
                                            @if ($teacherRequest->latitude !== null && $teacherRequest->longitude !== null)
                                                <div>
                                                    <dt class="inline font-semibold">Applicant GPS location:</dt>
                                                    <dd class="inline"><a href="https://www.google.com/maps/search/?api=1&amp;query={{ rawurlencode($teacherRequest->latitude.','.$teacherRequest->longitude) }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-green-700 underline hover:text-green-900">View on map</a></dd>
                                                </div>
                                            @endif
                                            @if ($teacherRequest->notes)
                                                <div><dt class="inline font-semibold">Notes:</dt> <dd class="inline">{{ $teacherRequest->notes }}</dd></div>
                                            @endif
                                        </dl>
                                    </details>
                                </td>
                                <td class="min-w-40 px-5 py-4 text-sm text-gray-700">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $teacherRequest->teacher_response_status === 'accepted' ? 'bg-green-100 text-green-800' : ($teacherRequest->teacher_response_status === 'declined' ? 'bg-red-100 text-red-800' : ($teacherRequest->teacher_response_status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-700')) }}">
                                        {{ match ($teacherRequest->teacher_response_status) {
                                            'pending' => 'Awaiting teacher',
                                            'accepted' => 'Accepted',
                                            'declined' => 'Declined',
                                            default => 'Not selected',
                                        } }}
                                    </span>
                                    @if ($teacherRequest->selected_teacher_name)
                                        <div class="mt-2 text-gray-600">
                                            {{ $teacherRequest->selected_teacher_name }}
                                            @if ($teacherRequest->selected_teacher_code)
                                                <span class="text-xs text-gray-500">· {{ $teacherRequest->selected_teacher_code }}</span>
                                            @endif
                                        </div>
                                    @endif
                                    @if ($teacherRequest->teacher_response_status === 'accepted' && $teacherRequest->training_code)
                                        <div class="mt-1 font-mono text-xs font-semibold text-green-700">
                                            Training code: {{ $teacherRequest->training_code }}
                                        </div>
                                    @endif
                                </td>
                                <td class="min-w-40 px-5 py-4 text-sm text-gray-700">
                                    <span class="inline-flex rounded-md px-2 py-1 text-xs font-semibold {{ $teacherRequest->teaching_mode === 'online' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700' }}">
                                        {{ $teacherRequest->teaching_mode === 'online' ? 'Online' : 'On-site' }}
                                    </span>
                                    <div class="mt-2">{{ $teacherRequest->teaching_days }}</div>
                                    <div class="text-gray-500">{{ $teacherRequest->teaching_time }}</div>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                    {{ $teacherRequest->created_at?->format('Y-m-d H:i') ?? '—' }}
                                    <div class="mt-2">
                                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $teacherRequest->status === 'approved' ? 'bg-green-100 text-green-800' : ($teacherRequest->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                            {{ ucfirst($teacherRequest->status) }}
                                        </span>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm">
                                    @if ($teacherRequest->attachment)
                                        <a href="{{ route('admin.teacher_requests.attachment', $teacherRequest) }}" class="font-semibold text-green-700 underline hover:text-green-900">
                                            Download file
                                        </a>
                                    @else
                                        <span class="text-gray-400">None</span>
                                    @endif
                                </td>
                                <td class="min-w-72 px-5 py-4 text-left text-sm">
                                    <div class="space-y-3">
                                        @if ($teacherRequest->status === 'pending')
                                            <form method="POST" action="{{ route('admin.teacher_requests.approve', $teacherRequest) }}" class="rounded-xl border border-green-100 bg-green-50 p-3">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="w-full rounded-lg bg-green-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-green-700">
                                                    Approve request
                                                </button>
                                            </form>
                                        @endif
                                        <div class="rounded-xl border border-blue-100 bg-blue-50 p-3">
                                            <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-blue-900">Training fee negotiation</p>
                                            <p class="mb-1 text-xs text-gray-700">
                                                {{ $teacherRequest->selected_teacher_name ? 'Selected teacher training fee:' : 'Training fee estimate:' }}
                                                {{ $teacherRequest->teacher_quote_monthly_fee ? number_format((float) $teacherRequest->teacher_quote_monthly_fee, 2).' MMK/month' : 'No matching rate for this request' }}
                                            </p>
                                            <p class="mb-1 text-xs text-gray-700">
                                                Parent:
                                                {{ $teacherRequest->parent_proposed_monthly_fee ? number_format((float) $teacherRequest->parent_proposed_monthly_fee, 2).' MMK/month' : 'No proposal' }}
                                            </p>
                                            <p class="mb-3 text-xs text-gray-700">
                                                Teacher counteroffer:
                                                {{ $teacherRequest->teacher_proposed_monthly_fee ? number_format((float) $teacherRequest->teacher_proposed_monthly_fee, 2).' MMK/month' : 'No counteroffer' }}
                                            </p>
                                            <p class="mb-3 text-xs font-semibold text-gray-800">
                                                Current agreed:
                                                {{ $teacherRequest->agreed_monthly_fee ? number_format((float) $teacherRequest->agreed_monthly_fee, 2).' MMK/month' : 'Negotiable' }}
                                            </p>
                                            @if ($teacherRequest->fee_agreed_by)
                                                <p class="mb-3 text-xs font-semibold {{ $teacherRequest->parent_fee_approved_at ? 'text-green-700' : 'text-amber-700' }}">
                                                    Parent approval:
                                                    {{ $teacherRequest->parent_fee_approved_at ? 'Approved' : 'Awaiting approval' }}
                                                </p>
                                            @endif
                                            <form method="POST" action="{{ route('admin.teacher_requests.fee', $teacherRequest) }}" class="space-y-2">
                                                @csrf
                                                @method('PATCH')
                                                <label for="agreed-fee-{{ $teacherRequest->id }}" class="block text-xs font-medium text-gray-700">Agreed monthly fee (MMK)</label>
                                                <input id="agreed-fee-{{ $teacherRequest->id }}" type="number" name="agreed_monthly_fee" min="0.01" step="0.01" value="{{ old('agreed_monthly_fee', $teacherRequest->agreed_monthly_fee ?? $teacherRequest->teacher_proposed_monthly_fee ?? $teacherRequest->parent_proposed_monthly_fee ?? $teacherRequest->teacher_quote_monthly_fee) }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                                                <label for="fee-note-{{ $teacherRequest->id }}" class="block text-xs font-medium text-gray-700">Admin note (optional)</label>
                                                <textarea id="fee-note-{{ $teacherRequest->id }}" name="fee_negotiation_notes" rows="2" maxlength="2000" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">{{ old('fee_negotiation_notes', $teacherRequest->fee_negotiation_notes) }}</textarea>
                                                <button type="submit" class="w-full rounded-lg bg-blue-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-blue-700">
                                                    Save agreed fee
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-12 text-center">
                                    <p class="font-semibold text-gray-700">No teacher requests found.</p>
                                    <p class="mt-1 text-sm text-gray-500">Submitted requests will appear here.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($teacherRequests->hasPages())
                <div class="mt-6">
                    {{ $teacherRequests->links() }}
                </div>
            @endif
        </div>
    </main>
    @include('partials.footer')
</body>
</html>
