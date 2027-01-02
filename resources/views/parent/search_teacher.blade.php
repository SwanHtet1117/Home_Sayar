<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomeSayar | Search Teachers</title>
    <link rel="icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    @include('partials.navigation')
    <main class="min-h-screen bg-gradient-to-br from-green-50 via-emerald-50 to-teal-50 p-4 md:p-8">
        <div class="mx-auto max-w-6xl">
            <section class="mb-8 rounded-2xl border border-gray-100 bg-white p-6 shadow-lg md:p-8">
                <h1 class="mb-6 flex items-center text-xl font-bold text-gray-800">
                    <svg class="mr-2 h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    ဆရာအမြန်ရှာဖွေရန်
                </h1>

                <form action="{{ route('parent.search_teacher') }}" method="GET" class="space-y-4">
                    <label class="sr-only" for="teacher-search">Search teachers</label>
                    <input
                        id="teacher-search"
                        type="search"
                        name="q"
                        value="{{ $filters['q'] ?? '' }}"
                        maxlength="100"
                        placeholder="ဆရာအမည်၊ ဘွဲ့၊ တက္ကသိုလ် သို့မဟုတ် Teacher code ဖြင့် ရှာဖွေပါ"
                        class="w-full rounded-lg border border-green-300 bg-white px-4 py-3 text-sm shadow-sm transition hover:border-green-400 focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500"
                    >

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                        <label class="sr-only" for="subject">Subject</label>
                        <select id="subject" name="subject" class="w-full rounded-lg border border-green-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500">
                            <option value="">ဘာသာရပ်အားလုံး</option>
                            @foreach ($subjects->groupBy('category_name') as $category => $categorySubjects)
                                <optgroup label="{{ $category }}">
                                    @foreach ($categorySubjects as $subject)
                                        <option value="{{ $subject->slug }}" @selected(($filters['subject'] ?? '') === $subject->slug)>{{ $subject->name }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>

                        <label class="sr-only" for="city">City</label>
                        <select id="city" name="city" class="w-full rounded-lg border border-green-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500">
                            <option value="">မြို့အားလုံး</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city->id }}" @selected((string) ($filters['city'] ?? '') === (string) $city->id)>{{ $city->name }}</option>
                            @endforeach
                        </select>

                        <label class="sr-only" for="township">Township</label>
                        <select id="township" name="township" class="w-full rounded-lg border border-green-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500">
                            <option value="">မြို့နယ်အားလုံး</option>
                            @foreach ($townships as $township)
                                <option value="{{ $township->id }}" data-city-id="{{ $township->city_id }}" @selected((string) ($filters['township'] ?? '') === (string) $township->id)>{{ $township->name }}</option>
                            @endforeach
                        </select>

                        <label class="sr-only" for="mode">Teaching mode</label>
                        <select id="mode" name="mode" class="w-full rounded-lg border border-green-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500">
                            <option value="">သင်ကြားမှုပုံစံ အားလုံး</option>
                            <option value="onsite" @selected(($filters['mode'] ?? '') === 'onsite')>အိမ်တိုင်ရာရောက်</option>
                            <option value="online" @selected(($filters['mode'] ?? '') === 'online')>Online Class</option>
                        </select>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <button type="submit" class="rounded-lg bg-green-600 px-6 py-3 font-semibold text-white shadow transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                            ရှာဖွေရန်
                        </button>
                        <a href="{{ route('parent.search_teacher') }}" class="rounded-lg border border-gray-300 bg-white px-6 py-3 font-semibold text-gray-700 transition hover:bg-gray-50">
                            ပြန်လည်သတ်မှတ်ရန်
                        </a>
                    </div>
                </form>
            </section>

            <div class="mb-4 text-sm text-emerald-600" role="status">
                ဆရာ ( {{ $teachers->total() }} ) ဦး တွေ့ရှိသည်
            </div>

            @if ($teachers->isNotEmpty())
                <section class="grid grid-cols-1 gap-6 md:grid-cols-2" aria-label="Teacher search results">
                    @foreach ($teachers as $teacher)
                        @php
                            $teacherSubjects = collect($teacher->preferred_subject_ids ?? [])
                                ->map(fn ($id) => $subjectNames->get((int) $id))
                                ->filter();
                            $teacherClasses = collect($teacher->preferred_class_ids ?? [])
                                ->map(fn ($id) => $classNames->get((int) $id))
                                ->filter();
                            $otherSubjects = collect(preg_split('/[,၊，、\r\n]+/u', $teacher->other_subjects ?? ''))
                                ->map(fn ($subject) => trim($subject))
                                ->filter();
                            $teachingTownships = collect($teacher->preferred_township_ids ?? [])
                                ->map(fn ($id) => $townshipNames->get((int) $id))
                                ->filter();
                        @endphp
                        <article class="flex flex-col justify-between rounded-2xl border border-gray-100 bg-white p-6 shadow-md transition hover:shadow-lg">
                            <div>
                                <div class="flex items-start gap-4">
                                    <div class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-full bg-green-100 text-lg font-bold text-green-700 shadow-sm">
                                        @if ($teacher->profile_photo)
                                            <img src="{{ asset('storage/' . ltrim($teacher->profile_photo, '/')) }}" alt="{{ $teacher->name }} profile photo" class="h-full w-full object-cover">
                                        @else
                                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <h2 class="font-bold text-emerald-900">{{ $teacher->name }}</h2>
                                        <p class="text-xs font-medium text-emerald-700">Teacher code: {{ $teacher->teacher_code }}</p>
                                        <span class="mt-1 inline-flex rounded bg-green-100 px-2 py-0.5 text-xs font-medium text-green-800">✓ Verified Tutor</span>
                                        @if ($teacher->university_school || $teacher->degree)
                                            <p class="mt-2 text-sm text-emerald-700">{{ collect([$teacher->university_school, $teacher->degree])->filter()->join(' · ') }}</p>
                                        @endif
                                        @if ($teacher->gender)
                                            <p class="text-sm text-emerald-700">{{ $teacher->gender === 'female' ? 'ဆရာမ (Female)' : 'ဆရာ (Male)' }}</p>
                                        @endif
                                        <div class="mt-2 flex items-center gap-1" aria-label="{{ $teacher->ratings_count ? 'Average rating '.number_format((float) $teacher->ratings_avg_rating, 1).' out of 5 from '.$teacher->ratings_count.' ratings' : 'No ratings yet' }}">
                                            @if ($teacher->ratings_count)
                                                @for ($star = 1; $star <= 5; $star++)
                                                    <span class="{{ $star <= round((float) $teacher->ratings_avg_rating) ? 'text-yellow-500' : 'text-gray-400' }}" aria-hidden="true">★</span>
                                                @endfor
                                                <span class="ml-1 text-sm font-semibold text-gray-700">{{ number_format((float) $teacher->ratings_avg_rating, 1) }}/5</span>
                                                <span class="text-xs text-gray-500">({{ $teacher->ratings_count }} {{ $teacher->ratings_count === 1 ? 'rating' : 'ratings' }})</span>
                                            @else
                                                <span class="text-sm text-gray-500">☆☆☆☆☆ No ratings yet</span>
                                            @endif
                                            <a href="{{ route('parent.teacher.rating', ['teacher_profile_id' => $teacher->id]) }}" class="ml-2 whitespace-nowrap text-sm font-semibold text-green-700 underline hover:text-green-900">
                                                Rate this teacher
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-5 space-y-2">
                                    <p class="text-sm text-emerald-700">
                                        <span class="font-semibold">သင်ကြားသည့်ဘာသာရပ်များ - </span>
                                        {{ $teacherSubjects->join('၊ ') ?: 'မဖော်ပြထားပါ' }}
                                    </p>
                                    @if ($otherSubjects->isNotEmpty())
                                        <p class="text-sm text-emerald-700">
                                            <span class="font-semibold">အခြားသင်ကြားနိုင်သည့်ဘာသာရပ်များ - </span>
                                            {{ $otherSubjects->join('၊ ') }}
                                        </p>
                                    @endif
                                    @if ($teacherClasses->isNotEmpty())
                                        <p class="text-sm text-emerald-900"><span class="font-semibold">သင်ကြားနိုင်သည့် အတန်းများ - </span> {{ $teacherClasses->join('၊ ') }}</p>
                                    @endif
                                    <p class="text-sm text-emerald-700">
                                        <span class="font-semibold">သင်ကြားနိုင်သည့် နေရာ - </span>
                                        {{ $teachingTownships->join('၊ ') ?: collect([$teacher->township?->name, $teacher->city?->name])->filter()->join('၊ ') ?: 'မဖော်ပြထားပါ' }}
                                    </p>
                                    <p class="text-sm text-emerald-700"><span class="font-semibold">သင်ကြားမှု ပုံစံ - </span>
                                        @if (! empty($teacher->teaching_modes))
                                            {{ collect($teacher->teaching_modes)->map(fn ($mode) => $mode === 'onsite' ? 'အိမ်တိုင်ရာရောက်' : 'Online')->join(' နှင့် ') }}
                                        @endif
                                    </p>
                                    <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 transition duration-200 hover:border-emerald-300 hover:shadow-sm">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <h3 class="text-sm font-bold text-emerald-900">Monthly training fees</h3>
                                            <div class="flex items-center gap-2">
                                                <span class="rounded-full bg-white px-2.5 py-1 text-xs font-semibold text-emerald-800">Negotiable by request</span>
                                                <button type="button" data-fee-toggle aria-controls="monthly-fees-{{ $teacher->id }}" aria-expanded="false" aria-label="Show monthly training fees" class="rounded-lg border border-emerald-200 bg-green-100 hover:bg-green-200 px-3 py-1 text-xs font-semibold text-emerald-800 transition focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                                    <span data-fee-toggle-label>Show fees</span>
                                                </button>
                                            </div>
                                        </div>
                                        <div id="monthly-fees-{{ $teacher->id }}" class="hidden">
                                            @if ($teacher->display_training_fee_rates->isNotEmpty())
                                                <ul class="mt-3 space-y-2">
                                                    @foreach ($teacher->display_training_fee_rates as $feeRate)
                                                        <li class="rounded-lg border border-emerald-100 bg-white px-3 py-2 text-sm text-gray-700 transition duration-200 hover:-translate-y-0.5 hover:border-emerald-300 hover:bg-green-50 hover:shadow-md">
                                                            <p class="font-semibold text-gray-900">{{ $feeRate->subject->name }} · {{ $feeRate->schoolClass->name }}</p>
                                                            <p class="mt-0.5 text-xs text-gray-600">
                                                                {{ $feeRate->teaching_mode ? ucfirst($feeRate->teaching_mode) : 'All modes' }} ·
                                                                {{ number_format((float) $feeRate->hours_per_day, 2) }} hr/day ·
                                                                {{ $feeRate->student_count }} {{ Str::plural('student', $feeRate->student_count) }}
                                                            </p>
                                                            <p class="mt-1 font-semibold text-emerald-800">
                                                                {{ number_format((float) $feeRate->monthly_fee, 2) }} MMK/month
                                                                <span class="ml-1 text-xs font-medium text-gray-500">
                                                                    · {{ match ($feeRate->rate_type) {
                                                                        'admin_override' => 'Admin-set teacher rate',
                                                                        'default' => $feeRate->teacher_level ? 'Admin default · '.$feeRate->teacher_level->name : 'Admin default',
                                                                        default => 'Teacher rate',
                                                                    } }}
                                                                </span>
                                                            </p>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                <p class="mt-2 text-sm text-gray-700">The monthly amount is negotiated for each request based on subject, class, teaching mode, hours, and student count.</p>
                                            @endif
                                            <p class="mt-2 text-xs text-gray-600">The admin can help negotiate and confirm the final fee after you submit a request.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-6 border-t border-gray-100 pt-4">
                                <a href="{{ route('parent.teacher_request', ['requested_teacher_profile_id' => $teacher->id, 'subject' => $filters['subject'] ?? null, 'mode' => $filters['mode'] ?? null]) }}" class="inline-flex w-full items-center justify-center rounded-lg bg-green-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-green-700">
                                    Request this teacher
                                </a>
                            </div>
                        </article>
                    @endforeach
                </section>

                <div class="mt-8">
                    {{ $teachers->links() }}
                </div>
            @else
                <div class="rounded-2xl border border-gray-100 bg-white px-6 py-12 text-center shadow">
                    <p class="text-lg font-semibold text-gray-800">ရှာဖွေမှုနှင့် ကိုက်ညီသော ဆရာ မတွေ့ပါ။</p>
                    <p class="mt-2 text-sm text-gray-500">စစ်ထုတ်မှုများကို ပြောင်းလဲပြီး ထပ်မံရှာဖွေပါ။</p>
                </div>
            @endif
        </div>
    </main>
    @include('partials.footer')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const citySelect = document.getElementById('city');
            const townshipSelect = document.getElementById('township');
            const townshipOptions = Array.from(townshipSelect.options).slice(1);

            function filterTownships() {
                const cityId = citySelect.value;

                townshipOptions.forEach(function (option) {
                    const isVisible = !cityId || option.dataset.cityId === cityId;
                    option.hidden = !isVisible;
                    option.disabled = !isVisible;
                });

                if (townshipSelect.selectedOptions[0]?.disabled) {
                    townshipSelect.value = '';
                }
            }

            citySelect.addEventListener('change', filterTownships);
            filterTownships();

            document.querySelectorAll('[data-fee-toggle]').forEach(function (button) {
                button.addEventListener('click', function () {
                    const content = document.getElementById(button.getAttribute('aria-controls'));
                    const isExpanded = button.getAttribute('aria-expanded') === 'true';

                    button.setAttribute('aria-expanded', String(!isExpanded));
                    button.setAttribute('aria-label', isExpanded ? 'Show monthly training fees' : 'Minimize monthly training fees');
                    button.querySelector('[data-fee-toggle-label]').textContent = isExpanded ? 'Show fees' : 'Minimize';
                    content.classList.toggle('hidden', isExpanded);
                });
            });
        });
    </script>
</body>
</html>
