<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomeSayar | Rate a Teacher</title>
    <link rel="icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    @include('partials.navigation')
    <main class="min-h-screen bg-gradient-to-br from-green-50 via-emerald-50 to-teal-50 px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl">
            <header class="mb-6 flex items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">ဆရာကို Rating ပေးရန်</h1>
                    <p class="mt-1 text-sm text-gray-500">ဆရာတစ်ဦးစီအတွက် rating တစ်ခု ပေးနိုင်ပြီး နောက်ပိုင်း ပြင်ဆင်နိုင်ပါသည်။</p>
                </div>
                <a href="{{ route('parent.dashboard') }}" class="rounded-lg border border-green-300 bg-green-50 px-4 py-2 text-sm font-semibold text-green-700 transition hover:bg-green-100">
                    Parent Dashboard
                </a>
            </header>

            @if (session('success'))
                <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if ($teachers->isEmpty())
                <div class="rounded-2xl border border-gray-100 bg-white px-6 py-12 text-center shadow">
                    <p class="font-semibold text-gray-800">Rating ပေးနိုင်သော အတည်ပြုပြီး ဆရာ မရှိသေးပါ။</p>
                </div>
            @else
                @php
                    $selectedTeacherId = (string) old('teacher_profile_id', request('teacher_profile_id', $ratings->keys()->first() ?? ''));
                    $selectedRating = old('rating', $ratings->get((int) $selectedTeacherId)?->rating);
                    $selectedFeedback = old('feedback', $ratings->get((int) $selectedTeacherId)?->feedback ?? '');
                @endphp
                <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-xl">
                    <div class="bg-gradient-to-r from-green-600 to-emerald-600 px-6 py-4">
                        <h2 class="text-xl font-bold text-white">ဆရာ၏ စွမ်းဆောင်မှုကို အကဲဖြတ်ရန်</h2>
                    </div>
                    <form method="POST" action="{{ route('parent.teacher.rating.store') }}" class="space-y-6 p-6">
                        @csrf
                        <div>
                            <label for="teacher_profile_id" class="mb-2 block text-sm font-semibold text-gray-700">ဆရာရွေးပါ</label>
                            <select id="teacher_profile_id" name="teacher_profile_id" required class="w-full rounded-lg border border-green-300 bg-white px-4 py-3 shadow-sm focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500">
                                <option value="">ဆရာရွေးချယ်ပါ</option>
                                @foreach ($teachers as $teacher)
                                    @php $existingRating = $ratings->get($teacher->id); @endphp
                                    <option
                                        value="{{ $teacher->id }}"
                                        data-rating="{{ $existingRating?->rating ?? '' }}"
                                        data-feedback="{{ $existingRating?->feedback ?? '' }}"
                                        @selected($selectedTeacherId === (string) $teacher->id)
                                    >{{ $teacher->name }}{{ $existingRating ? ' ('.$existingRating->rating.'/5)' : '' }}</option>
                                @endforeach
                            </select>
                            @error('teacher_profile_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <fieldset>
                            <legend class="mb-2 text-sm font-semibold text-gray-700">Rating (၁ မှ ၅ အထိ)</legend>
                            <div class="flex flex-wrap gap-3">
                                @foreach (range(1, 5) as $value)
                                    <label class="inline-flex cursor-pointer items-center gap-2 rounded-lg border border-gray-200 px-4 py-3 hover:border-yellow-400 hover:bg-yellow-50">
                                        <input type="radio" name="rating" value="{{ $value }}" @checked((string) $selectedRating === (string) $value) required class="h-4 w-4 text-yellow-500 focus:ring-yellow-400">
                                        <span class="text-lg text-yellow-500" aria-hidden="true">★</span>
                                        <span class="text-sm font-medium text-gray-700">{{ $value }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('rating') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </fieldset>

                        <div>
                            <label for="feedback" class="mb-2 block text-sm font-semibold text-gray-700">အကြံပြုချက် (ရွေးချယ်နိုင်သည်)</label>
                            <textarea id="feedback" name="feedback" rows="4" maxlength="2000" placeholder="ဆရာ၏ သင်ကြားမှုအကြောင်း အကြံပြုချက်ရေးပါ" class="w-full resize-y rounded-lg border border-green-300 bg-white px-4 py-3 shadow-sm focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500">{{ $selectedFeedback }}</textarea>
                            @error('feedback') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="rounded-lg bg-green-600 px-8 py-3 font-semibold text-white shadow transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                                Rating သိမ်းဆည်းမည်
                            </button>
                        </div>
                    </form>
                </section>
            @endif
        </div>
    </main>
    @include('partials.footer')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const teacherSelect = document.getElementById('teacher_profile_id');
            const feedback = document.getElementById('feedback');

            if (!teacherSelect || !feedback) {
                return;
            }

            teacherSelect.addEventListener('change', function () {
                const option = this.selectedOptions[0];
                const rating = option?.dataset.rating || '';

                document.querySelectorAll('input[name="rating"]').forEach(function (input) {
                    input.checked = input.value === rating;
                });
                feedback.value = option?.dataset.feedback || '';
            });
        });
    </script>
</body>
</html>
