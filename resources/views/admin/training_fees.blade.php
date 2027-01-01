<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Training fee settings</title>
    <link rel="icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="min-h-screen bg-gray-50">
    @include('partials.navigation')
    <main class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6">
        <header>
            <h1 class="text-2xl font-bold text-gray-900">Training fee settings</h1>
            <p class="mt-1 text-sm text-gray-600">Set monthly MMK rates by subject, class, mode, teacher level, daily hours, and student count.</p>
        </header>

        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif
        @if (session('success'))
            <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800" role="status">{{ session('success') }}</div>
        @endif

        <section class="rounded-2xl bg-white p-6 shadow">
            <h2 class="mb-4 text-lg font-semibold text-gray-900">Standardized teacher levels</h2>
            <form method="POST" action="{{ route('admin.training-fees.levels.store') }}" class="mb-5 flex flex-wrap items-end gap-3">
                @csrf
                <label class="min-w-64 flex-1 text-sm font-medium text-gray-700">
                    Add level
                    <input name="name" value="{{ old('name') }}" maxlength="100" required placeholder="e.g. Senior" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
                </label>
                <button class="rounded-lg bg-green-600 px-4 py-2 font-semibold text-white hover:bg-green-700">Add level</button>
            </form>
            @if ($levels->isNotEmpty())
                <div class="space-y-3">
                    @foreach ($levels as $level)
                        <div class="flex flex-wrap items-center gap-3 rounded-lg border border-gray-100 p-3">
                            <form method="POST" action="{{ route('admin.training-fees.levels.update', $level) }}" class="flex min-w-64 flex-1 flex-wrap items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input name="name" value="{{ $level->name }}" maxlength="100" required class="min-w-48 flex-1 rounded-lg border border-gray-300 px-3 py-2">
                                <select name="is_active" class="rounded-lg border border-gray-300 px-3 py-2">
                                    <option value="1" @selected($level->is_active)>Active</option>
                                    <option value="0" @selected(! $level->is_active)>Inactive</option>
                                </select>
                                <button class="rounded-lg border border-green-300 px-3 py-2 text-sm font-semibold text-green-800">Save</button>
                            </form>
                            <form method="POST" action="{{ route('admin.training-fees.levels.delete', $level) }}" onsubmit="return confirm('Delete this unused teacher level?');">
                                @csrf
                                @method('DELETE')
                                <button class="rounded-lg border border-red-200 px-3 py-2 text-sm font-semibold text-red-700">Delete</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-500">Create a level before assigning a level-based fee.</p>
            @endif
        </section>

        <section class="rounded-2xl bg-white p-6 shadow">
            <h2 class="mb-4 text-lg font-semibold text-gray-900">Assign teacher levels</h2>
            <form method="POST" action="{{ route('admin.training-fees.levels.assign') }}" class="grid gap-3 sm:grid-cols-3">
                @csrf
                <label class="text-sm font-medium text-gray-700">Teacher
                    <select name="teacher_profile_id" required class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2">
                        <option value="">Select teacher</option>
                        @foreach ($teachers as $teacher)
                            <option value="{{ $teacher->id }}" @selected((string) old('teacher_profile_id') === (string) $teacher->id)>{{ $teacher->name }} · {{ $teacher->teacher_code }} · {{ $teacher->teacherLevel?->name ?? 'No level' }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="text-sm font-medium text-gray-700">Pricing level
                    <select name="teacher_level_id" required class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2">
                        <option value="">Select level</option>
                        @foreach ($levels->where('is_active', true) as $level)
                            <option value="{{ $level->id }}" @selected((string) old('teacher_level_id') === (string) $level->id)>{{ $level->name }}</option>
                        @endforeach
                    </select>
                </label>
                <button class="self-end rounded-lg bg-green-600 px-4 py-2 font-semibold text-white hover:bg-green-700">Assign level</button>
            </form>
        </section>

        <section class="rounded-2xl bg-white p-6 shadow">
            <h2 class="mb-1 text-lg font-semibold text-gray-900">Add default fee or teacher override</h2>
            <p class="mb-4 text-sm text-gray-600">Leave mode blank to apply to both modes. Leave level blank for a default rate across all levels. Admin overrides take priority over teacher rates.</p>
            <form id="fee-rate-form" method="POST" action="{{ route('admin.training-fees.rates.store') }}" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @csrf
                <label class="text-sm font-medium text-gray-700">Rule type
                    <select id="rate-type" name="rate_type" required class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2">
                        <option value="default" @selected(old('rate_type', 'default') === 'default')>Default</option>
                        <option value="admin_override" @selected(old('rate_type') === 'admin_override')>Admin teacher override</option>
                    </select>
                </label>
                <label id="teacher-profile-field" class="text-sm font-medium text-gray-700">Teacher override
                    <select name="teacher_profile_id" class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2">
                        <option value="">Select teacher</option>
                        @foreach ($teachers as $teacher)
                            <option value="{{ $teacher->id }}" @selected((string) old('teacher_profile_id') === (string) $teacher->id)>{{ $teacher->name }} · {{ $teacher->teacher_code }} · {{ $teacher->teacherLevel?->name ?? 'No level' }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="text-sm font-medium text-gray-700">Subject
                    <select name="subject_id" required class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2">
                        <option value="">Select subject</option>
                        @foreach ($subjects as $subject)<option value="{{ $subject->id }}" @selected((string) old('subject_id') === (string) $subject->id)>{{ $subject->name }}</option>@endforeach
                    </select>
                </label>
                <label class="text-sm font-medium text-gray-700">Class
                    <select name="class_id" required class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2">
                        <option value="">Select class</option>
                        @foreach ($classes as $class)<option value="{{ $class->id }}" @selected((string) old('class_id') === (string) $class->id)>{{ $class->name }}</option>@endforeach
                    </select>
                </label>
                <label id="level-field" class="text-sm font-medium text-gray-700">Teacher level (optional)
                    <select name="teacher_level_id" class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2">
                        <option value="">All levels</option>
                        @foreach ($levels->where('is_active', true) as $level)<option value="{{ $level->id }}" @selected((string) old('teacher_level_id') === (string) $level->id)>{{ $level->name }}</option>@endforeach
                    </select>
                </label>
                <label class="text-sm font-medium text-gray-700">Mode (optional)
                    <select name="teaching_mode" class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2">
                        <option value="">All modes</option>
                        <option value="online" @selected(old('teaching_mode') === 'online')>Online</option>
                        <option value="onsite" @selected(old('teaching_mode') === 'onsite')>On-site</option>
                    </select>
                </label>
                <label class="text-sm font-medium text-gray-700">Hours per day
                    <input type="number" name="hours_per_day" min="0.5" max="16" step="0.5" value="{{ old('hours_per_day', '1.00') }}" required class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
                </label>
                <label class="text-sm font-medium text-gray-700">Number of students
                    <input type="number" name="student_count" min="1" max="100" value="{{ old('student_count', 1) }}" required class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
                </label>
                <label class="text-sm font-medium text-gray-700">Monthly fee (MMK)
                    <input type="number" name="monthly_fee" min="0.01" step="0.01" value="{{ old('monthly_fee') }}" required class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
                </label>
                <div class="flex items-end"><button class="rounded-lg bg-green-600 px-4 py-2 font-semibold text-white hover:bg-green-700">Add fee rule</button></div>
            </form>
        </section>

        <section class="overflow-hidden rounded-2xl bg-white shadow">
            <div class="border-b border-gray-100 px-6 py-4">
                <h2 class="text-lg font-semibold text-gray-900">Existing fee rules</h2>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse ($rates as $rate)
                    <div class="flex flex-wrap items-center gap-3 p-4">
                        <div class="min-w-64 flex-1 text-sm text-gray-700">
                            <p class="font-semibold text-gray-900">{{ $rate->subject->name }} · {{ $rate->schoolClass->name }}</p>
                            <p>{{ $rate->rate_type === 'admin_override' ? 'Admin override: '.($rate->teacherProfile?->name ?? 'Teacher') : 'Default' }}
                                @if ($rate->teacherLevel) · {{ $rate->teacherLevel->name }} @endif
                                · {{ $rate->teaching_mode ? ucfirst($rate->teaching_mode) : 'All modes' }}
                                · {{ number_format((float) $rate->hours_per_day, 2) }} hr/day
                                · {{ $rate->student_count }} {{ Str::plural('student', $rate->student_count) }}
                            </p>
                        </div>
                        <form method="POST" action="{{ route('admin.training-fees.rates.update', $rate) }}" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <label class="sr-only" for="fee-{{ $rate->id }}">Monthly fee in MMK</label>
                            <input id="fee-{{ $rate->id }}" type="number" name="monthly_fee" min="0.01" step="0.01" value="{{ number_format((float) $rate->monthly_fee, 2, '.', '') }}" required class="w-40 rounded-lg border border-gray-300 px-3 py-2">
                            <span class="text-sm text-gray-500">MMK/month</span>
                            <button class="rounded-lg border border-green-300 px-3 py-2 text-sm font-semibold text-green-800">Update</button>
                        </form>
                        <form method="POST" action="{{ route('admin.training-fees.rates.delete', $rate) }}" onsubmit="return confirm('Delete this fee rule?');">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-lg border border-red-200 px-3 py-2 text-sm font-semibold text-red-700">Delete</button>
                        </form>
                    </div>
                @empty
                    <p class="p-6 text-sm text-gray-500">No monthly fee rules have been added.</p>
                @endforelse
            </div>
            @if ($rates->hasPages())<div class="border-t border-gray-100 p-4">{{ $rates->links() }}</div>@endif
        </section>
    </main>
    @include('partials.footer')
    <script>
        const rateType = document.getElementById('rate-type');
        const teacherField = document.getElementById('teacher-profile-field');
        const levelField = document.getElementById('level-field');

        function updateRateFields() {
            const override = rateType.value === 'admin_override';
            teacherField.classList.toggle('hidden', !override);
            teacherField.querySelector('select').required = override;
            levelField.classList.toggle('hidden', override);
            levelField.querySelector('select').disabled = override;
        }

        rateType.addEventListener('change', updateRateFields);
        updateRateFields();
    </script>
</body>
</html>
