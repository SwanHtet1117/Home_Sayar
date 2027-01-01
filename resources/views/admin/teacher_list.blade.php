<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomeSayar | Manage Teachers</title>
    <link rel="icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    @include('partials.navigation')

    <main class="min-h-screen bg-gradient-to-br from-green-50 via-emerald-50 to-teal-50 px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Manage Teachers</h1>
                    <p class="mt-1 text-sm text-gray-600">Review teacher applications and manage teacher accounts.</p>
                </div>
                <span class="rounded-full bg-green-100 px-4 py-2 text-sm font-semibold text-green-800">
                    {{ $profiles->total() }} teacher profiles
                </span>
            </div>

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

            <form method="GET" action="{{ route('admin.teacher_list') }}" class="mb-6 rounded-2xl border border-green-100 bg-white p-5 shadow-md">
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-semibold text-gray-900">Find teacher profiles</h2>
                        <p class="mt-1 text-sm text-gray-500">Search by contact details or filter by application status.</p>
                    </div>
                    @if (request()->filled('search') || request()->filled('status'))
                        <a href="{{ route('admin.teacher_list') }}" class="text-sm font-semibold text-green-700 transition hover:text-green-900">
                            Clear filters
                        </a>
                    @endif
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-12 md:items-end">
                    <div class="md:col-span-7">
                        <label for="teacher-search" class="mb-1.5 block text-sm font-medium text-gray-700">Search</label>
                        <div class="flex items-center rounded-xl border border-gray-300 bg-gray-50 transition focus-within:border-green-500">
                            <svg class="ml-3 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-5.2-5.2m1.7-5.3a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <input
                                id="teacher-search"
                                name="search"
                                type="search"
                                value="{{ request('search') }}"
                                maxlength="100"
                                placeholder="Teacher code, name, email, or phone number"
                                class="min-w-0 flex-1 rounded-xl border-0 bg-transparent py-3 pl-3 pr-4 text-sm text-gray-900 focus:outline-none focus:ring-0"
                            >
                        </div>
                    </div>
                    <div class="md:col-span-3">
                        <label for="teacher-status" class="mb-1.5 block text-sm font-medium text-gray-700">Status</label>
                        <select id="teacher-status" name="status" class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 text-sm text-gray-900 transition focus:border-green-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-green-200">
                            <option value="">All statuses</option>
                            <option value="pending" @selected(request('status') === 'pending')>Pending application</option>
                            <option value="approved" @selected(request('status') === 'approved')>Approved</option>
                            <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
                            <option value="banned" @selected(request('status') === 'banned')>Banned account</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-green-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-5.2-5.2m1.7-5.3a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            Search
                        </button>
                    </div>
                </div>
            </form>

            <div class="overflow-x-auto rounded-2xl border border-gray-100 bg-white shadow-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Teacher</th>
                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Contact</th>
                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Location</th>
                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Subjects</th>
                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Teaching modes</th>
                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Application</th>
                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Account</th>
                            <th class="px-5 py-4 text-right text-xs font-semibold uppercase tracking-wide text-gray-600">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($profiles as $profile)
                            <tr class="align-top hover:bg-green-50">
                                <td class="px-5 py-4">
                                    <div class="font-semibold text-gray-900">{{ $profile->name }}</div>
                                    <div class="mt-1 text-xs font-medium text-green-700">{{ $profile->teacher_code }}</div>
                                    <div class="mt-1 text-sm text-gray-500">{{ $profile->email ?: 'No email provided' }}</div>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-700">
                                    {{ $profile->phone ?: '—' }}
                                </td>
                                <td class="px-5 py-4 text-sm text-gray-700">
                                    {{ collect([$profile->township?->name, $profile->city?->name])->filter()->join(', ') ?: '—' }}
                                </td>
                                <td class="px-5 py-4 text-sm text-gray-700">
                                    @php($subjectNames = collect($profile->preferred_subject_ids ?? [])->map(fn ($id) => $subjects->get($id))->filter())
                                    {{ $subjectNames->isNotEmpty() ? $subjectNames->join(', ') : '—' }}
                                </td>
                                <td class="px-5 py-4 text-sm text-gray-700">
                                    {{ collect($profile->teaching_modes ?? [])->map(fn ($mode) => ucfirst($mode))->join(', ') ?: '—' }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $profile->status === 'approved' ? 'bg-green-100 text-green-800' : ($profile->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                        {{ ucfirst($profile->status ?? 'pending') }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    @if ($profile->user?->isBanned())
                                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">Banned</span>
                                    @elseif ($profile->user)
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">Active</span>
                                    @else
                                        <span class="text-sm text-gray-500">No account</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('admin.teachers.show', $profile) }}" class="inline-flex items-center rounded-lg border border-green-400 bg-white px-3 py-2 text-sm font-semibold text-green-700 transition duration-150 ease-in-out hover:-translate-y-0.5 hover:border-green-400 hover:bg-green-600 hover:text-white hover:shadow-sm focus:outline-none focus:ring-2 focus:ring-green-400 focus:ring-offset-1">
                                            View
                                        </a>
                                        @if ($profile->user && ! $profile->user->is(auth()->user()))
                                            <form method="POST" action="{{ $profile->user->isBanned() ? route('admin.users.unban', $profile->user) : route('admin.users.ban', $profile->user) }}" onsubmit="return confirm('{{ $profile->user->isBanned() ? 'Unban this account?' : 'Ban this account?' }}');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="inline-flex items-center rounded-lg border border-yellow-400 px-3 py-2 text-sm font-semibold text-yellow-800 transition duration-150 ease-in-out hover:-translate-y-0.5 hover:bg-yellow-400 hover:text-black hover:shadow-sm hover:shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-1 {{ $profile->user->isBanned() ? 'border-green-200 bg-white text-green-700 hover:border-green-300 hover:bg-green-50 hover:text-green-800 focus:ring-green-400' : 'border-amber-300 bg-amber-100 text-amber-800 hover:border-amber-400 hover:bg-amber-200 hover:text-amber-900 focus:ring-amber-400' }}">
                                                    {{ $profile->user->isBanned() ? 'Unban' : 'Ban' }}
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.users.destroy', $profile->user) }}" onsubmit="return confirm('Delete this teacher account and profile?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center rounded-lg border border-red-400 bg-white px-3 py-2 text-sm font-semibold text-red-700 transition duration-150 ease-in-out hover:-translate-y-0.5 hover:border-red-400 hover:bg-red-600 hover:text-white hover:shadow-sm focus:outline-none focus:ring-2 focus:ring-red-400 focus:ring-offset-1">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-5 py-10 text-center text-sm text-gray-500">
                                    No teacher profiles match your search.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($profiles->hasPages())
                <div class="mt-6">
                    {{ $profiles->links() }}
                </div>
            @endif
        </div>
    </main>
    @include('partials.footer')
</body>
</html>
