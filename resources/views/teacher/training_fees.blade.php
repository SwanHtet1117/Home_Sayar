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
                    <div class="flex flex-wrap items-center gap-3 p-4 transition duration-200 hover:bg-green-50">
                        <p class="min-w-64 flex-1 text-sm text-gray-700">
                            <span class="font-semibold text-gray-900">{{ $rate->subject->name }} · {{ $rate->schoolClass->name }}</span><br>
                            {{ ucfirst($rate->teaching_mode) }} · {{ number_format((float) $rate->hours_per_day, 2) }} hr/day · {{ $rate->days_per_week ?? '—' }} days/week · {{ $rate->student_count }} {{ Str::plural('student', $rate->student_count) }}
                        </p>
                        <span class="font-semibold text-gray-900">{{ number_format((float) $rate->monthly_fee, 2) }} MMK/month</span>
                        <a href="{{ route('teacher.training-fees.edit', $rate) }}" class="rounded-lg border border-green-200 px-3 py-2 text-sm font-semibold text-green-700">Edit</a>
                        <form method="POST" action="{{ route('teacher.training-fees.delete', $rate) }}" data-delete-name="{{ $rate->subject->name }} · {{ $rate->schoolClass->name }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg border border-red-200 px-3 py-2 text-sm font-semibold text-red-700">Remove</button>
                        </form>
                    </div>
                @empty
                    <p class="p-6 text-sm text-gray-500">You haven’t added any fee rules yet.</p>
                @endforelse
            </div>
        </section>
    </main>
    <div id="deleteConfirmModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 px-4" role="dialog" aria-modal="true" aria-labelledby="deleteConfirmTitle" aria-describedby="deleteConfirmMessage">
        <div class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-2xl">
            <div class="mb-5 flex items-start">
                <div class="mr-4 flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600" aria-hidden="true">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 4h.01M10.29 3.86 1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"></path>
                    </svg>
                </div>
                <div>
                    <h2 id="deleteConfirmTitle" class="text-lg font-bold text-gray-900">Confirm removal</h2>
                    <p id="deleteConfirmMessage" class="mt-2 text-sm text-gray-600"></p>
                </div>
            </div>
            <div class="flex justify-end gap-3">
                <button id="cancelDeleteButton" type="button" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-green-500">Cancel</button>
                <button id="confirmDeleteButton" type="button" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">Remove</button>
            </div>
        </div>
    </div>
    @include('partials.footer')
    <script>
        const deleteConfirmModal = document.getElementById('deleteConfirmModal');
        const deleteConfirmMessage = document.getElementById('deleteConfirmMessage');
        const cancelDeleteButton = document.getElementById('cancelDeleteButton');
        const confirmDeleteButton = document.getElementById('confirmDeleteButton');
        let pendingDeleteForm = null;
        let deleteTrigger = null;

        function closeDeleteConfirmModal() {
            deleteConfirmModal.classList.add('hidden');
            deleteConfirmModal.classList.remove('flex');
            pendingDeleteForm = null;
            if (deleteTrigger) {
                deleteTrigger.focus();
                deleteTrigger = null;
            }
        }

        document.querySelectorAll('form[data-delete-name]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                pendingDeleteForm = form;
                deleteTrigger = form.querySelector('button[type="submit"]');
                deleteConfirmMessage.textContent = `Remove the training fee for "${form.dataset.deleteName}"?`;
                deleteConfirmModal.classList.remove('hidden');
                deleteConfirmModal.classList.add('flex');
                cancelDeleteButton.focus();
            });
        });

        cancelDeleteButton.addEventListener('click', closeDeleteConfirmModal);
        confirmDeleteButton.addEventListener('click', () => {
            if (pendingDeleteForm) {
                pendingDeleteForm.submit();
            }
        });
        deleteConfirmModal.addEventListener('click', (event) => {
            if (event.target === deleteConfirmModal) {
                closeDeleteConfirmModal();
            }
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !deleteConfirmModal.classList.contains('hidden')) {
                closeDeleteConfirmModal();
            }
        });
    </script>
</body>
</html>
