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
                    <div>
                        <p class="text-sm font-medium text-green-100">Teacher application</p>
                        <h1 class="mt-1 text-2xl font-bold">{{ $profile->name }}</h1>
                        <p class="mt-1 text-sm text-green-100">{{ $profile->email ?: 'No email provided' }}</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        @if (($profile->status ?? 'pending') !== 'pending')
                            <span class="inline-flex items-center justify-center self-center rounded-full bg-white px-3 py-1 text-center text-xs font-semibold text-green-800">
                                {{ ucfirst($profile->status) }}
                            </span>
                        @endif
                        @if ($profile->status === 'pending' && $profile->user && ! $profile->user->is(auth()->user()))
                            <form method="POST" action="{{ route('admin.teachers.approve', $profile) }}" onsubmit="return confirm('Approve this teacher application?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="inline-flex items-center rounded-lg border border-green-600 bg-white px-4 py-2 text-sm font-semibold text-green-700 shadow-sm transition duration-150 ease-in-out hover:-translate-y-0.5 hover:bg-green-600 hover:text-white hover:shadow-md focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-green-600">
                                    Approve application
                                </button>
                            </form>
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

                <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-md">
                    <h2 class="mb-4 text-lg font-semibold text-gray-900">Uploaded documents</h2>
                    @if ($documents->isNotEmpty())
                        <ul class="space-y-2">
                            @foreach ($documents as $document)
                                <li>
                                    <a href="{{ $document['url'] }}" class="inline-flex items-center rounded-lg border border-green-200 bg-white px-3 py-2 font-medium text-green-700 transition hover:border-green-300 hover:bg-green-50 hover:text-green-900">
                                        Download {{ $document['label'] }}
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
