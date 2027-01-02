<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomeSayar | Teacher Profile Edit</title>
    <link rel="icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    @include('partials.navigation')
    <div class="min-h-screen bg-gradient-to-br from-green-50 via-emerald-50 to-teal-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-xl p-8 border border-gray-100 mb-5">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center">
                    <svg class="w-8 h-8 mr-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <h2 class="text-xl font-bold text-gray-800">သင်ကြားမှုပရိုဖိုင်း ပြင်ဆင်ရန်</h2>
                </div>
                <a href="{{ route('teacher.profile.detail') }}" class="rounded-lg border border-green-300 bg-green-50 px-4 py-2 text-sm font-semibold text-green-700 transition hover:bg-green-100">
                    Profile Detail
                </a>
            </div>

            @if (session('success'))
                <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800" role="status">
                    {{ session('success') }}
                </div>
            @endif
            @if ($profile?->teacher_code)
                <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    Teacher code: <strong>{{ $profile->teacher_code }}</strong>
                </div>
            @endif

            <form action="{{ route('teacher.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="bg-gray-50 rounded-xl p-4 border border-3">
                    <label class="block text-lg font-semibold text-gray-700 mb-3">ကိုယ်ရေးအချက်အလက်များ</label>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Name အမည်</label>
                            <input type="text" name="name" value="{{ old('name', $profile?->name) }}" placeholder="အမည်ဖြည့်ပါ" required class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 shadow-sm">
                            @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Gender ဆရာ/ဆရာမ</label>
                            <div class="flex space-x-6">
                                <label class="inline-flex items-center">
                                    <input type="radio" name="gender" value="male" @checked(old('gender', $profile?->gender) === 'male') class="h-4 w-4 text-green-600">
                                    <span class="ml-2 text-sm text-gray-700">ဆရာ (Male)</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio" name="gender" value="female" @checked(old('gender', $profile?->gender) === 'female') class="h-4 w-4 text-green-600">
                                    <span class="ml-2 text-sm text-gray-700">ဆရာမ (Female)</span>
                                </label>
                            </div>
                            @error('gender') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Date of Birth မွေးသက္ကရာဇ်</label>
                            <input type="date" name="dob" value="{{ old('dob', $profile?->dob?->format('Y-m-d')) }}" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 shadow-sm">
                            @error('dob') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Nationality နိုင်ငံသား</label>
                            <input type="text" name="nationality" value="{{ old('nationality', $profile?->nationality) }}" placeholder="E.g: Myanmar" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 shadow-sm">
                            @error('nationality') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">NRC/Passport No.</label>
                            <input type="text" name="nrc" value="{{ old('nrc', $profile?->nrc) }}" placeholder="7/PaTaNa(N)777777" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 shadow-sm">
                            @error('nrc') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Phone ဖုန်းနံပါတ်</label>
                            <input type="tel" name="phone" value="{{ old('phone', $profile?->phone) }}" placeholder="09-xxxxxxxxx" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 shadow-sm">
                            @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Email အီးမေးလ်</label>
                            <input type="email" name="email" value="{{ old('email', $profile?->email ?? auth()->user()->email) }}" readonly class="w-full px-4 py-3 rounded-lg border border-green-300 bg-gray-100 text-gray-700 cursor-not-allowed shadow-sm">
                            @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Social Media Link</label>
                            <input type="url" name="social_media_link" value="{{ old('social_media_link', $profile?->social_media_link) }}" placeholder="https://www.facebook.com/example" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 shadow-sm">
                            @error('social_media_link') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Current Address လက်ရှိနေရပ်လိပ်စာ</label>
                            <div class="my-3">
                                <label class="block text-sm font-medium text-gray-600 mb-1">City တိုင်း/ပြည်နယ်</label>
                                <select name="city" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 shadow-sm">
                                    <option value="">Select City</option>
                                    @foreach ($cities as $city)
                                        <option value="{{ $city->id }}" @selected((string) old('city', $profile?->city_id) === (string) $city->id)>{{ $city->name }}</option>
                                    @endforeach
                                </select>
                                @error('city') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div class="my-3">
                                <label class="block text-sm font-medium text-gray-600 mb-1">Township မြို့နယ်</label>
                                <select name="township" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 shadow-sm">
                                    <option value="">Select Township</option>
                                    @foreach ($townships as $township)
                                        <option value="{{ $township->id }}" data-city-id="{{ $township->city_id }}" @selected((string) old('township', $profile?->township_id) === (string) $township->id)>{{ $township->name }}</option>
                                    @endforeach
                                </select>
                                @error('township') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div class="my-3">
                                <label class="block text-sm font-medium text-gray-600 mb-1">Detail Address အသေးစိတ်</label>
                                <input type="text" name="detail_add" value="{{ old('detail_add', $profile?->detail_address) }}" placeholder="အမှတ်(၁၁၆)၊ မြရတနာလမ်း၊ ၂၄ ရပ်ကွက်" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 shadow-sm">
                                @error('detail_add') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-xl p-4 border border-3">
                    <label class="block text-lg font-semibold text-gray-700 mb-3">ပညာရေးဆိုင်ရာ အချက်အလက်များ</label>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Degree အမြင့်ဆုံး ရရှိခဲ့သည့်ဘွဲ့/လက်မှတ်</label>
                            <input type="text" name="degree" value="{{ old('degree', $profile?->degree) }}" placeholder="Master of English" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Graduated Year ရရှိခဲ့သည့်ခုနှစ်</label>
                            <input type="date" name="graduated_year" value="{{ old('graduated_year', $profile?->graduated_at?->format('Y-m-d')) }}" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">University/School တက္ကသိုလ်၊ကျောင်း အမည်</label>
                            <input type="text" name="university_school" value="{{ old('university_school', $profile?->university_school) }}" placeholder="University/School Name" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 shadow-sm">
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-xl p-4 border border-3">
                    <label class="block text-lg font-semibold text-gray-700 mb-3">သင်ကြားမှု အတွေ့အကြုံ</label>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Career Level</label>
                            <input type="text" name="career_level" value="{{ old('career_level', $profile?->career_level) }}" placeholder="Full Time Teacher" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Experience Year</label>
                            <input type="text" name="experience_year" value="{{ old('experience_year', $profile?->experience_year) }}" placeholder="5 Years" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">သင်ကြားမှု နည်းလမ်းများ</label>
                            <textarea name="experience" rows="4" placeholder="သင်ကြားခဲ့သည့် အတွေ့အကြုံများကို ရေးပါ" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 shadow-sm resize-none">{{ old('experience', $profile?->experience) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-xl p-4 border border-3">
                    <label class="block text-lg font-semibold text-gray-700 mb-3">သင်ကြားပေးနိုင်မည့်အချက်များ</label>
                    <div class="bg-green-50 p-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-3">သင်ကြားမည့် ပုံစံ</label>
                        <div class="flex space-x-6">
                            @foreach (['onsite' => 'အိမ်တိုင်ရာရောက် (On-site)', 'online' => 'အွန်လိုင်း (Online Class)'] as $value => $label)
                                <label class="inline-flex items-center">
                                    <input type="checkbox" name="modes[]" value="{{ $value }}" @checked(in_array($value, (array) old('modes', $profile?->teaching_modes ?? []), true)) class="h-5 w-5 rounded text-green-600">
                                    <span class="ml-2 text-sm text-gray-700">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="p-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-3">သင်ကြားနိုင်သည့် အတန်းများ</label>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-2 max-h-64 overflow-y-auto pr-2">
                            @foreach ($classes->groupBy(fn ($class) => $class->group_name ?: 'Other') as $groupName => $groupClasses)
                                <div class="col-span-2 md:col-span-3 mt-2 border-b border-green-200 pb-1 text-xs font-semibold text-green-700">
                                    {{ $groupName }}
                                </div>
                                @foreach ($groupClasses as $class)
                                    <label class="flex items-center p-2 rounded-lg hover:bg-green-50 cursor-pointer">
                                        <input type="checkbox" name="selectedClasses[]" value="{{ $class->id }}" @checked(in_array((string) $class->id, (array) old('selectedClasses', $profile?->preferred_class_ids ?? []), true)) class="h-4 w-4 rounded text-green-600">
                                        <span class="ml-2 text-sm text-gray-700">{{ $class->name }}</span>
                                    </label>
                                @endforeach
                            @endforeach
                        </div>
                    </div>

                    <div class="p-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-3">သင်ကြားနိုင်သည့် မြို့နယ်များ</label>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-2 max-h-64 overflow-y-auto pr-2">
                            @foreach ($townships as $township)
                                <label class="flex items-center p-2 rounded-lg hover:bg-green-50 cursor-pointer">
                                    <input type="checkbox" name="selectedTownships[]" value="{{ $township->id }}" @checked(in_array((string) $township->id, (array) old('selectedTownships', $profile?->preferred_township_ids ?? []), true)) class="h-4 w-4 rounded text-green-600">
                                    <span class="ml-2 text-sm text-gray-700">{{ $township->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="bg-green-50 p-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">အဓိကသင်မည့် ဘာသာရပ်များ</label>
                        <div class="max-h-64 space-y-4 overflow-y-auto pr-2">
                            @foreach ($subjects->groupBy('category_name') as $category => $categorySubjects)
                                <fieldset>
                                    <legend class="mb-1 w-full border-b border-green-200 pb-1 text-sm font-semibold text-emerald-800">{{ $category }}</legend>
                                    <div class="grid grid-cols-2 gap-2 md:grid-cols-3">
                                        @foreach ($categorySubjects as $subject)
                                            <label class="flex items-center rounded-lg p-2 hover:bg-green-50 cursor-pointer">
                                                <input type="checkbox" name="selectedSubjects[]" value="{{ $subject->id }}" @checked(in_array((string) $subject->id, (array) old('selectedSubjects', $profile?->preferred_subject_ids ?? []), true)) class="h-4 w-4 rounded text-green-600">
                                                <span class="ml-2 text-sm text-gray-700">{{ $subject->name }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </fieldset>
                            @endforeach
                        </div>
                        <div class="mt-4">
                            <label for="other_subjects" class="block text-sm font-medium text-gray-700 mb-2">အခြားသင်ကြားနိုင်သည့် ဘာသာရပ်များ (Other Subjects)</label>
                            <input type="text" id="other_subjects" name="other_subjects" value="{{ old('other_subjects', $profile?->other_subjects) }}" maxlength="2000" placeholder="ဥပမာ - Coding, Robotics" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 shadow-sm">
                            @error('other_subjects') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <section class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                        <h3 class="font-semibold text-gray-800">Training fee</h3>
                        <p class="mt-1 text-lg font-bold text-emerald-700">Negotiable</p>
                        <p class="mt-1 text-sm text-gray-600">The fee is agreed for each training request with the parent, with admin assistance to confirm the final amount.</p>
                        <a href="{{ route('teacher.training-fees.index') }}" class="mt-2 inline-flex text-sm font-semibold text-green-700 underline hover:text-green-900">Manage my fee rules</a>
                    </section>
                </div>

                <section class="rounded-xl border border-green-200 bg-green-50 p-4">
                    <h3 class="text-lg font-semibold text-gray-800">Payout account details</h3>
                    <p class="mt-1 text-sm text-gray-600">These details are private and used by admins to process your training-fee payouts.</p>
                    <div class="mt-4 grid gap-4 md:grid-cols-2">
                        <div>
                            <label for="payout_payment_method" class="mb-1 block text-sm font-medium text-gray-700">Preferred payout method</label>
                            <select id="payout_payment_method" name="payout_payment_method" class="w-full rounded-lg border border-green-300 bg-white px-4 py-3 shadow-sm">
                                <option value="">Select a method</option>
                                <option value="kpay" @selected(old('payout_payment_method', $profile?->payout_payment_method) === 'kpay')>KPay</option>
                                <option value="cb_pay" @selected(old('payout_payment_method', $profile?->payout_payment_method) === 'cb_pay')>CB Pay</option>
                                <option value="aya_pay" @selected(old('payout_payment_method', $profile?->payout_payment_method) === 'aya_pay')>AYA Pay</option>
                                <option value="bank_transfer" @selected(old('payout_payment_method', $profile?->payout_payment_method) === 'bank_transfer')>Bank transfer</option>
                                <option value="other" @selected(old('payout_payment_method', $profile?->payout_payment_method) === 'other')>Other</option>
                            </select>
                            @error('payout_payment_method') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="payout_account_name" class="mb-1 block text-sm font-medium text-gray-700">Account holder name</label>
                            <input id="payout_account_name" name="payout_account_name" type="text" maxlength="120" value="{{ old('payout_account_name', $profile?->payout_account_name) }}" class="w-full rounded-lg border border-green-300 bg-white px-4 py-3 shadow-sm">
                            @error('payout_account_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="payout_account_number" class="mb-1 block text-sm font-medium text-gray-700">Account number / phone number</label>
                            <input id="payout_account_number" name="payout_account_number" type="text" maxlength="120" autocomplete="off" value="{{ old('payout_account_number', $profile?->payout_account_number) }}" class="w-full rounded-lg border border-green-300 bg-white px-4 py-3 shadow-sm">
                            @error('payout_account_number') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="payout_bank_name" class="mb-1 block text-sm font-medium text-gray-700">Bank / wallet provider</label>
                            <input id="payout_bank_name" name="payout_bank_name" type="text" maxlength="120" value="{{ old('payout_bank_name', $profile?->payout_bank_name) }}" placeholder="Required for bank transfer or other" class="w-full rounded-lg border border-green-300 bg-white px-4 py-3 shadow-sm">
                            @error('payout_bank_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div class="md:col-span-2">
                            <label for="payout_other_details" class="mb-1 block text-sm font-medium text-gray-700">Additional payout details</label>
                            <textarea id="payout_other_details" name="payout_other_details" rows="2" maxlength="500" class="w-full rounded-lg border border-green-300 bg-white px-4 py-3 shadow-sm">{{ old('payout_other_details', $profile?->payout_other_details) }}</textarea>
                            @error('payout_other_details') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </section>

                <div class="bg-gray-50 rounded-xl p-4 border border-3">
                    <label class="block text-lg font-semibold text-gray-700 mb-3">အထောက်အထားစာရွက်စာတမ်းများ</label>
                    <div class="space-y-4">
                        <div class="border-2 border-dashed border-green-300 rounded-lg p-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">NRC ကတ်ပြား</label>
                            @foreach ($profile?->nrc_file ?? [] as $index => $file)
                                <div class="mb-2 flex items-center gap-3">
                                    <a href="{{ route('teacher.profile.documents.download', 'nrc-'.$index) }}" class="inline-flex text-xs font-medium text-green-700 underline hover:text-green-900">
                                        Download NRC document {{ $index + 1 }}
                                    </a>
                                    <button type="submit" form="delete-teacher-nrc-{{ $index }}" onclick="return confirm('Delete this NRC document?');" class="text-xs font-medium text-red-600 underline hover:text-red-800">Delete</button>
                                </div>
                            @endforeach
                            <input type="file" name="nrc_file[]" accept="image/*,.pdf" multiple class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-green-50 file:text-green-700">
                            @error('nrc_file') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            @foreach ($errors->get('nrc_file.*') as $messages)
                                @foreach ($messages as $message)
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @endforeach
                            @endforeach
                        </div>
                        <div class="border-2 border-dashed border-green-300 rounded-lg p-4">
                            <label for="household_registration_file" class="block text-sm font-medium text-gray-700 mb-2">form-66/အိမ်ထောင်စုစာရင်း (Household Registration)</label>
                            @foreach ($profile?->household_registration_file ?? [] as $index => $file)
                                <div class="mb-2 flex items-center gap-3">
                                    <a href="{{ route('teacher.profile.documents.download', 'household-'.$index) }}" class="inline-flex text-xs font-medium text-green-700 underline hover:text-green-900">
                                        Download Form-66 / household registration {{ $index + 1 }}
                                    </a>
                                    <button type="submit" form="delete-teacher-household-{{ $index }}" onclick="return confirm('Delete this Form-66 / household registration document?');" class="text-xs font-medium text-red-600 underline hover:text-red-800">Delete</button>
                                </div>
                            @endforeach
                            <input type="file" id="household_registration_file" name="household_registration_file[]" accept="image/*,.pdf" multiple class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-green-50 file:text-green-700">
                            @error('household_registration_file') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            @foreach ($errors->get('household_registration_file.*') as $messages)
                                @foreach ($messages as $message)
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @endforeach
                            @endforeach
                        </div>
                        <div class="border-2 border-dashed border-green-300 rounded-lg p-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">ဘွဲ့လက်မှတ်များ</label>
                            @foreach ($profile?->degree_file ?? [] as $index => $file)
                                <div class="mb-2 flex items-center gap-3">
                                    <a href="{{ route('teacher.profile.documents.download', 'degree-'.$index) }}" class="inline-flex text-xs font-medium text-green-700 underline hover:text-green-900">
                                        Download degree certificate {{ $index + 1 }}
                                    </a>
                                    <button type="submit" form="delete-teacher-degree-{{ $index }}" onclick="return confirm('Delete this degree certificate?');" class="text-xs font-medium text-red-600 underline hover:text-red-800">Delete</button>
                                </div>
                            @endforeach
                            <input type="file" name="degree_file[]" accept="image/*,.pdf" multiple class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-green-50 file:text-green-700">
                            @error('degree_file') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            @foreach ($errors->get('degree_file.*') as $messages)
                                @foreach ($messages as $message)
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @endforeach
                            @endforeach
                        </div>
                        <div class="border-2 border-dashed border-green-300 rounded-lg p-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">အခြားလက်မှတ်များ (Other Certificates)</label>
                            @if (! empty($profile?->other_certificates))
                                <ul class="mb-2 space-y-1">
                                    @foreach ($profile->other_certificates as $index => $file)
                                        <li>
                                            <div class="flex items-center gap-3">
                                                <a href="{{ route('teacher.profile.documents.download', 'certificate-'.$index) }}" class="text-xs font-medium text-green-700 underline hover:text-green-900">
                                                    Download other certificate {{ $index + 1 }}
                                                </a>
                                                <button type="submit" form="delete-teacher-certificate-{{ $index }}" onclick="return confirm('Delete this other certificate?');" class="text-xs font-medium text-red-600 underline hover:text-red-800">Delete</button>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                            <input type="file" name="other_certificate_files[]" accept="image/*,.pdf" multiple class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-green-50 file:text-green-700">
                            @error('other_certificate_files') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            @foreach ($errors->get('other_certificate_files.*') as $messages)
                                @foreach ($messages as $message)
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @endforeach
                            @endforeach
                        </div>
                        
                        <div class="border-2 border-dashed border-green-300 rounded-lg p-4">
                            <label for="other_files" class="block text-sm font-medium text-gray-700 mb-2">CV/Work Experiences</label>
                            <ul class="mb-2 space-y-1">
                                @foreach ($profile?->other_files ?? [] as $index => $file)
                                    <li>
                                        <div class="flex items-center gap-3">
                                            <a href="{{ route('teacher.profile.documents.download', 'other-'.$index) }}" class="text-xs font-medium text-green-700 underline hover:text-green-900">
                                                Download other document {{ $index + 1 }}
                                            </a>
                                            <button type="submit" form="delete-teacher-other-{{ $index }}" onclick="return confirm('Delete this other document?');" class="text-xs font-medium text-red-600 underline hover:text-red-800">Delete</button>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                            <input type="file" id="other_files" name="other_files[]" accept="image/*,.pdf" multiple class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-green-50 file:text-green-700">
                            <p class="mt-1 text-xs text-gray-500">New files will be added to your existing documents.</p>
                            @error('other_files') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            @foreach ($errors->get('other_files.*') as $messages)
                                @foreach ($messages as $message)
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @endforeach
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-xl p-4 border border-3">
                    <label class="block text-lg font-semibold text-gray-700 mb-3">Teacher Video Clips</label>
                    <div class="space-y-3">
                        @if ($teachingVideoUrl)
                            @if ($youtubeId)
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <a href="{{ $teachingVideoUrl }}" target="_blank" rel="noopener noreferrer" class="group relative block aspect-video overflow-hidden rounded-xl border border-green-200 bg-gray-900 shadow-sm">
                                        <img src="https://img.youtube.com/vi/{{ $youtubeId }}/hqdefault.jpg" alt="Teacher video thumbnail" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                        <span class="absolute inset-0 flex items-center justify-center bg-black/20 transition group-hover:bg-black/30">
                                            <span class="flex h-16 w-16 items-center justify-center rounded-full bg-red-600 text-white shadow-lg transition group-hover:scale-110">
                                                <svg class="ml-1 h-8 w-8" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="M8 5v14l11-7z"></path>
                                                </svg>
                                            </span>
                                        </span>
                                    </a>
                                </div>
                            @else
                                <a href="{{ $teachingVideoUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex text-sm font-medium text-green-700 underline hover:text-green-900">
                                    Open current teaching video
                                </a>
                            @endif
                        @endif
                        <div>
                            <label for="teaching_video" class="block text-sm font-medium text-gray-600 mb-1">Teaching Video URL</label>
                            <input type="url" id="teaching_video" name="teaching_video" value="{{ old('teaching_video', $profile?->teaching_video) }}" placeholder="https://www.youtube.com/watch?v=example" class="w-full px-4 py-3 rounded-lg border border-green-300 bg-white focus:ring-2 focus:ring-green-500 shadow-sm">
                            @error('teaching_video') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="pt-6 border-t border-gray-200 flex justify-end space-x-3">
                    <a href="{{ route('teacher.profile.detail') }}" class="px-8 py-3 border border-gray-300 bg-white text-gray-700 font-semibold rounded-lg hover:bg-gray-50">
                        Cancel
                    </a>
                    <button type="submit" class="px-8 py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg shadow-md hover:shadow-lg">
                        ပြင်ဆင်မှုများ သိမ်းဆည်းမည်
                    </button>
                </div>
            </form>
            @foreach ($profile?->nrc_file ?? [] as $index => $file)
                <form id="delete-teacher-nrc-{{ $index }}" method="POST" action="{{ route('teacher.profile.documents.delete', 'nrc-'.$index) }}">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach
            @foreach ($profile?->degree_file ?? [] as $index => $file)
                <form id="delete-teacher-degree-{{ $index }}" method="POST" action="{{ route('teacher.profile.documents.delete', 'degree-'.$index) }}">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach
            @foreach ($profile?->household_registration_file ?? [] as $index => $file)
                <form id="delete-teacher-household-{{ $index }}" method="POST" action="{{ route('teacher.profile.documents.delete', 'household-'.$index) }}">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach
            @foreach ($profile?->other_certificates ?? [] as $index => $file)
                <form id="delete-teacher-certificate-{{ $index }}" method="POST" action="{{ route('teacher.profile.documents.delete', 'certificate-'.$index) }}">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach
            @foreach ($profile?->other_files ?? [] as $index => $file)
                <form id="delete-teacher-other-{{ $index }}" method="POST" action="{{ route('teacher.profile.documents.delete', 'other-'.$index) }}">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach
        </div>
    </div>
    @include('partials.footer')
</body>
</html>
