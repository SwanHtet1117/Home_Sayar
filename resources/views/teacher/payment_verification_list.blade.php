<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomeSayar|Teacher Payment Verification List</title>
    <link rel="icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    @include('partials.navigation')
    <div class="min-h-screen bg-gradient-to-br from-green-50 via-emerald-50 to-teal-50 py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Payment List</h2>
                    <p class="text-sm text-gray-500">View payments submitted for your trainings</p>
                </div>
                <a href="{{ route('teacher.dashboard') }}" class="rounded-lg border border-green-300 bg-white px-4 py-2 text-sm font-semibold text-green-700 hover:bg-green-50">
                    Back to Dashboard
                </a>
            </div>

            <div class="bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-100">
                <div class="bg-gradient-to-r from-green-500 to-emerald-600 px-6 py-4">
                    <h3 class="text-xl font-bold text-white">Training Payments</h3>
                </div>
                <div class="p-6">
                    <div class="mb-4 text-sm text-gray-500">Approve payments for your accepted trainings before they are sent to admin for verification.</div>
                    @if (session('success'))
                        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="status">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if ($errors->has('deposit'))
                        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                            {{ $errors->first('deposit') }}
                        </div>
                    @endif
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Parent</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Training Code</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Subject</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Amount</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Payment Date</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Status</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Action</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($payments as $payment)
                                    @php
                                        [$paymentStatusLabel, $paymentStatusClass] = match ($payment->status) {
                                            'teacher_approved' => ['Awaiting admin verification', 'bg-blue-100 text-blue-700'],
                                            'approved' => ['Verified by admin', 'bg-green-100 text-green-700'],
                                            'rejected' => ['Rejected by admin', 'bg-red-100 text-red-700'],
                                            default => ['Awaiting admin verification', 'bg-yellow-100 text-yellow-700'],
                                        };
                                    @endphp
                                    <tr class="hover:bg-green-50">
                                        <td class="px-4 py-4">
                                            <div class="font-medium text-gray-900">{{ $payment->user?->name ?: '—' }}</div>
                                            <div class="text-sm text-gray-500">{{ $payment->user?->email ?: '—' }}</div>
                                        </td>
                                        <td class="px-4 py-4 text-sm text-gray-600">{{ $payment->training_code ?: '—' }}</td>
                                        <td class="px-4 py-4 text-sm text-gray-600">{{ $payment->subject_name ?: '—' }}</td>
                                        <td class="px-4 py-4 text-sm font-semibold text-gray-900">{{ number_format((float) $payment->amount, 2) }} ကျပ်</td>
                                        <td class="px-4 py-4 text-sm text-gray-600">{{ $payment->payment_date?->format('Y-m-d') ?? '—' }}</td>
                                        <td class="px-4 py-4">
                                            <span class="px-2 py-1 rounded-full {{ $paymentStatusClass }} text-xs font-semibold">{{ $paymentStatusLabel }}</span>
                                        </td>
                                        <td class="px-4 py-4">
                                            @if ($payment->status === 'pending')
                                                <span class="text-sm text-gray-500">Waiting for admin confirmation</span>
                                            @else
                                                <span class="text-sm text-gray-400">—</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500">No payments found for your trainings.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('partials.footer')
</body>
</html>
