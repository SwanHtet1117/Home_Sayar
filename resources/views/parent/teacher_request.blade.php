@php
    $preferredTeacher = $preferredTeacher ?? null;
    $editingRequest = $teacherRequest ?? null;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $preferredTeacher ? 'HomeSayar | Request '.$preferredTeacher : 'HomeSayar | Teacher Request Post' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        #request-location-picker {
            height: 20rem;
            position: relative;
            z-index: 0;
        }

        #request-location-picker .leaflet-pane,
        #request-location-picker .leaflet-control,
        #request-location-picker .leaflet-top,
        #request-location-picker .leaflet-bottom {
            z-index: 0 !important;
        }
    </style>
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
                                    <input type="text" name="name" value="{{ old('name', $editingRequest?->name ?? auth()->user()->parentProfile?->name ?? auth()->user()->name ?? '') }}" required placeholder="မိဘအမည်" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 focus:border-green-500 focus:border-transparent transition-all duration-200 hover:border-green-400 shadow-sm">
                                    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">ဖုန်းနံပါတ်</label>
                                    <input type="tel" name="phone" value="{{ old('phone', $editingRequest?->phone ?? auth()->user()->parentProfile?->phone ?? '') }}" required placeholder="09-xxxxxxxxx" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 focus:border-green-500 focus:border-transparent transition-all duration-200 hover:border-green-400 shadow-sm">
                                    @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Email</label>
                                    <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" readonly class="w-full px-4 py-3 rounded-lg border border-green-300 bg-gray-100 text-gray-700 cursor-not-allowed focus:outline-none shadow-sm">
                                    @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-600 mb-1">နေရပ်လိပ်စာ</label>
                                    <textarea name="address" rows="2" required placeholder="နေရပ်လိပ်စာ/သင်ကြားမည့်နေရာ" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 focus:border-green-500 focus:border-transparent transition-all duration-200 hover:border-green-400 shadow-sm resize-none">{{ old('address', $editingRequest?->address ?? auth()->user()->parentProfile?->address ?? '') }}</textarea>
                                    @error('address') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div class="md:col-span-2 rounded-lg border border-green-200 bg-white p-4">
                                    <p class="text-sm font-semibold text-gray-700">Applicant GPS location</p>
                                    <p class="mt-1 text-xs text-gray-500">Defaults to your saved parent-profile location when available. Edit the coordinates or use your device's current location. This location will be shared with the teacher for this request.</p>
                                    <div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                        <div>
                                            <label for="request-latitude" class="block text-sm font-medium text-gray-600 mb-1">Latitude</label>
                                            <input id="request-latitude" type="number" name="latitude" min="-90" max="90" step="0.0000001" value="{{ old('latitude', $editingRequest?->latitude ?? auth()->user()->parentProfile?->latitude) }}" placeholder="e.g. 16.8409000" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 focus:border-green-500 transition hover:border-green-400 shadow-sm">
                                        </div>
                                        <div>
                                            <label for="request-longitude" class="block text-sm font-medium text-gray-600 mb-1">Longitude</label>
                                            <input id="request-longitude" type="number" name="longitude" min="-180" max="180" step="0.0000001" value="{{ old('longitude', $editingRequest?->longitude ?? auth()->user()->parentProfile?->longitude) }}" placeholder="e.g. 96.1735000" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 focus:border-green-500 transition hover:border-green-400 shadow-sm">
                                        </div>
                                    </div>
                                    @error('latitude') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                    @error('longitude') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                    <p id="request-location-status" class="mt-2 text-sm text-gray-600" role="status">No GPS location attached.</p>
                                    <div class="mt-3 flex flex-wrap items-center gap-3">
                                        @if (auth()->user()->parentProfile?->latitude !== null && auth()->user()->parentProfile?->longitude !== null)
                                            <button id="use-parent-location" type="button" data-latitude="{{ auth()->user()->parentProfile->latitude }}" data-longitude="{{ auth()->user()->parentProfile->longitude }}" class="rounded-lg border border-blue-300 bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700 transition hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-500">Use saved parent location</button>
                                        @endif
                                        <button id="use-request-location" type="button" class="rounded-lg border border-green-300 bg-green-50 px-4 py-2 text-sm font-semibold text-green-700 transition hover:bg-green-100 focus:outline-none focus:ring-2 focus:ring-green-500">Use my current location</button>
                                        <button id="clear-request-location" type="button" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-green-500">Remove location</button>
                                    </div>
                                    <p class="mt-4 text-sm font-medium text-gray-700">Choose the request location on the map</p>
                                    <div id="request-location-picker" class="mt-2 w-full rounded-lg border border-green-300 bg-gray-100"></div>
                                    <p class="mt-2 text-xs text-gray-500">Click the map or drag the marker to select the location. The coordinates above will update together.</p>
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
                                {{ $editingRequest ? ($editingRequest->status === 'approved' && $editingRequest->selected_teacher_profile_id ? 'Update and resubmit' : 'Save changes') : 'Post' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @include('partials.footer')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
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

        const requestLatitude = document.getElementById('request-latitude');
        const requestLongitude = document.getElementById('request-longitude');
        const requestLocationStatus = document.getElementById('request-location-status');
        const useRequestLocationButton = document.getElementById('use-request-location');
        const useParentLocationButton = document.getElementById('use-parent-location');
        const clearRequestLocationButton = document.getElementById('clear-request-location');
        let requestMap;
        let requestMarker;

        function setRequestMapLocation(latitude, longitude, centerMap = true) {
            const point = [Number(latitude), Number(longitude)];
            if (!point.every(Number.isFinite)) {
                return;
            }

            if (!requestMarker) {
                requestMarker = L.marker(point, { draggable: true }).addTo(requestMap);
                requestMarker.on('dragend', function (event) {
                    const location = event.target.getLatLng();
                    updateRequestLocation(
                        location.lat.toFixed(7),
                        location.lng.toFixed(7),
                        'Map location picked for this request.'
                    );
                });
            } else {
                requestMarker.setLatLng(point);
            }

            if (centerMap) {
                requestMap.setView(point, Math.max(requestMap.getZoom(), 15));
            }
        }

        function updateRequestLocation(latitude, longitude, status, centerMap = true) {
            requestLatitude.value = latitude;
            requestLongitude.value = longitude;
            requestLocationStatus.textContent = `${status} (${latitude}, ${longitude}).`;
            setRequestMapLocation(latitude, longitude, centerMap);
        }

        function clearRequestLocation() {
            requestLatitude.value = '';
            requestLongitude.value = '';
            requestLocationStatus.textContent = 'No GPS location attached.';
            if (requestMarker) {
                requestMap.removeLayer(requestMarker);
                requestMarker = null;
            }
        }

        function refreshRequestLocationPreview() {
            const latitudeValue = requestLatitude.value;
            const longitudeValue = requestLongitude.value;
            const latitude = Number(latitudeValue);
            const longitude = Number(longitudeValue);
            if (!requestLatitude.value && !requestLongitude.value) {
                clearRequestLocation();
                return;
            }

            if (!requestLatitude.value || !requestLongitude.value
                || !Number.isFinite(latitude) || latitude < -90 || latitude > 90
                || !Number.isFinite(longitude) || longitude < -180 || longitude > 180) {
                requestLocationStatus.textContent = 'Enter a valid latitude and longitude to attach a GPS location.';
                return;
            }

            updateRequestLocation(latitudeValue, longitudeValue, 'GPS location attached to this request.', false);
        }

        const initialLatitude = Number(requestLatitude.value);
        const initialLongitude = Number(requestLongitude.value);
        const hasInitialLocation = requestLatitude.value && requestLongitude.value
            && Number.isFinite(initialLatitude) && initialLatitude >= -90 && initialLatitude <= 90
            && Number.isFinite(initialLongitude) && initialLongitude >= -180 && initialLongitude <= 180;
        requestMap = L.map('request-location-picker').setView(
            hasInitialLocation ? [initialLatitude, initialLongitude] : [16.825, 96.15],
            hasInitialLocation ? 15 : 10
        );
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
        }).addTo(requestMap);
        requestMap.on('click', function (event) {
            updateRequestLocation(
                event.latlng.lat.toFixed(7),
                event.latlng.lng.toFixed(7),
                'Map location picked for this request.'
            );
        });

        if (requestLatitude.value && requestLongitude.value) {
            updateRequestLocation(requestLatitude.value, requestLongitude.value, 'GPS location attached to this request.');
        } else if (requestLatitude.value || requestLongitude.value) {
            refreshRequestLocationPreview();
        }

        requestLatitude.addEventListener('input', refreshRequestLocationPreview);
        requestLongitude.addEventListener('input', refreshRequestLocationPreview);

        if (useParentLocationButton) {
            useParentLocationButton.addEventListener('click', function () {
                updateRequestLocation(
                    useParentLocationButton.dataset.latitude,
                    useParentLocationButton.dataset.longitude,
                    'Saved parent-profile location attached to this request.'
                );
            });
        }

        useRequestLocationButton.addEventListener('click', function () {
            if (!navigator.geolocation) {
                requestLocationStatus.textContent = 'GPS location is not available in this browser.';
                return;
            }

            useRequestLocationButton.disabled = true;
            clearRequestLocationButton.disabled = true;
            requestLocationStatus.textContent = 'Getting your current location...';
            navigator.geolocation.getCurrentPosition(
                function (position) {
                    updateRequestLocation(
                        position.coords.latitude.toFixed(7),
                        position.coords.longitude.toFixed(7),
                        'Current GPS location attached to this request.'
                    );
                    useRequestLocationButton.disabled = false;
                    clearRequestLocationButton.disabled = false;
                },
                function (error) {
                    const messages = {
                        1: 'Location permission was denied. You can allow access in your browser settings or keep the saved location.',
                        2: 'Your current location could not be determined. You can keep the saved location.',
                        3: 'Getting your current location timed out. Please try again or keep the saved location.',
                    };
                    requestLocationStatus.textContent = messages[error.code] || 'Unable to get your current location. You can keep the saved location.';
                    useRequestLocationButton.disabled = false;
                    clearRequestLocationButton.disabled = false;
                },
                { enableHighAccuracy: true, timeout: 15000, maximumAge: 60000 }
            );
        });

        clearRequestLocationButton.addEventListener('click', clearRequestLocation);
    </script>
</body>
</html>
