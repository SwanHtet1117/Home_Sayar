<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $preferredTeacher ? 'HomeSayar | Request '.$preferredTeacher : 'HomeSayar | Teacher Request Post' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    @include('partials.navigation')
    <div class="min-h-screen bg-gradient-to-br from-green-50 via-emerald-50 to-teal-50 py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center">
                    <svg class="w-8 h-8 mr-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.5-9.5a2.5 2.5 0 113.536 3.536L11 15l-4 1 1-4 8.5-8.5z"></path>
                    </svg>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 mb-3">
                            ဆရာ တောင်းဆိုမှု{{ $preferredTeacher ? ' - '.$preferredTeacher : '' }}
                        </h2>
                        <p class="text-sm text-gray-500">မိဘများ သင်ကြားရေးလိုအပ်ချက်ကို တောင်းဆိုရန်</p>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-100">
                <div class="bg-gradient-to-r from-green-500 to-emerald-600 px-6 py-4">
                    <h3 class="text-xl font-bold text-white">သင်တန်းလိုအပ်ချက် အချက်အလက်များ</h3>
                </div>

                <div class="p-6">
                    @php($editingRequest = $teacherRequest ?? null)
                    @if (session('success'))
                        <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ $editingRequest ? route('parent.teacher_requests.update', $editingRequest) : route('parent.teacher_request.store') }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @unless ($editingRequest)
                            <input type="hidden" name="requested_teacher_profile_id" value="{{ old('requested_teacher_profile_id', $requestedTeacherProfileId ?? '') }}">
                        @endunless
                        <div class="bg-gray-50 rounded-xl p-4">
                            <label class="block text-sm font-semibold text-gray-700 mb-3">အခြေခံအချက်အလက်များ</label>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">ဘာသာရပ်</label>
                                            <select name="subject" required class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 focus:border-green-500 focus:border-transparent transition-all duration-200 hover:border-green-400 shadow-sm">
                                                <option value="">ဘာသာရပ်ရွေးချယ်ပါ</option>
                                                @foreach ($subjects->groupBy('category_name') as $category => $categorySubjects)
                                                    <optgroup label="{{ $category }}">
                                                        @foreach ($categorySubjects as $subject)
                                                            <option value="{{ $subject->slug }}" @selected(old('subject', $editingRequest?->subject ?? $requestSubject ?? null) === $subject->slug)>{{ $subject->name }}</option>
                                                        @endforeach
                                                    </optgroup>
                                                @endforeach
                                            </select>
                                            @error('subject') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">ကျောင်းသား/အတန်းအဆင့်</label>
                                    <select name="class" required class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 focus:border-green-500 focus:border-transparent transition-all duration-200 hover:border-green-400 shadow-sm">
                                                <option value="">အတန်းရွေးချယ်ပါ</option>
                                                @foreach ($classes->groupBy('group_name') as $group => $groupClasses)
                                                    <optgroup label="{{ $group }}">
                                                        @foreach ($groupClasses as $schoolClass)
                                                            <option value="{{ $schoolClass->slug }}" @selected(old('class', $editingRequest?->class) === $schoolClass->slug)>{{ $schoolClass->name }}</option>
                                                        @endforeach
                                                    </optgroup>
                                                @endforeach
                                            </select>
                                    @error('class') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-600 mb-2">သင်ကြားပေးရမည့်သူ</label>
                                    <div class="flex space-x-6">
                                        <label class="inline-flex items-center">
                                        <input type="radio" name="gender" value="male" @checked(old('gender', $editingRequest?->gender) === 'male') required class="h-4 w-4 rounded-full text-green-600 focus:ring-green-500 cursor-pointer">
                                        <span class="ml-2 text-sm text-gray-700 cursor-pointer hover:text-green-600 transition-colors">ကျောင်းသား (Male)</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                        <input type="radio" name="gender" value="female" @checked(old('gender', $editingRequest?->gender) === 'female') class="h-4 w-4 rounded-full text-green-600 focus:ring-green-500 cursor-pointer">
                                        <span class="ml-2 text-sm text-gray-700 cursor-pointer hover:text-green-600 transition-colors">ကျောင်းသူ (Female)</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                        <input type="radio" name="gender" value="other" @checked(old('gender', $editingRequest?->gender) === 'other') class="h-4 w-4 rounded-full text-green-600 focus:ring-green-500 cursor-pointer">
                                        <span class="ml-2 text-sm text-gray-700 cursor-pointer hover:text-green-600 transition-colors">အခြား(Other)</span>
                                        </label>
                                    </div>
                                    @error('gender') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">သင်ကြားမည့် ကျောင်းသားအရေအတွက်</label>
                                    <input type="number" name="student_count" value="{{ old('student_count', $editingRequest?->student_count ?? 1) }}" min="1" max="100" required placeholder="1" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 focus:border-green-500 focus:border-transparent transition-all duration-200 hover:border-green-400 shadow-sm">
                                    @error('student_count') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">လိုအပ်သော သင်ကြားပုံစံ</label>
                                    <select name="teaching_mode" required class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 focus:border-green-500 focus:border-transparent transition-all duration-200 hover:border-green-400 shadow-sm">
                                        <option value="">သင်ကြားမှုပုံစံ ရွေးချယ်ပါ</option>
                                        <option value="onsite" @selected(old('teaching_mode', $editingRequest?->teaching_mode ?? $requestMode ?? null) === 'onsite')>အိမ်တိုင်ရာရောက်</option>
                                        <option value="online" @selected(old('teaching_mode', $editingRequest?->teaching_mode ?? $requestMode ?? null) === 'online')>Online Class</option>
                                    </select>
                                    @error('teaching_mode') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">လိုအပ်သော မြို့</label>
                                    <select id="request-city" name="city_id" required class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 focus:border-green-500 focus:border-transparent transition-all duration-200 hover:border-green-400 shadow-sm">
                                        <option value="">မြို့ရွေးချယ်ပါ</option>
                                        @foreach ($cities as $city)
                                            <option value="{{ $city->id }}" @selected((string) old('city_id', $editingRequest?->city_id) === (string) $city->id)>{{ $city->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('city_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">လိုအပ်သော မြို့နယ်</label>
                                    <select id="request-township" name="township_id" disabled required class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 focus:border-green-500 focus:border-transparent transition-all duration-200 hover:border-green-400 shadow-sm">
                                        <option value="">မြို့နယ်ရွေးချယ်ပါ</option>
                                        @foreach ($townships as $township)
                                            <option value="{{ $township->id }}" data-city-id="{{ $township->city_id }}" @selected((string) old('township_id', $editingRequest?->township_id) === (string) $township->id)>{{ $township->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('township_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 rounded-xl p-4">
                            <label class="block text-sm font-semibold text-gray-700 mb-3">ဆက်သွယ်ရန် အချက်အလက်များ</label>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">အမည်</label>
                                    <input type="text" name="name" value="{{ old('name', $editingRequest?->name ?? auth()->user()->parentProfile->name ?? auth()->user()->name ?? '') }}" required placeholder="မိဘအမည်" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 focus:border-green-500 focus:border-transparent transition-all duration-200 hover:border-green-400 shadow-sm">
                                    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">ဖုန်းနံပါတ်</label>
                                    <input type="tel" name="phone" value="{{ old('phone', $editingRequest?->phone ?? auth()->user()->parentProfile->phone ?? '') }}" required placeholder="09-xxxxxxxxx" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 focus:border-green-500 focus:border-transparent transition-all duration-200 hover:border-green-400 shadow-sm">
                                    @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Email</label>
                                    <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" readonly class="w-full px-4 py-3 rounded-lg border border-green-300 bg-gray-100 text-gray-700 cursor-not-allowed focus:outline-none shadow-sm">
                                    @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-600 mb-1">နေရပ်လိပ်စာ</label>
                                    <textarea name="address" rows="2" required placeholder="နေရပ်လိပ်စာ/သင်ကြားမည့်နေရာ" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 focus:border-green-500 focus:border-transparent transition-all duration-200 hover:border-green-400 shadow-sm resize-none">{{ old('address', $editingRequest?->address ?? auth()->user()->parentProfile->address ?? '') }}</textarea>
                                    @error('address') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 rounded-xl p-4">
                            <label class="block text-sm font-semibold text-gray-700 mb-3">လိုအပ်ချက်နှင့် အကြောင်းအရာ</label>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">ကြိုက်နှစ်သက်သော ဆရာ/ဆရာမအမျိုးအစား</label>
                                    <input type="text" name="preferred_teacher" value="{{ old('preferred_teacher', $editingRequest?->preferred_teacher) }}" placeholder="ဥပမာ - အတွေ့အကြုံရှိ ဆရာမ" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 focus:border-green-500 focus:border-transparent transition-all duration-200 hover:border-green-400 shadow-sm">
                                    @error('preferred_teacher') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">တစ်နေ့သင်ကြားချိန် (နာရီ)</label>
                                    <input type="number" name="hours_per_day" min="0.25" max="16" step="0.25" value="{{ old('hours_per_day', $editingRequest?->hours_per_day ?? 1) }}" required class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 focus:border-green-500 focus:border-transparent transition-all duration-200 hover:border-green-400 shadow-sm">
                                    @error('hours_per_day') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">လစဉ် သင်တန်းကြေး အဆိုပြုချက် (ကျပ်)</label>
                                    <input type="number" name="parent_proposed_monthly_fee" min="0.01" step="0.01" value="{{ old('parent_proposed_monthly_fee', $editingRequest?->parent_proposed_monthly_fee) }}" placeholder="အဆိုပြုချက်မရှိပါက အလွတ်ထားပါ" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 focus:border-green-500 focus:border-transparent transition-all duration-200 hover:border-green-400 shadow-sm">
                                    @error('parent_proposed_monthly_fee') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                    <p class="mt-1 text-xs text-gray-500">The final fee can be negotiated with the teacher by an admin.</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">သင်တန်းကြေး/လစာ အခြားခန့်မှန်းချက်</label>
                                    <input type="text" name="budget" value="{{ old('budget', $editingRequest?->budget) }}" placeholder="ဥပမာ - ၁ လ ၁၅၀,၀၀၀ ကျပ်" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 focus:border-green-500 focus:border-transparent transition-all duration-200 hover:border-green-400 shadow-sm">
                                    @error('budget') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">သင်ကြားပေးရမည့် ရက်</label>
                                    <input type="text" name="teaching_days" value="{{ old('teaching_days', $editingRequest?->teaching_days) }}" required placeholder="ဥပမာ - Monday, Tuesday and Friday" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 focus:border-green-500 focus:border-transparent transition-all duration-200 hover:border-green-400 shadow-sm">
                                    @error('teaching_days') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">သင်ကြားပေးရမည့် အချိန်</label>
                                    <input type="text" name="teaching_time" value="{{ old('teaching_time', $editingRequest?->teaching_time) }}" required placeholder="ဥပမာ - ညနေ ၅ နာရီမှ ၇ နာရီထိ" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 focus:border-green-500 focus:border-transparent transition-all duration-200 hover:border-green-400 shadow-sm">
                                    @error('teaching_time') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-600 mb-1">အရေးကြီးသော မှတ်ချက်များ</label>
                                    <textarea name="notes" rows="4" placeholder="သင်ကြားမှုလိုအပ်ချက်၊ စာကြည့်ပုံ၊ အားလပ်ချိန် စသည်တို့ကို ရေးပါ" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 focus:border-green-500 focus:border-transparent transition-all duration-200 hover:border-green-400 shadow-sm resize-none">{{ old('notes', $editingRequest?->notes) }}</textarea>
                                    @error('notes') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 rounded-xl p-4">
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Addition Note ပူးတွဲဖိုင်</label>
                            <div class="border-2 border-dashed border-green-300 rounded-lg p-4 hover:border-green-500 transition-colors">
                                <input type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100 transition-colors">
                                @error('attachment') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                <p class="text-xs text-gray-400 mt-2">အကယ်၍ ရှိလျှင် စာရွက်စာတမ်း / ဓာတ်ပုံတင်နိုင်ပါသည်</p>
                            </div>
                        </div>

                        <div class="flex justify-end space-x-4">
                            <a href="{{ route('parent.dashboard') }}" class="px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold rounded-lg transition-all duration-200">
                                Cancel
                            </a>
                            <button type="submit" class="px-8 py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg transition-all duration-200 transform hover:scale-[1.02] shadow-md hover:shadow-lg">
                                {{ $editingRequest ? 'Update and resubmit' : 'Post' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @include('partials.footer')
    <script>
        const requestCity = document.getElementById('request-city');
        const requestTownship = document.getElementById('request-township');
        const requestTownshipOptions = Array.from(requestTownship.options).slice(1);

        function filterTownships(cityId) {
            requestTownship.disabled = !cityId;
            requestTownshipOptions.forEach(function (option) {
                const matchesCity = option.dataset.cityId === cityId;
                option.hidden = !matchesCity;
                option.disabled = !matchesCity;
            });
        }

        if (requestCity.value) {
            filterTownships(requestCity.value);
            requestTownship.disabled = false;
        }

        requestCity.addEventListener('change', function () {
            filterTownships(this.value);
            requestTownship.value = '';
        });
    </script>
</body>
</html>
