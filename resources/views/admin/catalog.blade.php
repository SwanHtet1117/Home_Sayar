<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class and course management</title>
    <link rel="icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="min-h-screen bg-gradient-to-br from-green-50 via-emerald-50 to-teal-50">
    @include('partials.navigation')
    <main class="min-h-screen px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-6">
            <header class="mb-6 flex items-center justify-between gap-4">
                <div class="flex items-center">
                    <svg class="mr-3 h-8 w-8 flex-shrink-0 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v12m6-6H6m15 6V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2h14a2 2 0 002-2z"></path>
                    </svg>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Class &amp; Course Management</h1>
                        <p class="text-sm text-gray-500">Manage the courses and classes available on HomeSayar.</p>
                    </div>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="whitespace-nowrap rounded-lg border border-green-300 bg-green-50 px-4 py-2 text-sm font-semibold text-green-700 transition hover:bg-green-100">
                    Admin Dashboard
                </a>
            </header>

            <div class="mb-6 flex flex-wrap gap-3 rounded-2xl border border-gray-100 bg-white p-4 shadow-md" role="tablist" aria-label="Catalog actions">
                <button type="button" id="showAddBtn" role="tab" aria-controls="addSection" aria-pressed="{{ request('section') !== 'manage' ? 'true' : 'false' }}" class="rounded-lg px-4 py-2 text-sm font-semibold transition {{ request('section') === 'manage' ? 'border border-green-300 bg-white text-green-700 hover:bg-green-50' : 'bg-green-600 text-white hover:bg-green-700' }}">Add</button>
                <button type="button" id="showManageBtn" role="tab" aria-controls="manageSection" aria-pressed="{{ request('section') === 'manage' ? 'true' : 'false' }}" class="rounded-lg px-4 py-2 text-sm font-semibold transition {{ request('section') === 'manage' ? 'bg-green-600 text-white hover:bg-green-700' : 'border border-green-300 bg-white text-green-700 hover:bg-green-50' }}">Manage</button>
            </div>

            @if ($errors->any())
                <div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif
            @if (session('success'))
                <div role="status" class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <section id="addSection" role="tabpanel" aria-labelledby="showAddBtn" class="{{ request('section') === 'manage' ? 'hidden ' : '' }}overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-xl">
                <div class="bg-gradient-to-r from-green-500 to-emerald-600 px-6 py-4">
                    <h2 class="text-xl font-bold text-white">Add Courses and Classes</h2>
                </div>
                <div class="grid divide-y divide-gray-200 lg:grid-cols-2 lg:divide-x lg:divide-y-0">
                    <div class="p-6">
                        <h3 class="mb-4 text-lg font-semibold text-gray-800">Add a course (subject)</h3>
                        <form method="POST" action="{{ route('admin.catalog.subjects.store') }}" class="space-y-4">
                            @csrf
                            <label class="block text-sm font-medium text-gray-600">Course name
                                <input name="name" value="{{ old('name') }}" maxlength="255" required class="mt-1 w-full rounded-lg border border-green-300 bg-white px-4 py-3 shadow-sm transition-all duration-200 hover:border-green-400 focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500">
                            </label>
                            <label class="block text-sm font-medium text-gray-600">Course key
                                <input name="slug" value="{{ old('slug') }}" maxlength="255" pattern="[A-Za-z0-9_-]+" required placeholder="e.g. advanced_math" class="mt-1 w-full rounded-lg border border-green-300 bg-white px-4 py-3 shadow-sm transition-all duration-200 hover:border-green-400 focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500">
                            </label>
                            <label class="block text-sm font-medium text-gray-600">Category (optional)
                                <select name="category_id" class="mt-1 w-full rounded-lg border border-green-300 bg-white px-4 py-3 shadow-sm transition-all duration-200 hover:border-green-400 focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500">
                                    <option value="">No category</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <button class="rounded-lg bg-green-600 px-4 py-3 font-semibold text-white transition hover:bg-green-700">Add course</button>
                        </form>
                    </div>

                    <div class="p-6">
                        <h3 class="mb-4 text-lg font-semibold text-gray-800">Add a Class</h3>
                        <form method="POST" action="{{ route('admin.catalog.classes.store') }}" class="space-y-4">
                            @csrf
                            <label class="block text-sm font-medium text-gray-600">Class name
                                <input name="name" value="{{ old('name') }}" maxlength="255" required class="mt-1 w-full rounded-lg border border-green-300 bg-white px-4 py-3 shadow-sm transition-all duration-200 hover:border-green-400 focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500">
                            </label>
                            <label class="block text-sm font-medium text-gray-600">Class key
                                <input name="slug" value="{{ old('slug') }}" maxlength="255" pattern="[A-Za-z0-9_-]+" required placeholder="e.g. grade13" class="mt-1 w-full rounded-lg border border-green-300 bg-white px-4 py-3 shadow-sm transition-all duration-200 hover:border-green-400 focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500">
                            </label>
                            <label class="block text-sm font-medium text-gray-600">Group (optional)
                                <select name="group_id" class="mt-1 w-full rounded-lg border border-green-300 bg-white px-4 py-3 shadow-sm transition-all duration-200 hover:border-green-400 focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500">
                                    <option value="">No group</option>
                                    @foreach ($groups as $group)
                                        <option value="{{ $group->id }}" @selected((string) old('group_id') === (string) $group->id)>{{ $group->name }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="block text-sm font-medium text-gray-600">Display order
                                <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" max="65535" step="1" class="mt-1 w-full rounded-lg border border-green-300 bg-white px-4 py-3 shadow-sm transition-all duration-200 hover:border-green-400 focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500">
                            </label>
                            <button class="rounded-lg bg-green-600 px-4 py-3 font-semibold text-white transition hover:bg-green-700">Add class</button>
                        </form>
                    </div>
                </div>
            </section>

            <section id="manageSection" role="tabpanel" aria-labelledby="showManageBtn" class="{{ request('section') === 'manage' ? '' : 'hidden ' }}overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-xl">
                <div class="bg-gradient-to-r from-green-500 to-emerald-600 px-6 py-4">
                    <h2 class="text-xl font-bold text-white">Manage Courses and Classes</h2>
                </div>
                <div class="space-y-6 p-6">
                    <div class="overflow-hidden rounded-xl border border-gray-200">
                        <div class="flex flex-col gap-3 bg-gradient-to-r from-gray-50 to-gray-100 px-5 py-3 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-center justify-between gap-3">
                                <h3 class="font-semibold text-gray-800">Courses</h3>
                                <span data-catalog-count="courses" class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-green-700">{{ $subjects->count() }} total</span>
                            </div>
                            <label class="sr-only" for="courseFilter">Filter courses</label>
                            <input id="courseFilter" type="search" placeholder="Filter by name, category, or key..." class="w-full rounded-lg border border-green-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500 sm:max-w-sm">
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-700">Course name</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-700">Category</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-700">Course key</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-700">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white">
                                    @forelse ($subjects as $subject)
                                        <tr data-catalog-filter-row="courses" class="transition-colors hover:bg-green-50">
                                            <td class="px-4 py-3">
                                                <form id="update-course-{{ $subject->id }}" method="POST" action="{{ route('admin.catalog.subjects.update', $subject) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                </form>
                                                <input data-catalog-edit="course-{{ $subject->id }}" disabled form="update-course-{{ $subject->id }}" name="name" value="{{ $subject->name }}" maxlength="255" required aria-label="Course name" class="w-64 rounded-lg border border-green-300 bg-white px-3 py-2 shadow-sm transition-all duration-200 hover:border-green-400 focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500 disabled:cursor-default disabled:bg-gray-50 disabled:text-gray-700">
                                            </td>
                                            <td class="px-4 py-3">
                                                <select data-catalog-edit="course-{{ $subject->id }}" disabled form="update-course-{{ $subject->id }}" name="category_id" aria-label="Course category" class="w-56 rounded-lg border border-green-300 bg-white px-3 py-2 shadow-sm focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500 disabled:cursor-default disabled:bg-gray-50 disabled:text-gray-700">
                                                    <option value="">No category</option>
                                                    @foreach ($categories as $category)
                                                        <option value="{{ $category->id }}" @selected($subject->category_id === $category->id)>{{ $category->name }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td class="px-4 py-3">
                                                <input data-catalog-edit="course-{{ $subject->id }}" disabled form="update-course-{{ $subject->id }}" name="slug" value="{{ $subject->slug }}" maxlength="255" pattern="[A-Za-z0-9_-]+" required aria-label="Course key" class="w-56 rounded-lg border border-green-300 bg-white px-3 py-2 text-sm text-gray-700 shadow-sm focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500 disabled:cursor-default disabled:bg-gray-50 disabled:text-gray-700">
                                            </td>
                                            <td class="px-4 py-3">
                                                <div class="flex items-center gap-2">
                                                    <button type="button" data-catalog-edit-button="course-{{ $subject->id }}" aria-label="Edit course {{ $subject->name }}" class="whitespace-nowrap rounded-lg border border-green-300 px-3 py-2 text-sm font-semibold text-green-700 transition hover:bg-green-50">Edit</button>
                                                    <button type="submit" form="update-course-{{ $subject->id }}" data-catalog-save-button="course-{{ $subject->id }}" hidden class="whitespace-nowrap rounded-lg bg-green-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-green-700">Save</button>
                                                    <button type="button" data-catalog-cancel-button="course-{{ $subject->id }}" hidden class="whitespace-nowrap rounded-lg border border-gray-300 px-3 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">Cancel</button>
                                                    <form method="POST" action="{{ route('admin.catalog.subjects.delete', $subject) }}" data-delete-type="course" data-delete-name="{{ $subject->name }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="whitespace-nowrap rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-red-700">Delete</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">No courses have been added.</td></tr>
                                    @endforelse
                                    <tr data-catalog-no-results="courses" hidden><td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">No courses match your filter.</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-xl border border-gray-200">
                        <div class="flex flex-col gap-3 bg-gradient-to-r from-gray-50 to-gray-100 px-5 py-3 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-center justify-between gap-3">
                                <h3 class="font-semibold text-gray-800">Classes</h3>
                                <span data-catalog-count="classes" class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-green-700">{{ $classes->count() }} total</span>
                            </div>
                            <label class="sr-only" for="classFilter">Filter classes</label>
                            <input id="classFilter" type="search" placeholder="Filter by name, group, or key..." class="w-full rounded-lg border border-green-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500 sm:max-w-sm">
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-700">Class name</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-700">Group</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-700">Display order</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-700">Class key</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-700">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white">
                                    @forelse ($classes as $schoolClass)
                                        <tr data-catalog-filter-row="classes" class="transition-colors hover:bg-green-50">
                                            <td class="px-4 py-3">
                                                <form id="update-class-{{ $schoolClass->id }}" method="POST" action="{{ route('admin.catalog.classes.update', $schoolClass) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                </form>
                                                <input data-catalog-edit="class-{{ $schoolClass->id }}" disabled form="update-class-{{ $schoolClass->id }}" name="name" value="{{ $schoolClass->name }}" maxlength="255" required aria-label="Class name" class="w-56 rounded-lg border border-green-300 bg-white px-3 py-2 shadow-sm transition-all duration-200 hover:border-green-400 focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500 disabled:cursor-default disabled:bg-gray-50 disabled:text-gray-700">
                                            </td>
                                            <td class="px-4 py-3">
                                                <select data-catalog-edit="class-{{ $schoolClass->id }}" disabled form="update-class-{{ $schoolClass->id }}" name="group_id" aria-label="Class group" class="w-48 rounded-lg border border-green-300 bg-white px-3 py-2 shadow-sm focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500 disabled:cursor-default disabled:bg-gray-50 disabled:text-gray-700">
                                                    <option value="">No group</option>
                                                    @foreach ($groups as $group)
                                                        <option value="{{ $group->id }}" @selected($schoolClass->group_id === $group->id)>{{ $group->name }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td class="px-4 py-3">
                                                <input data-catalog-edit="class-{{ $schoolClass->id }}" disabled form="update-class-{{ $schoolClass->id }}" type="number" name="sort_order" value="{{ $schoolClass->sort_order }}" min="0" max="65535" step="1" aria-label="Display order" class="w-28 rounded-lg border border-green-300 bg-white px-3 py-2 shadow-sm focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500 disabled:cursor-default disabled:bg-gray-50 disabled:text-gray-700">
                                            </td>
                                            <td class="px-4 py-3">
                                                <input data-catalog-edit="class-{{ $schoolClass->id }}" disabled form="update-class-{{ $schoolClass->id }}" name="slug" value="{{ $schoolClass->slug }}" maxlength="255" pattern="[A-Za-z0-9_-]+" required aria-label="Class key" class="w-48 rounded-lg border border-green-300 bg-white px-3 py-2 text-sm text-gray-700 shadow-sm focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500 disabled:cursor-default disabled:bg-gray-50 disabled:text-gray-700">
                                            </td>
                                            <td class="px-4 py-3">
                                                <div class="flex items-center gap-2">
                                                    <button type="button" data-catalog-edit-button="class-{{ $schoolClass->id }}" aria-label="Edit class {{ $schoolClass->name }}" class="whitespace-nowrap rounded-lg border border-green-300 px-3 py-2 text-sm font-semibold text-green-700 transition hover:bg-green-50">Edit</button>
                                                    <button type="submit" form="update-class-{{ $schoolClass->id }}" data-catalog-save-button="class-{{ $schoolClass->id }}" hidden class="whitespace-nowrap rounded-lg bg-green-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-green-700">Save</button>
                                                    <button type="button" data-catalog-cancel-button="class-{{ $schoolClass->id }}" hidden class="whitespace-nowrap rounded-lg border border-gray-300 px-3 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">Cancel</button>
                                                    <form method="POST" action="{{ route('admin.catalog.classes.delete', $schoolClass) }}" data-delete-type="class" data-delete-name="{{ $schoolClass->name }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="whitespace-nowrap rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-red-700">Delete</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500">No classes have been added.</td></tr>
                                    @endforelse
                                    <tr data-catalog-no-results="classes" hidden><td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500">No classes match your filter.</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>
    <!-- Delete confirmation modal -->
    <div id="deleteConfirmModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 px-4" role="dialog" aria-modal="true" aria-labelledby="deleteConfirmTitle" aria-describedby="deleteConfirmMessage">
        <div class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-2xl">
            <div class="mb-5 flex items-start">
                <div class="mr-4 flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600" aria-hidden="true">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 4h.01M10.29 3.86 1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"></path>
                    </svg>
                </div>
                <div>
                    <h2 id="deleteConfirmTitle" class="text-lg font-bold text-gray-900">Confirm deletion</h2>
                    <p id="deleteConfirmMessage" class="mt-2 text-sm text-gray-600"></p>
                </div>
            </div>
            <div class="flex justify-end gap-3">
                <button id="cancelDeleteButton" type="button" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-green-500">Cancel</button>
                <button id="confirmDeleteButton" type="button" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">Delete</button>
            </div>
        </div>
    </div>
    @include('partials.footer')
    <script>
        const addSection = document.getElementById('addSection');
        const manageSection = document.getElementById('manageSection');
        const showAddBtn = document.getElementById('showAddBtn');
        const showManageBtn = document.getElementById('showManageBtn');

        function selectCatalogSection(section) {
            const showManage = section === 'manage';
            addSection.classList.toggle('hidden', showManage);
            manageSection.classList.toggle('hidden', !showManage);
            showAddBtn.classList.toggle('bg-green-600', !showManage);
            showAddBtn.classList.toggle('text-white', !showManage);
            showAddBtn.classList.toggle('hover:bg-green-700', !showManage);
            showAddBtn.classList.toggle('border', showManage);
            showAddBtn.classList.toggle('border-green-300', showManage);
            showAddBtn.classList.toggle('bg-white', showManage);
            showAddBtn.classList.toggle('text-green-700', showManage);
            showAddBtn.classList.toggle('hover:bg-green-50', showManage);
            showManageBtn.classList.toggle('bg-green-600', showManage);
            showManageBtn.classList.toggle('text-white', showManage);
            showManageBtn.classList.toggle('hover:bg-green-700', showManage);
            showManageBtn.classList.toggle('border', !showManage);
            showManageBtn.classList.toggle('border-green-300', !showManage);
            showManageBtn.classList.toggle('bg-white', !showManage);
            showManageBtn.classList.toggle('text-green-700', !showManage);
            showManageBtn.classList.toggle('hover:bg-green-50', !showManage);
            showAddBtn.setAttribute('aria-pressed', String(!showManage));
            showManageBtn.setAttribute('aria-pressed', String(showManage));

            const url = new URL(window.location.href);
            url.searchParams.set('section', section);
            window.history.replaceState({}, '', url);
        }

        showAddBtn.addEventListener('click', () => selectCatalogSection('add'));
        showManageBtn.addEventListener('click', () => selectCatalogSection('manage'));

        function filterCatalogRows(inputId, collection) {
            const filterInput = document.getElementById(inputId);
            const rows = Array.from(document.querySelectorAll(`[data-catalog-filter-row="${collection}"]`));
            const noResultsRow = document.querySelector(`[data-catalog-no-results="${collection}"]`);
            const countBadge = document.querySelector(`[data-catalog-count="${collection}"]`);

            filterInput.addEventListener('input', () => {
                const query = filterInput.value.trim().toLowerCase();
                let visibleCount = 0;

                rows.forEach((row) => {
                    const fieldValues = Array.from(row.querySelectorAll('td:not(:last-child) input, td:not(:last-child) select'))
                        .map((field) => field instanceof HTMLSelectElement
                            ? field.selectedOptions[0]?.textContent || ''
                            : field.value)
                        .join(' ')
                        .toLowerCase();
                    const matches = fieldValues.includes(query);

                    row.hidden = !matches;
                    if (matches) {
                        visibleCount += 1;
                    }
                });

                noResultsRow.hidden = visibleCount > 0 || rows.length === 0;
                countBadge.textContent = query ? `${visibleCount} matching` : `${rows.length} total`;
            });
        }

        filterCatalogRows('courseFilter', 'courses');
        filterCatalogRows('classFilter', 'classes');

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

        document.querySelectorAll('form[data-delete-type][data-delete-name]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                pendingDeleteForm = form;
                deleteTrigger = form.querySelector('button[type="submit"]');
                const itemName = `"${form.dataset.deleteName}"`;
                deleteConfirmMessage.textContent = form.dataset.deleteType === 'course'
                    ? `Delete course ${itemName} and remove it from any teacher profiles that list it?`
                    : `Delete class ${itemName}?`;
                deleteConfirmModal.classList.remove('hidden');
                deleteConfirmModal.classList.add('flex');
                cancelDeleteButton.focus();
            });
        });

        cancelDeleteButton.addEventListener('click', closeDeleteConfirmModal);
        confirmDeleteButton.addEventListener('click', () => {
            const form = pendingDeleteForm;
            if (form) {
                form.submit();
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

        document.querySelectorAll('[data-catalog-edit-button]').forEach((editButton) => {
            const rowId = editButton.dataset.catalogEditButton;
            const saveButton = document.querySelector(`[data-catalog-save-button="${rowId}"]`);
            const cancelButton = document.querySelector(`[data-catalog-cancel-button="${rowId}"]`);
            const fields = document.querySelectorAll(`[data-catalog-edit="${rowId}"]`);

            editButton.addEventListener('click', () => {
                fields.forEach((field) => {
                    field.dataset.originalValue = field.value;
                    field.disabled = false;
                });
                editButton.hidden = true;
                saveButton.hidden = false;
                cancelButton.hidden = false;
            });

            cancelButton.addEventListener('click', () => {
                fields.forEach((field) => {
                    field.value = field.dataset.originalValue;
                    field.disabled = true;
                });
                editButton.hidden = false;
                saveButton.hidden = true;
                cancelButton.hidden = true;
            });
        });
    </script>
</body>
</html>
