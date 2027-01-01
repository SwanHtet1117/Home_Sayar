<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Record Teacher Payout | HomeSayar</title>
    <link rel="icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/home_sayar_logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    @include('partials.navigation')
    <main class="min-h-screen bg-gradient-to-br from-green-50 via-emerald-50 to-teal-50 px-4 py-8 sm:px-6">
        <div class="mx-auto max-w-5xl">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-green-700 hover:underline">← Admin dashboard</a>
                    <h1 class="mt-2 text-2xl font-bold text-gray-900">Record Teacher Payout</h1>
                    <p class="mt-1 text-sm text-gray-600">Record the external payment and deduct it from the teacher's payout-eligible wallet balance.</p>
                </div>
            </div>

            <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-xl">
                <div class="bg-gradient-to-r from-green-600 to-emerald-600 px-6 py-4">
                    <h2 class="text-xl font-bold text-white">Teacher payout information</h2>
                </div>
                <div class="space-y-6 p-6">
                    @if (session('success'))
                        <div role="status" class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if ($errors->any())
                        <div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                            <p class="font-semibold">Please correct the following and submit again:</p>
                            <ul class="mt-1 list-inside list-disc">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if ($teacherPayoutOptions->isEmpty())
                        <p class="rounded-lg bg-gray-50 px-4 py-3 text-sm text-gray-600">
                            No approved teacher is currently eligible for a payout. Both the teacher wallet and its approved 90% training-fee credits must be at least 5 days old.
                        </p>
                    @else
                        <form method="POST" action="{{ route('admin.teacher-payouts.store') }}" enctype="multipart/form-data" class="space-y-6">
                            @csrf
                            <section class="rounded-xl bg-gray-50 p-4">
                                <h3 class="mb-4 text-sm font-semibold text-gray-800">Teacher and training</h3>
                                <div class="grid gap-4 md:grid-cols-2">
                                    <div>
                                        <label for="teacher_user_id" class="mb-1 block text-sm font-medium text-gray-700">Teacher</label>
                                        <select id="teacher_user_id" name="teacher_user_id" required class="w-full rounded-lg border border-green-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-200">
                                            <option value="">Select a teacher</option>
                                            @foreach ($teacherPayoutOptions as $teacherOption)
                                                <option
                                                    value="{{ $teacherOption['user_id'] }}"
                                                    data-wallet-balance="{{ $teacherOption['wallet_balance'] }}"
                                                    data-eligible-balance="{{ $teacherOption['eligible_balance'] }}"
                                                    data-payout-payment-method="{{ $teacherOption['payout_payment_method'] }}"
                                                    data-payout-account-name="{{ $teacherOption['payout_account_name'] }}"
                                                    data-payout-account-number="{{ $teacherOption['payout_account_number'] }}"
                                                    data-payout-bank-name="{{ $teacherOption['payout_bank_name'] }}"
                                                    data-payout-other-details="{{ $teacherOption['payout_other_details'] }}"
                                                    @selected(old('teacher_user_id') === $teacherOption['user_id'])
                                                >
                                                    {{ $teacherOption['teacher_code'] }} · {{ $teacherOption['name'] }} · {{ $teacherOption['email'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                            <p class="rounded-lg border border-emerald-100 bg-emerald-50 px-3 py-2 text-sm text-emerald-900">
                                                Wallet balance: <strong id="teacher-wallet-balance">—</strong>
                                            </p>
                                            <p class="rounded-lg border border-green-100 bg-green-50 px-3 py-2 text-sm text-green-900">
                                                Payout eligible: <strong id="teacher-eligible-balance">—</strong>
                                            </p>
                                        </div>
                                        @error('teacher_user_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label for="parent_deposit_id" class="mb-1 block text-sm font-medium text-gray-700">Training</label>
                                        <select id="parent_deposit_id" name="parent_deposit_id" required class="w-full rounded-lg border border-green-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-200">
                                            <option value="">Select an eligible training</option>
                                            @foreach ($teacherPayoutOptions as $teacherOption)
                                                @foreach ($teacherOption['trainings'] as $trainingOption)
                                                    <option
                                                        value="{{ $trainingOption['parent_deposit_id'] }}"
                                                        data-teacher-user-id="{{ $teacherOption['user_id'] }}"
                                                        data-eligible-amount="{{ $trainingOption['eligible_amount'] }}"
                                                        data-training-name="{{ $trainingOption['training_name'] }}"
                                                        data-training-code="{{ $trainingOption['training_code'] }}"
                                                        data-parent-name="{{ $trainingOption['parent_name'] }}"
                                                        data-deposit-amount="{{ $trainingOption['deposit_amount'] }}"
                                                        data-commission-fee="{{ $trainingOption['commission_fee'] }}"
                                                        data-deposit-payment-method="{{ $trainingOption['deposit_payment_method'] }}"
                                                        data-deposit-payment-date="{{ $trainingOption['deposit_payment_date'] }}"
                                                        data-deposit-sender-account="{{ $trainingOption['deposit_sender_account'] }}"
                                                        data-deposit-transaction-code="{{ $trainingOption['deposit_transaction_code'] }}"
                                                        data-deposit-notes="{{ $trainingOption['deposit_notes'] }}"
                                                        data-receipt-url="{{ $trainingOption['receipt_url'] }}"
                                                        @selected((string) old('parent_deposit_id') === (string) $trainingOption['parent_deposit_id'])
                                                    >
                                                        {{ $trainingOption['training_code'] }} · {{ $trainingOption['training_name'] }} · {{ $trainingOption['deposit_transaction_code'] }}
                                                    </option>
                                                @endforeach
                                            @endforeach
                                        </select>
                                        @error('parent_deposit_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                                <div id="source-deposit-details" class="mt-4 hidden rounded-xl border border-green-100 bg-white p-4">
                                    <h4 class="mb-3 font-semibold text-gray-800">Original deposit information</h4>
                                    <dl class="grid gap-3 text-sm sm:grid-cols-2 lg:grid-cols-3">
                                        <div><dt class="text-gray-500">Training</dt><dd id="source-training-name" class="font-medium text-gray-900">—</dd></div>
                                        <div><dt class="text-gray-500">Training code</dt><dd id="source-training-code" class="font-mono font-medium text-gray-900">—</dd></div>
                                        <div><dt class="text-gray-500">Parent</dt><dd id="source-parent-name" class="font-medium text-gray-900">—</dd></div>
                                        <div><dt class="text-gray-500">Parent deposit amount</dt><dd id="source-deposit-amount" class="font-medium text-gray-900">—</dd></div>
                                        <div><dt class="text-gray-500">Admin commission (10%)</dt><dd id="source-commission-fee" class="font-semibold text-gray-900">—</dd></div>
                                        <div><dt class="text-gray-500">Payment method / date</dt><dd id="source-payment-method-date" class="font-medium text-gray-900">—</dd></div>
                                        <div><dt class="text-gray-500">Sender account</dt><dd id="source-sender-account" class="font-medium text-gray-900">—</dd></div>
                                        <div><dt class="text-gray-500">Deposit transaction code</dt><dd id="source-transaction-code" class="font-mono font-medium text-gray-900">—</dd></div>
                                        <div><dt class="text-gray-500">Eligible for this training</dt><dd id="source-eligible-amount" class="font-semibold text-green-800">—</dd></div>
                                        <div><dt class="text-gray-500">Deposit receipt</dt><dd><a id="source-receipt-link" href="#" target="_blank" rel="noopener noreferrer" class="hidden font-medium text-green-700 underline">View receipt</a><span id="source-no-receipt" class="text-gray-700">No receipt uploaded</span></dd></div>
                                    </dl>
                                    <p class="mt-3 text-sm text-gray-700"><span class="font-medium">Deposit payment details:</span> <span id="source-deposit-notes">—</span></p>
                                </div>
                            </section>

                            <section id="teacher-payout-account-details" class="hidden rounded-xl border border-emerald-100 bg-emerald-50 p-4">
                                <h3 class="mb-3 text-sm font-semibold text-gray-800">Teacher's saved receiving account</h3>
                                <dl id="teacher-payout-account-fields" class="grid gap-3 text-sm sm:grid-cols-2 lg:grid-cols-3">
                                    <div><dt class="text-gray-600">Preferred method</dt><dd id="teacher-payout-method" class="font-medium text-gray-900">—</dd></div>
                                    <div><dt class="text-gray-600">Account holder</dt><dd id="teacher-payout-account-name" class="font-medium text-gray-900">—</dd></div>
                                    <div><dt class="text-gray-600">Bank / wallet provider</dt><dd id="teacher-payout-bank-name" class="font-medium text-gray-900">—</dd></div>
                                    <div><dt class="text-gray-600">Account / phone number</dt><dd id="teacher-payout-account-number" class="font-medium text-gray-900">—</dd></div>
                                    <div class="sm:col-span-2"><dt class="text-gray-600">Additional details</dt><dd id="teacher-payout-other-details" class="font-medium text-gray-900">—</dd></div>
                                </dl>
                                <p id="teacher-payout-account-empty" class="hidden text-sm text-gray-600">This teacher has not provided payout account details.</p>
                            </section>

                            <section class="rounded-xl bg-gray-50 p-4">
                                <h3 class="mb-4 text-sm font-semibold text-gray-800">Payout payment details</h3>
                                <div class="grid gap-4 md:grid-cols-2">
                                    <div>
                                        <label for="amount" class="mb-1 block text-sm font-medium text-gray-700">Payout amount (MMK)</label>
                                        <input id="amount" name="amount" type="number" min="0.01" max="9999999999.99" step="0.01" value="{{ old('amount') }}" required class="w-full rounded-lg border border-green-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-200">
                                        @error('amount') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label for="payment-date" class="mb-1 block text-sm font-medium text-gray-700">Payment date</label>
                                        <input id="payment-date" name="payment_date" type="date" value="{{ old('payment_date', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required class="w-full rounded-lg border border-green-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-200">
                                        @error('payment_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label for="payment-method" class="mb-1 block text-sm font-medium text-gray-700">Payment method</label>
                                        <select id="payment-method" name="payment_method" required class="w-full rounded-lg border border-green-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-200">
                                            <option value="kpay" @selected(old('payment_method', 'kpay') === 'kpay')>KPay</option>
                                            <option value="cb_pay" @selected(old('payment_method') === 'cb_pay')>CB Pay</option>
                                            <option value="aya_pay" @selected(old('payment_method') === 'aya_pay')>AYA Pay</option>
                                            <option value="bank_transfer" @selected(old('payment_method') === 'bank_transfer')>Bank transfer</option>
                                            <option value="other" @selected(old('payment_method') === 'other')>Other</option>
                                        </select>
                                        @error('payment_method') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label for="transaction-code" class="mb-1 block text-sm font-medium text-gray-700">Payout transaction code</label>
                                        <input id="transaction-code" name="transaction_code" type="text" maxlength="100" value="{{ old('transaction_code') }}" required placeholder="External payment reference" class="w-full rounded-lg border border-green-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-200">
                                        @error('transaction_code') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label for="sender-account" class="mb-1 block text-sm font-medium text-gray-700">Sender account</label>
                                        <input id="sender-account" name="sender_account" type="text" maxlength="100" value="{{ old('sender_account') }}" placeholder="Admin wallet or bank account" class="w-full rounded-lg border border-green-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-200">
                                        @error('sender_account') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label for="receipt" class="mb-1 block text-sm font-medium text-gray-700">Payment receipt</label>
                                        <input id="receipt" name="receipt" type="file" accept="image/jpeg,image/png,application/pdf" class="block w-full rounded-lg border border-green-300 bg-white px-3 py-2 text-sm text-gray-600 shadow-sm file:mr-4 file:rounded-md file:border-0 file:bg-green-50 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-green-700 hover:file:bg-green-100">
                                        <p class="mt-1 text-xs text-gray-500">JPG, PNG, or PDF, up to 5 MB.</p>
                                        @error('receipt') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                    </div>
                                    <div class="md:col-span-2">
                                        <label for="notes" class="mb-1 block text-sm font-medium text-gray-700">Payment details / notes</label>
                                        <textarea id="notes" name="notes" rows="3" maxlength="2000" placeholder="Additional payout details" class="w-full rounded-lg border border-green-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-200">{{ old('notes') }}</textarea>
                                        @error('notes') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                            </section>

                            <div class="flex flex-wrap justify-end gap-3">
                                <a href="{{ route('admin.dashboard') }}" class="rounded-lg border border-gray-300 bg-white px-6 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">Cancel</a>
                                <button type="submit" class="rounded-lg bg-green-700 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-green-800">Record external payout</button>
                            </div>
                        </form>
                    @endif
                </div>
            </section>
        </div>
    </main>
    @include('partials.footer')
    <script>
        const teacherSelect = document.getElementById('teacher_user_id');
        const trainingSelect = document.getElementById('parent_deposit_id');

        if (teacherSelect && trainingSelect) {
            const walletBalance = document.getElementById('teacher-wallet-balance');
            const eligibleBalance = document.getElementById('teacher-eligible-balance');
            const teacherPayoutDetails = document.getElementById('teacher-payout-account-details');
            const teacherPayoutFields = document.getElementById('teacher-payout-account-fields');
            const teacherPayoutEmpty = document.getElementById('teacher-payout-account-empty');
            const teacherPayoutFieldValues = {
                method: document.getElementById('teacher-payout-method'),
                accountName: document.getElementById('teacher-payout-account-name'),
                accountNumber: document.getElementById('teacher-payout-account-number'),
                bankName: document.getElementById('teacher-payout-bank-name'),
                otherDetails: document.getElementById('teacher-payout-other-details'),
            };
            const payoutAmount = document.getElementById('amount');
            const sourceDetails = document.getElementById('source-deposit-details');
            const sourceFields = {
                trainingName: document.getElementById('source-training-name'),
                trainingCode: document.getElementById('source-training-code'),
                parentName: document.getElementById('source-parent-name'),
                depositAmount: document.getElementById('source-deposit-amount'),
                commissionFee: document.getElementById('source-commission-fee'),
                paymentMethodDate: document.getElementById('source-payment-method-date'),
                senderAccount: document.getElementById('source-sender-account'),
                transactionCode: document.getElementById('source-transaction-code'),
                eligibleAmount: document.getElementById('source-eligible-amount'),
                notes: document.getElementById('source-deposit-notes'),
                receiptLink: document.getElementById('source-receipt-link'),
                noReceipt: document.getElementById('source-no-receipt'),
            };

            function formatAmount(amount) {
                return `${Number(amount).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })} MMK`;
            }

            function updateTrainingDetails() {
                const selectedTraining = trainingSelect.selectedOptions[0];
                if (!selectedTraining?.value) {
                    sourceDetails.classList.add('hidden');
                    return;
                }

                sourceDetails.classList.remove('hidden');
                sourceFields.trainingName.textContent = selectedTraining.dataset.trainingName || '—';
                sourceFields.trainingCode.textContent = selectedTraining.dataset.trainingCode || '—';
                sourceFields.parentName.textContent = selectedTraining.dataset.parentName || '—';
                sourceFields.depositAmount.textContent = formatAmount(selectedTraining.dataset.depositAmount || 0);
                sourceFields.commissionFee.textContent = formatAmount(selectedTraining.dataset.commissionFee || 0);
                sourceFields.paymentMethodDate.textContent = `${selectedTraining.dataset.depositPaymentMethod || '—'} · ${selectedTraining.dataset.depositPaymentDate || '—'}`;
                sourceFields.senderAccount.textContent = selectedTraining.dataset.depositSenderAccount || '—';
                sourceFields.transactionCode.textContent = selectedTraining.dataset.depositTransactionCode || '—';
                sourceFields.eligibleAmount.textContent = formatAmount(selectedTraining.dataset.eligibleAmount || 0);
                sourceFields.notes.textContent = selectedTraining.dataset.depositNotes || '—';
                sourceFields.receiptLink.classList.toggle('hidden', !selectedTraining.dataset.receiptUrl);
                sourceFields.noReceipt.classList.toggle('hidden', Boolean(selectedTraining.dataset.receiptUrl));
                if (selectedTraining.dataset.receiptUrl) {
                    sourceFields.receiptLink.href = selectedTraining.dataset.receiptUrl;
                }

                const teacherOption = teacherSelect.selectedOptions[0];
                const teacherEligible = Number(teacherOption?.dataset.eligibleBalance || 0);
                const trainingEligible = Number(selectedTraining.dataset.eligibleAmount || 0);
                payoutAmount.max = Math.min(teacherEligible, trainingEligible).toFixed(2);
            }

            function updateTeacherOptions() {
                const selectedTeacher = teacherSelect.value;
                let firstTraining = null;
                Array.from(trainingSelect.options).forEach((option) => {
                    if (!option.value) {
                        return;
                    }

                    const belongsToTeacher = option.dataset.teacherUserId === selectedTeacher;
                    option.hidden = !belongsToTeacher;
                    if (belongsToTeacher && !firstTraining) {
                        firstTraining = option;
                    }
                    if (!belongsToTeacher && option.selected) {
                        option.selected = false;
                    }
                });

                if (selectedTeacher && !trainingSelect.selectedOptions[0]?.value) {
                    trainingSelect.value = firstTraining?.value || '';
                }

                const teacherOption = teacherSelect.selectedOptions[0];
                walletBalance.textContent = teacherOption?.value
                    ? formatAmount(teacherOption.dataset.walletBalance)
                    : '—';
                eligibleBalance.textContent = teacherOption?.value
                    ? formatAmount(teacherOption.dataset.eligibleBalance)
                    : '—';
                const hasSelectedTeacher = Boolean(teacherOption?.value);
                const hasPayoutDetails = Boolean(
                    teacherOption?.dataset.payoutPaymentMethod
                    || teacherOption?.dataset.payoutAccountName
                    || teacherOption?.dataset.payoutAccountNumber
                    || teacherOption?.dataset.payoutBankName
                    || teacherOption?.dataset.payoutOtherDetails
                );
                teacherPayoutDetails.classList.toggle('hidden', !hasSelectedTeacher);
                teacherPayoutFields.classList.toggle('hidden', !hasPayoutDetails);
                teacherPayoutEmpty.classList.toggle('hidden', hasPayoutDetails || !hasSelectedTeacher);
                teacherPayoutFieldValues.method.textContent = teacherOption?.dataset.payoutPaymentMethod || '—';
                teacherPayoutFieldValues.accountName.textContent = teacherOption?.dataset.payoutAccountName || '—';
                teacherPayoutFieldValues.accountNumber.textContent = teacherOption?.dataset.payoutAccountNumber || '—';
                teacherPayoutFieldValues.bankName.textContent = teacherOption?.dataset.payoutBankName || '—';
                teacherPayoutFieldValues.otherDetails.textContent = teacherOption?.dataset.payoutOtherDetails || '—';
                updateTrainingDetails();
            }

            teacherSelect.addEventListener('change', updateTeacherOptions);
            trainingSelect.addEventListener('change', updateTrainingDetails);
            updateTeacherOptions();
        }
    </script>
</body>
</html>
