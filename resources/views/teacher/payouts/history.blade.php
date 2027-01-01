<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payout History | HomeSayar</title>
    <link rel="icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    @include('partials.navigation')
    <main class="min-h-screen bg-gradient-to-br from-green-50 via-emerald-50 to-teal-50 px-4 py-8 sm:px-6">
        <div class="mx-auto max-w-7xl">
            <div class="mb-6">
                <a href="{{ route('teacher.dashboard') }}" class="text-sm font-semibold text-green-700 hover:underline">← Teacher dashboard</a>
                <h1 class="mt-2 text-2xl font-bold text-gray-900">Payout History</h1>
                <p class="mt-1 text-sm text-gray-600">Review payouts recorded for your training sessions.</p>
            </div>

            <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-xl">
                <div class="bg-gradient-to-r from-green-600 to-emerald-600 px-6 py-4">
                    <h2 class="text-xl font-bold text-white">Teacher payouts</h2>
                </div>
                <div class="overflow-x-auto p-6">
                    @if ($payouts->isEmpty())
                        <p class="rounded-lg bg-gray-50 px-4 py-3 text-sm text-gray-600">No payout records yet.</p>
                    @else
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">Payment date</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">Training</th>
                                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-600">Amount</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">Method / reference</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">Sender account</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">Receipt / notes</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($payouts as $payout)
                                    <tr>
                                        <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-700">{{ $payout->payment_date->format('Y-m-d') }}</td>
                                        <td class="px-4 py-4 text-sm text-gray-700">
                                            <div class="font-semibold text-gray-900">{{ $payout->training_name }}</div>
                                            <div class="font-mono text-xs text-gray-500">{{ $payout->training_code }}</div>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-4 text-right text-sm font-semibold text-green-800">{{ number_format((float) $payout->amount, 2) }} MMK</td>
                                        <td class="px-4 py-4 text-sm text-gray-700">
                                            <div>{{ match ($payout->payment_method) {
                                                'kpay' => 'KPay',
                                                'cb_pay' => 'CB Pay',
                                                'aya_pay' => 'AYA Pay',
                                                'bank_transfer' => 'Bank transfer',
                                                default => $payout->payment_method,
                                            } }}</div>
                                            <div class="font-mono text-xs text-gray-500">{{ $payout->transaction_code }}</div>
                                            @if ($payout->source_transaction_code)
                                                <div class="mt-1 text-xs text-gray-500">Deposit ref: {{ $payout->source_transaction_code }}</div>
                                            @endif
                                        </td>
                                        <td class="px-4 py-4 text-sm text-gray-700">{{ $payout->sender_account ?: '—' }}</td>
                                        <td class="px-4 py-4 text-sm text-gray-700">
                                            @if ($payout->receipt_path)
                                                <a href="{{ route('teacher.payouts.receipt', $payout) }}" target="_blank" rel="noopener noreferrer" class="font-medium text-green-700 underline">View receipt</a>
                                            @else
                                                <span class="text-gray-500">No receipt</span>
                                            @endif
                                            @if ($payout->notes)
                                                <p class="mt-1 max-w-xs whitespace-pre-wrap text-xs text-gray-500">{{ $payout->notes }}</p>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="mt-6">{{ $payouts->links() }}</div>
                    @endif
                </div>
            </section>
        </div>
    </main>
    @include('partials.footer')
</body>
</html>
