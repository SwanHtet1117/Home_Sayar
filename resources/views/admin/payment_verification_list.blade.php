<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomeSayar|Payment Verification List</title>
    <link rel="icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .payment-detail-modal {
            max-height: 90vh;
        }

        .payment-modal-content {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 0.75rem;
            margin-top: 1rem;
        }

        .payment-modal-content.has-receipt {
            grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.1fr);
        }

        .payment-receipt-preview {
            height: 50vh;
            object-fit: contain;
        }

        .payment-receipt-preview-frame {
            width: 100%;
            height: 50vh;
        }

        .payment-review-table {
            min-width: 1200px;
            table-layout: fixed;
        }

        .payment-review-actions {
            display: flex;
            flex-wrap: nowrap;
            align-items: center;
            gap: 0.5rem;
        }

        @media (max-width: 639px) {
            .payment-modal-content.has-receipt {
                grid-template-columns: minmax(0, 1fr);
            }

            .payment-receipt-preview,
            .payment-receipt-preview-frame {
                height: 22vh;
            }
        }
    </style>
</head>
<body>
    @include('partials.navigation')
    <div class="min-h-screen bg-gradient-to-br from-green-50 via-emerald-50 to-teal-50 py-8 px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="mb-6 flex items-center justify-between">
                <div class="flex items-center">
                    <svg class="mr-3 h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 1.343-3 3v1H7a2 2 0 00-2 2v5a2 2 0 002 2h10a2 2 0 002-2v-5a2 2 0 00-2-2h-2v-1c0-1.657-1.343-3-3-3zm-1 3a1 1 0 112 0v1h-2v-1z"></path>
                    </svg>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">Payment Verification List</h2>
                        <p class="text-sm text-gray-500">Review parent deposit submissions and their receipts.</p>
                    </div>
                </div>
                <a href="/admin/dashboard" class="rounded-lg border border-green-300 bg-green-50 px-4 py-2 text-sm font-semibold text-green-700 transition hover:bg-green-100">
                    Admin Dashboard
                </a>
            </div>

            <div class="mb-6 flex flex-wrap gap-3 rounded-2xl border border-gray-100 bg-white p-4 shadow-md">
                <button type="button" id="showParentsBtn" class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-green-700">Parent Payments</button>
                <button type="button" id="showTeachersBtn" class="rounded-lg border border-green-300 px-4 py-2 text-sm font-semibold text-green-700 transition hover:bg-green-50">Teacher Payments</button>
            </div>
            @if (session('success'))
                <div role="status" class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div role="alert" class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif
            <!-- Parent's Payment Verification List Sections -->
            <div id="parentsSection" class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-xl">
                <div class="bg-gradient-to-r from-green-500 to-emerald-600 px-6 py-4">
                    <h3 class="text-xl font-bold text-white">Parent Deposit Verification List</h3>
                </div>
                <div class="space-y-6 p-6">
                    <form method="GET" action="{{ route('admin.payment.verification.list') }}" class="rounded-xl bg-gray-50 p-4">
                        <label class="mb-3 block text-sm font-semibold text-gray-700">Search & Filter</label>
                        <div class="grid gap-4 md:grid-cols-4">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-600">Parent / Reference</label>
                                <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search parent or reference..." class="w-full rounded-lg border border-green-300 bg-white px-4 py-3 shadow-sm transition-all duration-200 hover:border-green-400 focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-600">Payment Method</label>
                                <select name="payment_method" class="w-full rounded-lg border border-green-300 bg-white px-4 py-3 shadow-sm transition-all duration-200 hover:border-green-400 focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500">
                                    <option value="">All Payment Types</option>
                                    <option value="kpay" @selected(($filters['payment_method'] ?? '') === 'kpay')>KPay</option>
                                    <option value="cb_pay" @selected(($filters['payment_method'] ?? '') === 'cb_pay')>CB Pay</option>
                                    <option value="aya_pay" @selected(($filters['payment_method'] ?? '') === 'aya_pay')>AYA Pay</option>
                                    <option value="bank_transfer" @selected(($filters['payment_method'] ?? '') === 'bank_transfer')>Bank transfer</option>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-600">Status</label>
                                <select name="status" class="w-full rounded-lg border border-green-300 bg-white px-4 py-3 shadow-sm transition-all duration-200 hover:border-green-400 focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500">
                                    <option value="">All Status</option>
                                    <option value="pending" @selected(($filters['status'] ?? '') === 'pending')>Awaiting admin verification</option>
                                    <option value="teacher_approved" @selected(($filters['status'] ?? '') === 'teacher_approved')>Awaiting admin verification</option>
                                    <option value="approved" @selected(($filters['status'] ?? '') === 'approved')>Approved</option>
                                    <option value="rejected" @selected(($filters['status'] ?? '') === 'rejected')>Rejected</option>
                                </select>
                            </div>
                            <div class="flex items-end">
                                <button type="submit" class="w-full rounded-lg bg-green-600 px-4 py-3 font-semibold text-white transition-all duration-200 hover:bg-green-700">Search</button>
                            </div>
                        </div>
                    </form>

                    <div class="overflow-x-auto rounded-xl border border-gray-200">
                        <table class="payment-review-table min-w-full divide-y divide-gray-200">
                            <colgroup>
                                <col style="width: 16%">
                                <col style="width: 16%">
                                <col style="width: 13%">
                                <col style="width: 11%">
                                <col style="width: 20%">
                                <col style="width: 24%">
                            </colgroup>
                            <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                                <tr>
                                    <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-700">Parent</th>
                                    <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-700">Reference / Training</th>
                                    <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-700">Amount</th>
                                    <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-700">Method</th>
                                    <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-700">Status</th>
                                    <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-700">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @forelse ($parentDeposits as $deposit)
                                    @php
                                        $methodLabel = [
                                            'kpay' => 'KPay',
                                            'cb_pay' => 'CB Pay',
                                            'aya_pay' => 'AYA Pay',
                                            'bank_transfer' => 'Bank transfer',
                                        ][$deposit->payment_method] ?? $deposit->payment_method;
                                        $statusClass = match ($deposit->status) {
                                            'approved' => 'bg-green-100 text-green-700',
                                            'rejected' => 'bg-red-100 text-red-700',
                                            'teacher_approved' => 'bg-blue-100 text-blue-700',
                                            default => 'bg-yellow-100 text-yellow-700',
                                        };
                                        $statusLabel = match ($deposit->status) {
                                            'teacher_approved' => 'Awaiting admin verification',
                                            'pending' => 'Awaiting admin verification',
                                            'approved' => 'Verified by admin',
                                            'rejected' => 'Rejected by admin',
                                            default => ucfirst($deposit->status),
                                        };
                                        $trainingName = \Illuminate\Support\Str::headline($deposit->teacherRequest->subject)
                                            .' · '.\Illuminate\Support\Str::headline($deposit->teacherRequest->class);
                                        $selectedTeacher = $deposit->teacherRequest->selectedTeacher;
                                        $teacherName = $selectedTeacher?->name ?? 'Teacher unavailable';
                                        if ($selectedTeacher?->teacher_code) {
                                            $teacherName .= ' · '.$selectedTeacher->teacher_code;
                                        }
                                        $detailNotes = implode(' | ', array_filter([
                                            'Training: '.$trainingName,
                                            'Teacher: '.$teacherName,
                                            $deposit->teacher_approved_at
                                                ? 'Teacher approval: '.($deposit->teacherApprover?->name ?? 'Teacher').' on '.$deposit->teacher_approved_at->format('Y-m-d H:i')
                                                : null,
                                            'Training code: '.$deposit->training_code,
                                            'Payment date: '.$deposit->payment_date->format('Y-m-d'),
                                            $deposit->sender_account ? 'Sender account: '.$deposit->sender_account : null,
                                            $deposit->notes,
                                        ]));
                                    @endphp
                                    <tr class="transition-colors duration-200 hover:bg-green-50">
                                        <td class="px-3 py-4">
                                            <div class="text-sm font-semibold text-gray-900">{{ $deposit->user->name }}</div>
                                            <div class="break-words text-sm text-gray-500">{{ $deposit->user->email }}</div>
                                        </td>
                                        <td class="px-3 py-4 text-sm text-gray-700">
                                            <div class="break-words font-medium">{{ $deposit->transaction_code }}</div>
                                            <div class="text-xs text-gray-500">{{ $deposit->training_code }}</div>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm font-semibold text-gray-900">{{ number_format((float) $deposit->amount, 2) }} MMK</td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-700">{{ $methodLabel }}</td>
                                        <td class="px-3 py-4">
                                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">{{ $statusLabel }}</span>
                                            @if ($deposit->teacher_approved_at)
                                                <div class="mt-1 text-xs leading-5 text-gray-500">
                                                    Teacher approved by {{ $deposit->teacherApprover?->name ?? 'Teacher' }} on {{ $deposit->teacher_approved_at->format('Y-m-d H:i') }}
                                                </div>
                                            @endif
                                            @if ($deposit->verified_at)
                                                <div class="mt-1 text-xs leading-5 text-gray-500">
                                                    Reviewed by {{ $deposit->verifier?->name ?? 'Admin' }} on {{ $deposit->verified_at->format('Y-m-d H:i') }}
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-3 py-4 text-sm font-medium">
                                            <div class="payment-review-actions">
                                                <button type="button" class="view-payment-btn whitespace-nowrap rounded-lg border border-gray-300 px-2 py-2 text-gray-700 transition hover:bg-gray-50" data-user-type="Parent" data-user-name="{{ $deposit->user->name }}" data-user-id="{{ $deposit->user_id }}" data-reference="{{ $deposit->transaction_code }}" data-amount="{{ number_format((float) $deposit->amount, 2) }} MMK" data-method="{{ $methodLabel }}" data-status="{{ $statusLabel }}" data-notes="{{ $detailNotes }}" @if ($deposit->receipt_path) data-receipt-url="{{ route('admin.parent-deposits.receipt', $deposit) }}" data-receipt-type="{{ strtolower(pathinfo($deposit->receipt_path, PATHINFO_EXTENSION)) }}" @endif>View</button>
                                                @if (in_array($deposit->status, ['pending', 'teacher_approved'], true))
                                                    <form class="m-0" method="POST" action="{{ route('admin.parent-deposits.review', $deposit) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="approved">
                                                        <button type="submit" class="whitespace-nowrap rounded-lg bg-green-600 px-2 py-2 text-white transition hover:bg-green-700">Verify &amp; approve</button>
                                                    </form>
                                                    <form class="m-0" method="POST" action="{{ route('admin.parent-deposits.review', $deposit) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="rejected">
                                                        <button type="submit" class="whitespace-nowrap rounded-lg bg-red-600 px-2 py-2 text-white transition hover:bg-red-700">Reject</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">No parent deposits match these filters.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div>{{ $parentDeposits->links() }}</div>
                </div>
            </div>
            <!-- Teacher's Payment Verification List Sections -->
            <div id="teachersSection" class="hidden overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-xl">
                <div class="bg-gradient-to-r from-yellow-600 to-teal-600 px-6 py-4">
                    <h3 class="text-xl font-bold text-white">Teacher Deposit Verification List</h3>
                </div>
                <div class="space-y-6 p-6">
                    <div class="rounded-xl bg-gray-50 p-4">
                        <label class="mb-3 block text-sm font-semibold text-gray-700">Search & Filter</label>
                        <div class="grid gap-4 md:grid-cols-4">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-600">Teacher / Reference</label>
                                <input type="text" placeholder="Search teacher or reference..." class="w-full rounded-lg border border-green-300 bg-white px-4 py-3 shadow-sm transition-all duration-200 hover:border-green-400 focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-600">Payment Method</label>
                                <select class="w-full rounded-lg border border-green-300 bg-white px-4 py-3 shadow-sm transition-all duration-200 hover:border-green-400 focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500">
                                    <option value="">All Payment Types</option>
                                    <option value="bank">Bank Transfer</option>
                                    <option value="card">Card</option>
                                    <option value="cash">Cash</option>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-600">Status</label>
                                <select class="w-full rounded-lg border border-green-300 bg-white px-4 py-3 shadow-sm transition-all duration-200 hover:border-green-400 focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500">
                                    <option value="">All Status</option>
                                    <option value="pending">Pending</option>
                                    <option value="approved">Approved</option>
                                    <option value="rejected">Rejected</option>
                                </select>
                            </div>
                            <div class="flex items-end">
                                <button class="w-full rounded-lg bg-green-600 px-4 py-3 font-semibold text-white transition-all duration-200 hover:bg-green-700">Search</button>
                            </div>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-xl border border-gray-200">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-700">Teacher</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-700">Reference</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-700">Amount</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-700">Method</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-700">Status</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-700">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                <tr class="transition-colors duration-200 hover:bg-green-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-semibold text-gray-900">Ms. Thin Thin</div>
                                        <div class="text-sm text-gray-500">Teacher ID: T-201</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">TCH-10021</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">$300</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">Bank Transfer</td>
                                    <td class="px-6 py-4 whitespace-nowrap"><span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-700">Pending</span></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex gap-2">
                                            <button type="button" class="view-payment-btn rounded-lg border border-gray-300 px-3 py-2 text-gray-700 transition hover:bg-gray-50" data-user-type="Teacher" data-user-name="Ms. Thin Thin" data-user-id="T-201" data-reference="TCH-10021" data-amount="$300" data-method="Bank Transfer" data-status="Pending" data-notes="Teacher payment submitted for monthly hosting and lesson fee verification.">View</button>
                                            <button class="rounded-lg bg-green-600 px-3 py-2 text-white transition hover:bg-green-700">Approve</button>
                                            <button class="rounded-lg bg-red-600 px-3 py-2 text-white transition hover:bg-red-700">Reject</button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="transition-colors duration-200 hover:bg-green-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-semibold text-gray-900">Mr. Zaw Zaw</div>
                                        <div class="text-sm text-gray-500">Teacher ID: T-204</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">TCH-10037</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">$220</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">Card</td>
                                    <td class="px-6 py-4 whitespace-nowrap"><span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">Approved</span></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button type="button" class="view-payment-btn rounded-lg border border-gray-300 px-3 py-2 text-gray-700 transition hover:bg-gray-50" data-user-type="Teacher" data-user-name="Mr. Zaw Zaw" data-user-id="T-204" data-reference="TCH-10037" data-amount="$220" data-method="Card" data-status="Approved" data-notes="Teacher payment was successfully verified and approved.">View</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="paymentDetailModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 px-4">
        <div class="payment-detail-modal w-full max-w-5xl overflow-hidden rounded-2xl border border-gray-200 bg-white p-4 shadow-2xl sm:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-xl font-bold text-gray-800">Payment Details</h3>
                    <p class="text-sm text-gray-500">Full payment information</p>
                </div>
                <button id="closePaymentModal" class="rounded-lg border border-gray-300 px-3 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">Close</button>
            </div>

            <div id="paymentModalContent" class="payment-modal-content">
                <div class="grid grid-cols-2 content-start gap-x-3 gap-y-3 rounded-xl bg-gray-50 p-3 sm:p-4">
                    <div><p class="text-xs font-semibold text-gray-600">User Type</p><p id="modalUserType" class="mt-1 break-words text-sm font-medium text-gray-900">-</p></div>
                    <div><p class="text-xs font-semibold text-gray-600">User Name</p><p id="modalUserName" class="mt-1 break-words text-sm font-medium text-gray-900">-</p></div>
                    <div><p class="text-xs font-semibold text-gray-600">User ID</p><p id="modalUserId" class="mt-1 break-words text-sm font-medium text-gray-900">-</p></div>
                    <div><p class="text-xs font-semibold text-gray-600">Reference</p><p id="modalReference" class="mt-1 break-words text-sm font-medium text-gray-900">-</p></div>
                    <div><p class="text-xs font-semibold text-gray-600">Amount</p><p id="modalAmount" class="mt-1 break-words text-sm font-medium text-gray-900">-</p></div>
                    <div><p class="text-xs font-semibold text-gray-600">Payment Method</p><p id="modalMethod" class="mt-1 break-words text-sm font-medium text-gray-900">-</p></div>
                    <div><p class="text-xs font-semibold text-gray-600">Status</p><p id="modalStatus" class="mt-1 break-words text-sm font-medium text-gray-900">-</p></div>
                    <div class="col-span-2"><p class="text-xs font-semibold text-gray-600">Notes</p><p id="modalNotes" class="mt-1 break-words text-sm text-gray-700">-</p></div>
                </div>
                <div id="modalReceiptContainer" class="hidden rounded-xl border border-gray-200 bg-white p-3 sm:p-4">
                    <h4 class="mb-2 text-sm font-semibold text-gray-700">Payment slip</h4>
                    <img id="modalReceiptImage" class="payment-receipt-preview hidden w-full rounded-lg" alt="Parent payment slip">
                    <iframe id="modalReceiptPdf" class="payment-receipt-preview-frame hidden rounded-lg border border-gray-200" title="Parent payment slip PDF"></iframe>
                    <p id="modalReceiptUnavailable" class="hidden text-sm text-gray-500">Preview is unavailable. Open the receipt in a new tab.</p>
                    <a id="modalReceiptLink" class="mt-2 inline-block text-sm font-semibold text-blue-700 underline" target="_blank" rel="noopener">Open receipt in a new tab</a>
                </div>
            </div>
        </div>
    </div>
    @include('partials.footer')
    <script>
        const parentSection = document.getElementById('parentsSection');
        const teacherSection = document.getElementById('teachersSection');
        const showParentsBtn = document.getElementById('showParentsBtn');
        const showTeachersBtn = document.getElementById('showTeachersBtn');

        showParentsBtn.addEventListener('click', function () {
            parentSection.classList.remove('hidden');
            teacherSection.classList.add('hidden');
            showParentsBtn.classList.add('bg-green-600', 'text-white');
            showParentsBtn.classList.remove('border-green-300', 'text-green-700', 'bg-white');
            showTeachersBtn.classList.remove('bg-green-600', 'text-white');
            showTeachersBtn.classList.add('border-green-300', 'text-green-700');
        });

        showTeachersBtn.addEventListener('click', function () {
            teacherSection.classList.remove('hidden');
            parentSection.classList.add('hidden');
            showTeachersBtn.classList.add('bg-green-600', 'text-white');
            showTeachersBtn.classList.remove('border-green-300', 'text-green-700');
            showParentsBtn.classList.remove('bg-green-600', 'text-white');
            showParentsBtn.classList.add('border-green-300', 'text-green-700');
        });

        const modal = document.getElementById('paymentDetailModal');
        const closeButton = document.getElementById('closePaymentModal');
        const modalUserType = document.getElementById('modalUserType');
        const modalUserName = document.getElementById('modalUserName');
        const modalUserId = document.getElementById('modalUserId');
        const modalReference = document.getElementById('modalReference');
        const modalAmount = document.getElementById('modalAmount');
        const modalMethod = document.getElementById('modalMethod');
        const modalStatus = document.getElementById('modalStatus');
        const modalNotes = document.getElementById('modalNotes');
        const paymentModalContent = document.getElementById('paymentModalContent');
        const modalReceiptContainer = document.getElementById('modalReceiptContainer');
        const modalReceiptImage = document.getElementById('modalReceiptImage');
        const modalReceiptPdf = document.getElementById('modalReceiptPdf');
        const modalReceiptUnavailable = document.getElementById('modalReceiptUnavailable');
        const modalReceiptLink = document.getElementById('modalReceiptLink');

        modalReceiptImage.addEventListener('error', function () {
            modalReceiptImage.classList.add('hidden');
            modalReceiptUnavailable.classList.remove('hidden');
        });

        document.querySelectorAll('.view-payment-btn').forEach(function (button) {
            button.addEventListener('click', function () {
                modalUserType.textContent = this.dataset.userType || '-';
                modalUserName.textContent = this.dataset.userName || '-';
                modalUserId.textContent = this.dataset.userId || '-';
                modalReference.textContent = this.dataset.reference || '-';
                modalAmount.textContent = this.dataset.amount || '-';
                modalMethod.textContent = this.dataset.method || '-';
                modalStatus.textContent = this.dataset.status || '-';
                modalNotes.textContent = this.dataset.notes || '-';
                const receiptUrl = this.dataset.receiptUrl;
                const receiptType = this.dataset.receiptType;
                modalReceiptContainer.classList.toggle('hidden', !receiptUrl);
                paymentModalContent.classList.toggle('has-receipt', Boolean(receiptUrl));
                modalReceiptImage.classList.add('hidden');
                modalReceiptPdf.classList.add('hidden');
                modalReceiptUnavailable.classList.add('hidden');
                modalReceiptImage.removeAttribute('src');
                modalReceiptPdf.removeAttribute('src');
                modalReceiptLink.classList.add('hidden');

                if (receiptUrl) {
                    modalReceiptLink.href = receiptUrl;
                    modalReceiptLink.classList.remove('hidden');

                    if (['jpg', 'jpeg', 'png'].includes(receiptType)) {
                        modalReceiptImage.src = receiptUrl;
                        modalReceiptImage.classList.remove('hidden');
                    } else if (receiptType === 'pdf') {
                        modalReceiptPdf.src = receiptUrl;
                        modalReceiptPdf.classList.remove('hidden');
                    } else {
                        modalReceiptUnavailable.classList.remove('hidden');
                    }
                }

                modal.classList.remove('hidden');
                modal.classList.add('flex');
            });
        });

        function closeModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        closeButton.addEventListener('click', closeModal);
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                closeModal();
            }
        });
    </script>
</body>
</html>
