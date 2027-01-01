<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My training fees</title>
    <link rel="icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="min-h-screen bg-gray-50">
    @include('partials.navigation')
    <main class="mx-auto max-w-6xl space-y-6 px-4 py-8 sm:px-6">
        <header class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">My training fees</h1>
                <p class="mt-1 text-sm text-gray-600">Set monthly MMK fees for the subjects and classes on your teacher profile, including your weekly teaching schedule. Admin overrides take priority.</p>
            </div>
            <a href="{{ route('teacher.dashboard') }}" class="rounded-lg border border-green-300 px-4 py-2 text-sm font-semibold text-green-800">Teacher dashboard</a>
        </header>

        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        @if (session('success'))
            <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800" role="status">{{ session('success') }}</div>
        @endif

        <section class="rounded-2xl bg-white p-6 shadow">
            <h2 class="mb-4 text-lg font-semibold text-gray-900">{{ isset($editingRate) ? 'Edit fee rule' : 'Add a fee' }}</h2>
            <form method="POST" action="{{ isset($editingRate) ? route('teacher.training-fees.update', $editingRate) : route('teacher.training-fees.store') }}" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @csrf
                @if (isset($editingRate))
                    @method('PUT')
                @endif
                <label class="text-sm font-medium text-gray-700">Subject
                    <select name="subject_id" required class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2">
                        <option value="">Select subject</option>
                        @foreach ($subjects as $subject)<option value="{{ $subject->id }}" @selected((string) old('subject_id', $editingRate->subject_id ?? '') === (string) $subject->id)>{{ $subject->name }}</option>@endforeach
                    </select>
                </label>
                <label class="text-sm font-medium text-gray-700">Class
                    <select name="class_id" required class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2">
                        <option value="">Select class</option>
                        @foreach ($classes as $class)<option value="{{ $class->id }}" @selected((string) old('class_id', $editingRate->class_id ?? '') === (string) $class->id)>{{ $class->name }}</option>@endforeach
                    </select>
                </label>
                <label class="text-sm font-medium text-gray-700">Mode
                    <select name="teaching_mode" required class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2">
                        <option value="">Select mode</option>
                        @foreach ($teacher->teaching_modes ?? [] as $mode)<option value="{{ $mode }}" @selected(old('teaching_mode', $editingRate->teaching_mode ?? '') === $mode)>{{ ucfirst($mode) }}</option>@endforeach
                    </select>
                </label>
                <label class="text-sm font-medium text-gray-700">Hours per day
                    <input type="number" name="hours_per_day" min="0.5" max="16" step="0.5" value="{{ old('hours_per_day', $editingRate->hours_per_day ?? '1.00') }}" required class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
                </label>
                <label class="text-sm font-medium text-gray-700">Days per week
                    <input type="number" name="days_per_week" min="1" max="7" step="1" value="{{ old('days_per_week', $editingRate->days_per_week ?? 5) }}" required class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
                    <span class="mt-1 block text-xs font-normal text-gray-500">Used when matching a parent request with the same weekly schedule.</span>
                </label>
                <label class="text-sm font-medium text-gray-700">Number of students
                    <input type="number" name="student_count" min="1" max="100" value="{{ old('student_count', $editingRate->student_count ?? 1) }}" required class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
                </label>
                <label class="text-sm font-medium text-gray-700">Monthly fee (MMK)
                    <input type="number" name="monthly_fee" min="0.01" step="0.01" value="{{ old('monthly_fee', $editingRate->monthly_fee ?? '') }}" required class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
                </label>
                <div class="flex flex-wrap gap-3 sm:col-span-2 lg:col-span-3">
                    <button class="rounded-lg bg-green-600 px-5 py-2 font-semibold text-white hover:bg-green-700">{{ isset($editingRate) ? 'Update fee' : 'Save fee' }}</button>
                    @if (isset($editingRate))
                        <a href="{{ route('teacher.training-fees.index') }}" class="rounded-lg border border-gray-300 px-5 py-2 font-semibold text-gray-700">Cancel</a>
                    @endif
                </div>
            </form>
        </section>

        <section class="overflow-hidden rounded-2xl bg-white shadow">
            <h2 class="border-b border-gray-100 px-6 py-4 text-lg font-semibold text-gray-900">My fee rules</h2>
            <div class="divide-y divide-gray-100">
                @forelse ($rates as $rate)
                    <div class="flex flex-wrap items-center gap-3 p-4">
                        <p class="min-w-64 flex-1 text-sm text-gray-700">
                            <span class="font-semibold text-gray-900">{{ $rate->subject->name }} · {{ $rate->schoolClass->name }}</span><br>
                            {{ ucfirst($rate->teaching_mode) }} · {{ number_format((float) $rate->hours_per_day, 2) }} hr/day · {{ $rate->days_per_week ?? '—' }} days/week · {{ $rate->student_count }} {{ Str::plural('student', $rate->student_count) }}
                        </p>
                        <span class="font-semibold text-gray-900">{{ number_format((float) $rate->monthly_fee, 2) }} MMK/month</span>
                        <a href="{{ route('teacher.training-fees.edit', $rate) }}" class="rounded-lg border border-green-200 px-3 py-2 text-sm font-semibold text-green-700">Edit</a>
                        <form method="POST" action="{{ route('teacher.training-fees.delete', $rate) }}" onsubmit="return confirm('Remove this fee rule?');">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-lg border border-red-200 px-3 py-2 text-sm font-semibold text-red-700">Remove</button>
                        </form>
                    </div>
                @empty
                    <p class="p-6 text-sm text-gray-500">You haven’t added any fee rules yet.</p>
                @endforelse
            </div>
        </section>
    </main>
    @include('partials.footer')
</body>
</html>
