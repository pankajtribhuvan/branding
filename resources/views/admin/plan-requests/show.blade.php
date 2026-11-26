
@extends('admin.layouts.app')

@section('title', 'Plan Request Details')

@section('content')

@php
    $requestType = $planRequest->request_type ?: 'new';

    $upgradeCredit = (float) ($planRequest->upgrade_credit ?? 0);
    $planPrice = (float) $planRequest->plan_price;

    $basePayable = max(0, $planPrice - $upgradeCredit);

    $discountAmount = (float) ($planRequest->discount_amount ?? 0);

    $finalPayable = max(0, $basePayable - $discountAmount);

    $requestTypeClasses = [
        'new' => 'bg-blue-500/10 text-blue-400',
        'renewal' => 'bg-purple-500/10 text-purple-400',
        'upgrade' => 'bg-indigo-500/10 text-indigo-400',
    ];

    $statusClasses = [
        'pending' => 'bg-yellow-500/10 text-yellow-400',
        'approved' => 'bg-green-500/10 text-green-400',
        'rejected' => 'bg-red-500/10 text-red-400',
        'cancelled' => 'bg-slate-500/10 text-slate-400',
    ];
@endphp

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <h1 class="text-3xl font-bold text-slate-100">
                Plan Request Details
            </h1>

            <p class="text-slate-400 mt-1">
                Review customer subscription request.
            </p>
        </div>

        <a href="{{ route('admin.plan-requests.index') }}"
           class="inline-flex items-center justify-center px-5 py-3 bg-slate-700 hover:bg-slate-600 text-white font-semibold rounded-lg">
            ← Back to Requests
        </a>

    </div>


    {{-- Request Information --}}
    <div class="bg-slate-900 border border-slate-700 rounded-xl p-6">

        <h2 class="text-lg font-semibold text-white mb-5">
            Request Information
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <p class="text-sm text-slate-400">Request ID</p>
                <p class="text-white font-medium break-all">
                    {{ $planRequest->id }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">Request Date</p>
                <p class="text-white font-medium">
                    {{ $planRequest->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">Request Type</p>

                <span class="inline-block mt-1 px-3 py-1 text-xs rounded-full
                    {{ $requestTypeClasses[$requestType] ?? 'bg-slate-500/10 text-slate-400' }}">
                    {{ ucfirst($requestType) }}
                </span>
            </div>

            <div>
                <p class="text-sm text-slate-400">Request Status</p>

                <span class="inline-block mt-1 px-3 py-1 text-xs rounded-full
                    {{ $statusClasses[$planRequest->status] ?? 'bg-slate-500/10 text-slate-400' }}">
                    {{ ucfirst($planRequest->status) }}
                </span>
            </div>

            <div>
                <p class="text-sm text-slate-400">Admin Remarks</p>
                <p class="text-white font-medium">
                    {{ $planRequest->admin_remarks ?: 'No remarks' }}
                </p>
            </div>

        </div>

    </div>


    {{-- Customer Information --}}
    <div class="bg-slate-900 border border-slate-700 rounded-xl p-6">

        <h2 class="text-lg font-semibold text-white mb-5">
            Customer Information
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <p class="text-sm text-slate-400">Business Name</p>
                <p class="text-white font-medium">
                    {{ $planRequest->customer->business_name ?? 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">Owner Name</p>
                <p class="text-white font-medium">
                    {{ $planRequest->customer->owner_name ?? 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">Mobile Number</p>
                <p class="text-white font-medium">
                    {{ $planRequest->customer->user->mobile ?? 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">Email</p>
                <p class="text-white font-medium">
                    {{ $planRequest->customer->user->email ?? 'N/A' }}
                </p>
            </div>

        </div>

    </div>


    {{-- Selected Plan & Pricing --}}
    <div class="bg-slate-900 border border-slate-700 rounded-xl p-6">

        <h2 class="text-lg font-semibold text-white mb-5">
            Selected Plan & Pricing
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

            <div>
                <p class="text-sm text-slate-400">Selected Plan</p>
                <p class="text-white font-medium">
                    {{ $planRequest->plan->plan ?? 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">
                    Original Plan Price
                </p>
                <p class="text-white font-bold text-xl">
                    ₹{{ number_format($planPrice, 2) }}
                </p>
            </div>

        </div>

        <div class="border-t border-slate-700 pt-5 space-y-4">

            @if ($requestType === 'upgrade')

                <div class="flex justify-between gap-4">
                    <span class="text-slate-400">
                        Existing Plan
                    </span>

                    <span class="text-white font-semibold">
                        {{ $planRequest->upgradeFromSubscription?->plan?->plan ?? 'N/A' }}
                    </span>
                </div>

                <div class="flex justify-between gap-4">
                    <span class="text-slate-400">
                        Existing Plan Credit
                    </span>

                    <span class="text-green-400 font-semibold">
                        - ₹{{ number_format($upgradeCredit, 2) }}
                    </span>
                </div>

            @endif

            <div class="flex justify-between gap-4">
                <span class="text-slate-400">
                    Discount Amount
                </span>

                <span class="text-green-400 font-semibold">
                    - ₹{{ number_format($discountAmount, 2) }}
                </span>
            </div>

            <div>
                <p class="text-sm text-slate-400 mb-1">
                    Discount Reason
                </p>

                <p class="text-white">
                    {{ $planRequest->discount_reason ?: 'No discount applied' }}
                </p>
            </div>

            <div class="border-t border-slate-700 pt-4 flex justify-between items-center gap-4">

                <span class="text-white font-semibold">
                    Final Payable Amount
                </span>

                <span class="text-indigo-400 text-2xl font-bold">
                    ₹{{ number_format($finalPayable, 2) }}
                </span>

            </div>

        </div>

    </div>


    {{-- Payment Details --}}
    <div class="bg-slate-900 border border-slate-700 rounded-xl overflow-hidden">

        <div class="p-6 border-b border-slate-700 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <h2 class="text-lg font-semibold text-white">
                Payment Details
            </h2>

            @if (!$planRequest->payment && $planRequest->status === 'pending')

                <button type="button"
                        onclick="openPaymentModal()"
                        class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold rounded-lg">
                    + Record Payment
                </button>

            @endif

        </div>

        @if ($planRequest->payment)

            <div class="p-6">

                <div class="mb-5">
                    <span class="inline-block px-3 py-1 text-xs rounded-full bg-green-500/10 text-green-400">
                        Payment Recorded
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <p class="text-sm text-slate-400">Payment Amount</p>
                        <p class="text-green-400 text-xl font-bold">
                            ₹{{ number_format((float) $planRequest->payment->payment, 2) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-400">Payment Date</p>
                        <p class="text-white font-medium">
                            {{ $planRequest->payment->payment_date?->format('d M Y') ?? 'N/A' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-400">Payment Method</p>
                        <p class="text-white font-medium">
                            {{ $planRequest->payment->payment_method ?: 'N/A' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-400">Transaction Reference</p>
                        <p class="text-white font-medium break-all">
                            {{ $planRequest->payment->transaction_reference ?: 'N/A' }}
                        </p>
                    </div>

                </div>

            </div>

        @else

            <div class="p-6">
                <p class="text-slate-400">
                    No payment record found. Payment has not been recorded yet.
                </p>
            </div>

        @endif

    </div>


    {{-- Approval Action --}}
    @if ($planRequest->status === 'pending' && $planRequest->payment && !$planRequest->subscription)

        <div class="bg-slate-900 border border-slate-700 rounded-xl p-6">

            <h2 class="text-lg font-semibold text-white mb-2">
                Approve Plan Request
            </h2>

            <p class="text-sm text-slate-400 mb-5">
                Payment has been recorded. You can now approve this request
                and activate the customer subscription.
            </p>

            <div class="bg-indigo-500/10 border border-indigo-500/30 rounded-lg p-4 mb-5">

                <p class="text-sm text-indigo-300">
                    Subscription will start on the approval date.
                </p>

                <p class="text-sm text-slate-300 mt-1">
                    Duration:
                    {{ $planRequest->plan->duration_months }} Months
                </p>

            </div>

            <form method="POST"
                  action="{{ route('admin.plan-requests.approve', $planRequest->id) }}"
                  onsubmit="return confirm('Are you sure you want to approve this request and activate the subscription?');">

                @csrf

                <button type="submit"
                        class="px-6 py-3 bg-green-600 hover:bg-green-500 text-white font-semibold rounded-lg">
                    Approve Request & Activate Subscription
                </button>

            </form>

        </div>

    @endif


    {{-- Reject / Cancel Plan Request Actions --}}
    @if ($planRequest->status === 'pending' && !$planRequest->payment && !$planRequest->subscription)

        <div class="bg-slate-900 border border-slate-700 rounded-xl p-6">

            <h2 class="text-lg font-semibold text-white mb-2">
                Request Actions
            </h2>

            <p class="text-sm text-slate-400 mb-5">
                You can reject or cancel this pending request.
                These actions are available only before payment is recorded.
            </p>

            <div class="flex flex-col sm:flex-row gap-3">

                {{-- Reject Request --}}
                <form method="POST"
                      action="{{ route('admin.plan-requests.reject', $planRequest->id) }}"
                      onsubmit="return confirm('Are you sure you want to reject this plan request?');">

                    @csrf

                    <button type="submit"
                            class="w-full px-5 py-3 bg-red-600 hover:bg-red-500 text-white font-semibold rounded-lg">
                        Reject Request
                    </button>

                </form>

                {{-- Cancel Request --}}
                <form method="POST"
                      action="{{ route('admin.plan-requests.cancel', $planRequest->id) }}"
                      onsubmit="return confirm('Are you sure you want to cancel this plan request?');">

                    @csrf

                    <button type="submit"
                            class="w-full px-5 py-3 bg-slate-700 hover:bg-slate-600 text-white font-semibold rounded-lg">
                        Cancel Request
                    </button>

                </form>

            </div>

        </div>

    @endif


    {{-- Subscription Information --}}
    <div class="bg-slate-900 border border-slate-700 rounded-xl p-6">

        <h2 class="text-lg font-semibold text-white mb-5">
            Subscription Information
        </h2>

        @if ($planRequest->subscription)

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div>
                    <p class="text-sm text-slate-400">Start Date</p>
                    <p class="text-white font-medium">
                        {{ $planRequest->subscription->start_date?->format('d M Y') ?? 'N/A' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-400">End Date</p>
                    <p class="text-white font-medium">
                        {{ $planRequest->subscription->end_date?->format('d M Y') ?? 'N/A' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-400">Subscription Status</p>
                    <p class="text-white font-medium">
                        {{ ucfirst($planRequest->subscription->status) }}
                    </p>
                </div>

            </div>

        @else

            <p class="text-slate-400">
                No subscription created yet.
            </p>

        @endif

    </div>

</div>


{{-- ====================================================== --}}
{{-- PAYMENT ENTRY MODAL --}}
{{-- ====================================================== --}}

@if (!$planRequest->payment && $planRequest->status === 'pending')

    <div id="paymentModal"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4">

        <div class="w-full max-w-xl bg-slate-900 border border-slate-700 rounded-2xl shadow-2xl max-h-[90vh] overflow-y-auto">

            {{-- Modal Header --}}
            <div class="flex items-center justify-between p-6 border-b border-slate-700">

                <div>
                    <h2 class="text-xl font-bold text-white">
                        Record Customer Payment
                    </h2>

                    <p class="text-sm text-slate-400 mt-1">
                        Enter verified payment details.
                    </p>
                </div>

                <button type="button"
                        onclick="closePaymentModal()"
                        class="text-slate-400 hover:text-white text-2xl">
                    &times;
                </button>

            </div>


            {{-- Modal Form --}}
            <form method="POST"
                  action="{{ route('admin.plan-requests.payment.store', $planRequest->id) }}"
                  class="p-6 space-y-5">

                @csrf

                {{-- Original Price --}}
                <div>

                    <label class="block text-sm font-medium text-slate-300 mb-2">
                        {{ $requestType === 'upgrade' ? 'New Plan Price' : 'Original Plan Price' }}
                    </label>

                    <input type="text"
                           value="₹{{ number_format($planPrice, 2) }}"
                           readonly
                           class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-slate-400">

                </div>


                @if ($requestType === 'upgrade')

                    {{-- Existing Plan Credit --}}
                    <div>

                        <label class="block text-sm font-medium text-slate-300 mb-2">
                            Existing Plan Credit
                        </label>

                        <input type="text"
                               value="- ₹{{ number_format($upgradeCredit, 2) }}"
                               readonly
                               class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-green-400">

                    </div>

                @endif


                {{-- Discount Amount --}}
                <div>

                    <label for="discount_amount"
                           class="block text-sm font-medium text-slate-300 mb-2">
                        Discount Amount (₹)
                    </label>

                    <input type="number"
                           id="discount_amount"
                           name="discount_amount"
                           value="{{ old('discount_amount', $discountAmount) }}"
                           min="0"
                           max="{{ $basePayable }}"
                           step="0.01"
                           required
                           oninput="calculateFinalPayable()"
                           class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                    @error('discount_amount')
                        <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                    @enderror

                </div>


                {{-- Discount Reason --}}
                <div>

                    <label for="discount_reason"
                           class="block text-sm font-medium text-slate-300 mb-2">
                        Discount Reason (Optional)
                    </label>

                    <textarea id="discount_reason"
                              name="discount_reason"
                              rows="2"
                              maxlength="1000"
                              placeholder="Enter reason for discount..."
                              class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">{{ old('discount_reason', $planRequest->discount_reason) }}</textarea>

                    @error('discount_reason')
                        <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                    @enderror

                </div>


                {{-- Final Payable --}}
                <div class="bg-indigo-500/10 border border-indigo-500/30 rounded-xl p-4">

                    <p class="text-sm text-indigo-300">
                        Final Payable Amount
                    </p>

                    <p id="finalPayable"
                       class="text-3xl font-bold text-indigo-400 mt-1">
                        ₹{{ number_format($finalPayable, 2) }}
                    </p>

                    <p class="text-xs text-slate-400 mt-2">
                        @if ($requestType === 'upgrade')
                            New Plan Price - Existing Plan Credit - Discount Amount
                        @else
                            Original Price - Discount Amount
                        @endif
                    </p>

                </div>


                {{-- Payment Date --}}
                <div>

                    <label for="payment_date"
                           class="block text-sm font-medium text-slate-300 mb-2">
                        Payment Date
                    </label>

                    <input type="date"
                           id="payment_date"
                           name="payment_date"
                           value="{{ old('payment_date', now()->format('Y-m-d')) }}"
                           required
                           class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                    @error('payment_date')
                        <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                    @enderror

                </div>


                {{-- Payment Method --}}
                <div>

                    <label for="payment_method"
                           class="block text-sm font-medium text-slate-300 mb-2">
                        Payment Method
                    </label>

                    <select id="payment_method"
                            name="payment_method"
                            required
                            class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                        <option value="">Select Payment Method</option>

                        <option value="UPI" {{ old('payment_method') === 'UPI' ? 'selected' : '' }}>
                            UPI
                        </option>

                        <option value="Cash" {{ old('payment_method') === 'Cash' ? 'selected' : '' }}>
                            Cash
                        </option>

                        <option value="Bank Transfer" {{ old('payment_method') === 'Bank Transfer' ? 'selected' : '' }}>
                            Bank Transfer
                        </option>

                    </select>

                    @error('payment_method')
                        <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                    @enderror

                </div>


                {{-- Transaction Reference --}}
                <div>

                    <label for="transaction_reference"
                           class="block text-sm font-medium text-slate-300 mb-2">
                        Transaction Reference / UTR (Optional)
                    </label>

                    <input type="text"
                           id="transaction_reference"
                           name="transaction_reference"
                           value="{{ old('transaction_reference') }}"
                           maxlength="255"
                           placeholder="Enter UTR or transaction ID"
                           class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                    @error('transaction_reference')
                        <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                    @enderror

                </div>


                {{-- Modal Actions --}}
                <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 pt-4 border-t border-slate-700">

                    <button type="button"
                            onclick="closePaymentModal()"
                            class="px-5 py-3 bg-slate-700 hover:bg-slate-600 text-white font-semibold rounded-lg">
                        Cancel
                    </button>

                    <button type="submit"
                            class="px-5 py-3 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold rounded-lg">
                        Record Payment
                    </button>

                </div>

            </form>

        </div>

    </div>

@endif


{{-- ====================================================== --}}
{{-- PAYMENT MODAL JAVASCRIPT --}}
{{-- ====================================================== --}}

<script>
    const basePayable = {{ $basePayable }};

    function openPaymentModal() {
        const modal = document.getElementById('paymentModal');

        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }
    }

    function closePaymentModal() {
        const modal = document.getElementById('paymentModal');

        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }
    }

    function calculateFinalPayable() {
        const discountInput = document.getElementById('discount_amount');
        const payableElement = document.getElementById('finalPayable');

        if (!discountInput || !payableElement) {
            return;
        }

        let discount = parseFloat(discountInput.value) || 0;

        discount = Math.max(0, Math.min(discount, basePayable));

        const finalPayable = Math.max(0, basePayable - discount);

        payableElement.textContent = '₹' + finalPayable.toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    // Close modal when clicking outside
    document.addEventListener('click', function (event) {
        const modal = document.getElementById('paymentModal');

        if (modal && event.target === modal) {
            closePaymentModal();
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closePaymentModal();
        }
    });

    // Reopen modal if validation fails
    document.addEventListener('DOMContentLoaded', function () {

        @if ($errors->any())
            openPaymentModal();
        @endif

        calculateFinalPayable();
    });
</script>

@endsection
