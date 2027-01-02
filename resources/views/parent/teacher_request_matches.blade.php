<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomeSayar | Teacher Matches</title>
    <link rel="icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    @include('partials.navigation')
    <main class="min-h-screen bg-gradient-to-br from-green-50 via-emerald-50 to-teal-50 p-4 md:p-8">
        <div class="mx-auto max-w-6xl">
            <header class="mb-6 rounded-2xl border border-gray-100 bg-white p-6 shadow-lg">
                <a href="{{ route('parent.dashboard') }}" class="text-sm font-semibold text-green-700 hover:underline">← Parent dashboard</a>
                <h1 class="mt-3 text-2xl font-bold text-gray-900">Teacher matches</h1>
                <p class="mt-2 text-sm text-black-600">
                    Matches for <span class="rounded-xl bg-green-50 px-3 py-1 text-center font-semibold">{{ $subjectName }} · {{ $className }} ·
                    {{ $teacherRequest->teaching_mode === 'online' ? 'Online' : 'On-site' }} ·
                    {{ $teacherRequest->township->name ?? 'Requested township' }}</span>
                </p>
                <p class="mt-1 text-s text-gray-600">Approved teachers are matched by subject, then ranked by class, teaching mode, and location compatibility.</p>
            </header>

            @if (session('success'))
                <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->has('teacher'))
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    {{ $errors->first('teacher') }}
                </div>
            @endif

            <div class="mb-5 rounded-xl border border-indigo-100 bg-indigo-50 px-4 py-3 text-sm text-indigo-900">
                <span class="font-semibold">Request Training Fee:</span>
                {{ $teacherRequest->agreed_monthly_fee ? number_format((float) $teacherRequest->agreed_monthly_fee, 2).' MMK/month' : 'Negotiable' }}
                @if ($teacherRequest->teacher_proposed_monthly_fee)
                    <p class="mt-1"><span class="font-semibold">Teacher counteroffer:</span> {{ number_format((float) $teacherRequest->teacher_proposed_monthly_fee, 2) }} MMK/month</p>
                @endif
                @if ($teacherRequest->fee_negotiation_notes)
                    <p class="mt-1">{{ $teacherRequest->fee_negotiation_notes }}</p>
                @endif
            </div>

            @if ($teacherRequest->teacher_response_status === 'pending')
                <div class="mb-5 rounded-xl border border-yellow-200 bg-yellow-50 px-4 py-3 text-sm text-yellow-900">
                    <p>Your selected teacher has been notified. Waiting for their response.</p>
                    <a href="{{ route('parent.teacher_requests.edit', $teacherRequest) }}" class="mt-3 inline-flex rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">
                        Edit and resubmit request
                    </a>
                    <form method="POST" action="{{ route('parent.teacher_requests.destroy', $teacherRequest) }}" class="mt-3 inline-block" onsubmit="return confirm('Delete this training request?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">
                            Delete request
                        </button>
                    </form>
                </div>
            @elseif ($teacherRequest->teacher_response_status === 'accepted')
                <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-900">
                    Your selected teacher accepted the request. Your request process is completed.
                </div>
            @elseif ($teacherRequest->teacher_response_status === 'completed')
                <div class="mb-5 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900">
                    Your request process is completed.
                </div>
            @elseif ($teacherRequest->teacher_response_status === 'declined')
                <div class="mb-5 rounded-xl border border-orange-200 bg-orange-50 px-4 py-3 text-sm text-orange-900">
                    <p>Your selected teacher declined. You can choose another teacher from these matches.</p>
                    @if ($teacherRequest->teacher_decline_comment)
                        <p class="mt-2 whitespace-pre-line"><span class="font-semibold">Teacher comment:</span> {{ $teacherRequest->teacher_decline_comment }}</p>
                    @endif
                    <a href="{{ route('parent.teacher_requests.edit', $teacherRequest) }}" class="mt-3 inline-flex rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">
                        Edit and resubmit request
                    </a>
                    <form method="POST" action="{{ route('parent.teacher_requests.destroy', $teacherRequest) }}" class="mt-3 inline-block" onsubmit="return confirm('Delete this training request?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">
                            Delete request
                        </button>
                    </form>
                </div>
            @endif

            @if ($teachers->isNotEmpty())
                <section class="grid grid-cols-1 gap-5 md:grid-cols-2" aria-label="Teacher matches">
                    @foreach ($teachers as $teacher)
                        @php
                            $teacherSubjects = collect($teacher->preferred_subject_ids ?? [])
                                ->map(fn ($id) => $subjectNames->get((int) $id))
                                ->filter();
                            $teacherClasses = collect($teacher->preferred_class_ids ?? [])
                                ->map(fn ($id) => $classNames->get((int) $id))
                                ->filter();
                            $teachingTownships = collect($teacher->preferred_township_ids ?? [])
                                ->map(fn ($id) => $townshipNames->get((int) $id))
                                ->filter();
                        @endphp
                        <article class="rounded-2xl border border-gray-100 bg-white p-6 shadow-md">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex min-w-0 items-center gap-3">
                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-full bg-green-100 text-lg font-bold text-green-700">
                                        @if ($teacher->profile_photo)
                                            <img src="{{ asset('storage/' . ltrim($teacher->profile_photo, '/')) }}" alt="{{ $teacher->name }} profile photo" class="h-full w-full object-cover">
                                        @else
                                            <span aria-hidden="true">{{ mb_substr($teacher->name, 0, 1) }}</span>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <h2 class="truncate font-bold text-gray-900 mb-1">{{ $teacher->name }}</h2>
                                        <p class="text-xs font-medium text-green-700">Teacher code: {{ $teacher->teacher_code }}</p>
                                        @if ($teacher->degree)
                                            <p class="text-sm text-gray-600">{{ $teacher->degree }}</p>
                                        @endif
                                        @if ($teacher->university_school)
                                            <p class="text-sm text-gray-600">{{ $teacher->university_school }}</p>
                                        @endif
                                        @unless ($teacher->degree || $teacher->university_school)
                                            <p class="text-sm text-gray-600">Verified teacher</p>
                                        @endunless
                                    </div>
                                </div>
                                <div class="flex shrink-0 flex-col items-center gap-2">
                                    <div class="rounded-xl bg-green-50 px-3 py-2 text-center">
                                        <div class="text-lg font-bold text-green-700">{{ $teacher->match_score }}%</div>
                                        <div class="text-xs text-green-700">match</div>
                                    </div>
                                    <div class="whitespace-nowrap rounded-xl bg-amber-50 px-3 py-2 text-center text-sm text-amber-800">
                                        @if ($teacher->ratings_count)
                                            <span class="font-semibold">★ {{ number_format((float) $teacher->ratings_avg_rating, 1) }}/5</span>
                                            <span>({{ $teacher->ratings_count }} {{ \Illuminate\Support\Str::plural('rating', $teacher->ratings_count) }})</span>
                                        @else
                                            <span>Not rated yet</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 flex flex-wrap gap-2 rounded-xl bg-green-50 py-1 text-center">
                                @foreach ($teacher->match_reasons as $reason)
                                    <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs text-emerald-900 font-semibold">{{ $reason }}</span>
                                @endforeach
                            </div>

                            <dl class="mt-5 space-y-2 text-sm text-gray-700">
                                <div>
                                    <dt class="inline font-semibold">Subjects:</dt>
                                    <dd class="inline">{{ $teacherSubjects->join(', ') ?: 'Not listed' }}</dd>
                                </div>
                                <div>
                                    <dt class="inline font-semibold">Classes:</dt>
                                    <dd class="inline">{{ $teacherClasses->join(', ') ?: 'Not listed' }}</dd>
                                </div>
                                <div>
                                    <dt class="inline font-semibold">Location:</dt>
                                    <dd class="inline">{{ $teachingTownships->join(', ') ?: collect([$teacher->township?->name, $teacher->city?->name])->filter()->join(', ') ?: 'Not listed' }}</dd>
                                </div>
                                <div>
                                    <dt class="inline font-semibold">Teaching modes:</dt>
                                    <dd class="inline">{{ collect($teacher->teaching_modes ?? [])->map(fn ($mode) => $mode === 'onsite' ? 'On-site' : 'Online')->join(', ') ?: 'Not listed' }}</dd>
                                </div>
                                @if ($teacher->fees)
                                    <div>
                                        <dt class="inline font-semibold">Fees:</dt>
                                        <dd class="inline">{{ $teacher->fees }}</dd>
                                    </div>
                                @endif
                            </dl>

                            <details class="mt-5 border-t border-gray-100 pt-4">
                                <summary class="cursor-pointer text-sm font-semibold text-green-700 hover:text-green-900">
                                    More teacher details
                                </summary>
                                <dl class="mt-3 space-y-2 text-sm text-gray-700">
                                    @if ($teacher->career_level)
                                        <div>
                                            <dt class="inline font-semibold">Career:</dt>
                                            <dd class="inline">{{ $teacher->career_level }}</dd>
                                        </div>
                                    @endif
                                    @if ($teacher->experience_year)
                                        <div>
                                            <dt class="inline font-semibold">Years of teaching experience:</dt>
                                            <dd class="inline">{{ $teacher->experience_year }}</dd>
                                        </div>
                                    @endif
                                    @if ($teacher->other_subjects)
                                        <div>
                                            <dt class="inline font-semibold">Other subjects:</dt>
                                            <dd class="inline">{{ $teacher->other_subjects }}</dd>
                                        </div>
                                    @endif
                                    @if ($teacher->experience)
                                        <div>
                                            <dt class="font-semibold">Experience details:</dt>
                                            <dd class="mt-1 whitespace-pre-line">{{ $teacher->experience }}</dd>
                                        </div>
                                    @endif
                                    @if ($teacher->teaching_video)
                                        <div>
                                            <dt class="inline font-semibold">Teaching video:</dt>
                                            <dd class="inline">
                                                <a href="{{ $teacher->teaching_video }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-green-700 underline hover:text-green-900">
                                                    Watch video
                                                </a>
                                            </dd>
                                        </div>
                                    @endif
                                    @unless ($teacher->career_level || $teacher->experience_year || $teacher->other_subjects || $teacher->experience || $teacher->teaching_video)
                                        <p class="text-gray-500">No additional profile details available.</p>
                                    @endunless
                                </dl>
                            </details>

                            @if ($teacherRequest->teacher_response_status === 'pending' && (int) $teacherRequest->selected_teacher_profile_id === (int) $teacher->id)
                                <div class="mt-5 rounded-lg bg-yellow-50 px-4 py-3 text-sm font-semibold text-yellow-800">
                                    Selected — waiting for this teacher to respond.
                                </div>
                            @elseif ($teacherRequest->teacher_response_status === 'accepted' && (int) $teacherRequest->selected_teacher_profile_id === (int) $teacher->id)
                                <div class="mt-5 rounded-lg bg-green-50 px-4 py-3 text-sm font-semibold text-green-800">
                                    This teacher accepted your request.
                                </div>
                            @elseif (! in_array($teacherRequest->teacher_response_status, ['pending', 'accepted'], true))
                                <form method="POST" action="{{ route('parent.teacher_requests.choose', [$teacherRequest, $teacher]) }}" class="mt-5 border-t border-gray-100 pt-4">
                                    @csrf
                                    <button type="submit" class="inline-flex w-full items-center justify-center rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-green-700">
                                        Choose this teacher
                                    </button>
                                </form>
                            @endif
                        </article>
                    @endforeach
                </section>
            @else
                <section class="rounded-2xl border border-gray-100 bg-white px-6 py-12 text-center shadow">
                    <h2 class="text-lg font-semibold text-gray-900">No approved teachers match this subject yet.</h2>
                    <p class="mt-2 text-sm text-gray-600">Try the teacher directory for other available options.</p>
                    <a href="{{ route('parent.search_teacher', ['subject' => $teacherRequest->subject]) }}" class="mt-5 inline-flex rounded-lg bg-green-600 px-5 py-3 text-sm font-semibold text-white hover:bg-green-700">
                        Search teachers
                    </a>
                </section>
            @endif
        </div>
    </main>
    @include('partials.footer')
</body>
</html>
