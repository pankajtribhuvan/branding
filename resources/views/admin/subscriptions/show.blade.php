
@extends('admin.layouts.app')

@section('title', 'Subscription Details')

@section('content')

@php
    $isExpired = $subscription->status === 'expired'
        || (
            $subscription->status === 'active'
            && $subscription->end_date->lt(today())
        );

    $isUpcoming = $subscription->status === 'active'
        && !$isExpired
        && $subscription->end_date->lte(today()->copy()->addDays(30));

    $remainingDays = today()->diffInDays(
        $subscription->end_date,
        false
    );

    $payment = $subscription->planRequest?->payment;
@endphp

<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div>
            <h1 class="text-3xl font-bold text-slate-100">
                Subscription Details
            </h1>

            <p class="text-slate-400 mt-1">
                View customer subscription, plan and payment information.
            </p>
        </div>

        <a href="{{ route('admin.subscriptions.index') }}"
           class="inline-flex items-center justify-center px-4 py-2.5 bg-slate-700 hover:bg-slate-600 text-white rounded-lg">
            ← Back to Subscriptions
        </a>

    </div>

    {{-- Subscription Status --}}
    <div class="bg-slate-900 border border-slate-700 rounded-xl p-6">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div>
                <h2 class="text-xl font-semibold text-white">
                    {{ $subscription->customer?->business_name ?? 'N/A' }}
                </h2>

                <p class="text-slate-400 mt-1">
                    Subscription ID: {{ $subscription->id }}
                </p>
            </div>

            <div>
                @if ($subscription->status === 'cancelled')

                    <span class="px-4 py-2 text-sm rounded-full bg-slate-500/10 text-slate-400">
                        Cancelled
                    </span>

                @elseif ($isExpired)

                    <span class="px-4 py-2 text-sm rounded-full bg-red-500/10 text-red-400">
                        Expired
                    </span>

                @elseif ($isUpcoming)

                    <span class="px-4 py-2 text-sm rounded-full bg-yellow-500/10 text-yellow-400">
                        Upcoming Expiry
                    </span>

                @else

                    <span class="px-4 py-2 text-sm rounded-full bg-green-500/10 text-green-400">
                        Active
                    </span>

                @endif

            
               
                {{-- Cancel Subscription Form --}}
                @if (
                    $subscription->status === 'active' &&
                    !$subscription->end_date->lt(today())
                )
                    <form method="POST"
                        action="{{ route('admin.subscriptions.cancel', $subscription->id) }}"
                        onsubmit="return confirm('Are you sure you want to cancel this subscription? This action cannot be undone.')"
                        class="mt-4 space-y-4">

                        @csrf
                        @method('PATCH')

                        <div>
                            <label class="block text-sm text-slate-300 mb-2">
                                Cancellation Refund Option
                            </label>

                            <select name="refund_type"
                                    id="refund_type"
                                    class="w-full md:w-80 bg-slate-950 border border-slate-700 text-white rounded-lg px-4 py-2.5"
                                    required>

                                <option value="none"
                                    {{ old('refund_type', 'none') === 'none' ? 'selected' : '' }}>
                                    Cancel Without Refund
                                </option>

                                @if ($payment && !$payment->refund)
                                    <option value="refund"
                                        {{ old('refund_type') === 'refund' ? 'selected' : '' }}>
                                        Cancel With Refund
                                    </option>
                                @endif
                            </select>

                            @error('refund_type')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        @if ($payment && !$payment->refund)
                            <div id="refund_fields"
                                class="hidden bg-slate-950 border border-slate-700 rounded-xl p-5 space-y-4">

                                <div class="text-sm text-slate-400">
                                    Original Payment:
                                    <span class="text-white font-semibold">
                                        ₹{{ number_format((float) $payment->payment, 2) }}
                                    </span>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                                    <div>
                                        <label class="block text-sm text-slate-300 mb-2">
                                            Refund Amount (₹)
                                        </label>
                                        <input type="number"
                                            name="amount"
                                            id="refund_amount"
                                            min="0.01"
                                            max="{{ $payment->payment }}"
                                            step="0.01"
                                            value="{{ old('amount') }}"
                                            class="w-full bg-slate-900 border border-slate-700 text-white rounded-lg px-4 py-2.5">

                                        @error('amount')
                                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm text-slate-300 mb-2">
                                            Refund Date
                                        </label>
                                        <input type="date"
                                            name="refund_date"
                                            id="refund_date"
                                            value="{{ old('refund_date', today()->format('Y-m-d')) }}"
                                            class="w-full bg-slate-900 border border-slate-700 text-white rounded-lg px-4 py-2.5">

                                        @error('refund_date')
                                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm text-slate-300 mb-2">
                                            Refund Method
                                        </label>
                                        <select name="refund_method"
                                                id="refund_method"
                                                class="w-full bg-slate-900 border border-slate-700 text-white rounded-lg px-4 py-2.5">

                                            <option value="">Select Method</option>
                                            <option value="upi" {{ old('refund_method') === 'upi' ? 'selected' : '' }}>UPI</option>
                                            <option value="cash" {{ old('refund_method') === 'cash' ? 'selected' : '' }}>Cash</option>
                                            <option value="bank_transfer" {{ old('refund_method') === 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                        </select>

                                        @error('refund_method')
                                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm text-slate-300 mb-2">
                                            Transaction Reference
                                        </label>
                                        <input type="text"
                                            name="transaction_reference"
                                            value="{{ old('transaction_reference') }}"
                                            class="w-full bg-slate-900 border border-slate-700 text-white rounded-lg px-4 py-2.5"
                                            placeholder="Optional">
                                    </div>

                                    <div class="md:col-span-2">
                                        <label class="block text-sm text-slate-300 mb-2">
                                            Refund Reason
                                        </label>
                                        <textarea name="reason"
                                                id="refund_reason"
                                                rows="2"
                                                class="w-full bg-slate-900 border border-slate-700 text-white rounded-lg px-4 py-2.5">{{ old('reason') }}</textarea>

                                        @error('reason')
                                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="md:col-span-2">
                                        <label class="block text-sm text-slate-300 mb-2">
                                            Admin Remarks
                                        </label>
                                        <textarea name="remarks"
                                                rows="2"
                                                class="w-full bg-slate-900 border border-slate-700 text-white rounded-lg px-4 py-2.5"
                                                placeholder="Optional">{{ old('remarks') }}</textarea>

                                        @error('remarks')
                                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                </div>

                                <p class="text-yellow-400 text-sm">
                                    Note: Only one refund is allowed per payment. Even a partial refund cannot be refunded again later.
                                </p>
                            </div>
                        @endif

                        <button type="submit"
                                class="px-4 py-2 bg-red-600 hover:bg-red-500 text-white rounded-lg">
                            Cancel Subscription
                        </button>
                    </form>
                @endif


            
            </div>

        </div>

    </div>

    {{-- Customer Information --}}
    <div class="bg-slate-900 border border-slate-700 rounded-xl p-6">

        <h2 class="text-xl font-semibold text-white mb-5">
            Customer Information
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            <div>
                <p class="text-sm text-slate-400">Business Name</p>
                <p class="text-white font-medium mt-1">
                    {{ $subscription->customer?->business_name ?? 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">Owner Name</p>
                <p class="text-white font-medium mt-1">
                    {{ $subscription->customer?->owner_name ?? 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">Mobile Number</p>
                <p class="text-white font-medium mt-1">
                    {{ $subscription->customer?->user?->mobile ?? 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">Business Category</p>
                <p class="text-white font-medium mt-1">
                    {{ $subscription->customer?->category ?? 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">Taluka</p>
                <p class="text-white font-medium mt-1">
                    {{ $subscription->customer?->taluka ?? 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">District</p>
                <p class="text-white font-medium mt-1">
                    {{ $subscription->customer?->district ?? 'N/A' }}
                </p>
            </div>

        </div>

        <div class="mt-6 pt-5 border-t border-slate-700">

            <p class="text-sm text-slate-400">Customer Account Status</p>

            @if ($subscription->customer?->is_active)
                <span class="inline-flex mt-2 px-3 py-1 text-xs rounded-full bg-green-500/10 text-green-400">
                    Active
                </span>
            @else
                <span class="inline-flex mt-2 px-3 py-1 text-xs rounded-full bg-red-500/10 text-red-400">
                    Inactive
                </span>
            @endif

        </div>

    </div>

    {{-- Plan Information --}}
    <div class="bg-slate-900 border border-slate-700 rounded-xl p-6">

        <h2 class="text-xl font-semibold text-white mb-5">
            Plan Information
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            <div>
                <p class="text-sm text-slate-400">Plan Name</p>
                <p class="text-white font-medium mt-1">
                    {{ $subscription->plan?->plan ?? 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">Plan Price</p>
                <p class="text-white font-medium mt-1">
                    ₹{{ number_format((float) ($subscription->planRequest?->plan_price ?? 0), 2) }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">Duration</p>
                <p class="text-white font-medium mt-1">
                    {{ $subscription->plan?->duration_months ?? 'N/A' }}
                    {{ $subscription->plan ? 'Months' : '' }}
                </p>
            </div>

        </div>

    </div>

    {{-- Subscription Period --}}
    <div class="bg-slate-900 border border-slate-700 rounded-xl p-6">

        <h2 class="text-xl font-semibold text-white mb-5">
            Subscription Period
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div>
                <p class="text-sm text-slate-400">Start Date</p>
                <p class="text-white font-medium mt-1">
                    {{ $subscription->start_date->format('d M Y') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">End Date</p>
                <p class="text-white font-medium mt-1">
                    {{ $subscription->end_date->format('d M Y') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">Remaining Days</p>

                @if ($subscription->status === 'cancelled')
                    <p class="text-slate-400 font-medium mt-1">
                        Cancelled
                    </p>
                @elseif ($isExpired)
                    <p class="text-red-400 font-medium mt-1">
                        Expired
                    </p>
                @else
                    <p class="{{ $isUpcoming ? 'text-yellow-400' : 'text-green-400' }} font-medium mt-1">
                        {{ $remainingDays }} Days
                    </p>
                @endif

            </div>

        </div>

    </div>

    {{-- Payment Information --}}
    <div class="bg-slate-900 border border-slate-700 rounded-xl p-6">

        <h2 class="text-xl font-semibold text-white mb-5">
            Payment Information
        </h2>

        @if ($payment)

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                <div>
                    <p class="text-sm text-slate-400">Payment Amount</p>
                    <p class="text-green-400 font-semibold mt-1">
                        ₹{{ number_format((float) $payment->payment, 2) }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-400">Payment Date</p>
                    <p class="text-white font-medium mt-1">
                        {{ $payment->payment_date?->format('d M Y') ?? 'N/A' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-400">Payment Method</p>
                    <p class="text-white font-medium mt-1">
                        {{ $payment->payment_method }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-400">Transaction Reference</p>
                    <p class="text-white font-medium mt-1 break-all">
                        {{ $payment->transaction_reference ?? 'N/A' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-400">Original Plan Price</p>
                    <p class="text-white font-medium mt-1">
                        ₹{{ number_format((float) ($subscription->planRequest?->plan_price ?? 0), 2) }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-400">Discount Amount</p>
                    <p class="text-white font-medium mt-1">
                        ₹{{ number_format((float) ($subscription->planRequest?->discount_amount ?? 0), 2) }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-400">Discount Reason</p>
                    <p class="text-white font-medium mt-1">
                        {{ $subscription->planRequest?->discount_reason ?? 'N/A' }}
                    </p>
                </div>

            </div>
        
        
        @if ($payment->refund)
            <div class="mt-6 pt-5 border-t border-slate-700">

                <h3 class="text-lg font-semibold text-white mb-4">
                    Refund Information
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                    <div>
                        <p class="text-sm text-slate-400">Refund Amount</p>
                        <p class="text-red-400 font-semibold mt-1">
                            ₹{{ number_format((float) $payment->refund->amount, 2) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-400">Refund Date</p>
                        <p class="text-white font-medium mt-1">
                            {{ $payment->refund->refund_date->format('d M Y') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-400">Refund Method</p>
                        <p class="text-white font-medium mt-1">
                            {{ ucwords(str_replace('_', ' ', $payment->refund->refund_method)) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-400">Transaction Reference</p>
                        <p class="text-white font-medium mt-1 break-all">
                            {{ $payment->refund->transaction_reference ?? 'N/A' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-400">Refund Reason</p>
                        <p class="text-white font-medium mt-1">
                            {{ $payment->refund->reason }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-400">Admin Remarks</p>
                        <p class="text-white font-medium mt-1">
                            {{ $payment->refund->remarks ?? 'N/A' }}
                        </p>
                    </div>

                </div>
            </div>
        @endif


        @else

            <p class="text-slate-400">
                No payment record found for this subscription.
            </p>

        @endif

    </div>

    {{-- Plan Request Information --}}
    <div class="bg-slate-900 border border-slate-700 rounded-xl p-6">

        <h2 class="text-xl font-semibold text-white mb-5">
            Plan Request Information
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <p class="text-sm text-slate-400">Request ID</p>
                <p class="text-white font-medium mt-1 break-all">
                    {{ $subscription->customer_plan_request_id }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">Request Status</p>
                <p class="text-white font-medium mt-1">
                    {{ ucfirst($subscription->planRequest?->status ?? 'N/A') }}
                </p>
            </div>

        </div>

        @if ($subscription->planRequest?->admin_remarks)

            <div class="mt-5">
                <p class="text-sm text-slate-400">Admin Remarks</p>
                <p class="text-white mt-1">
                    {{ $subscription->planRequest->admin_remarks }}
                </p>
            </div>

        @endif

    </div>


    {{-- Subscription / Renewal History --}}
    <div class="bg-slate-900 border border-slate-700 rounded-xl p-6">

        <h2 class="text-xl font-semibold text-white mb-5">
            Subscription / Renewal History
        </h2>

        @php
            $subscriptionHistory = $subscription->customer?->subscriptions ?? collect();
            $subscriptionHistory = $subscriptionHistory->sortBy('start_date')->values();
        @endphp

        @if ($subscriptionHistory->isNotEmpty())

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">

                    <thead class="bg-slate-950 text-slate-300">
                        <tr>
                            <th class="px-4 py-3">#</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Plan</th>
                            <th class="px-4 py-3">Start Date</th>
                            <th class="px-4 py-3">End Date</th>
                            <th class="px-4 py-3">Payment</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-700">

                        @foreach ($subscriptionHistory as $index => $history)

                            @php
                                $isCurrent = $history->id === $subscription->id;

                                $isHistoryExpired = $history->status === 'expired'
                                    || (
                                        $history->status === 'active'
                                        && $history->end_date->lt(today())
                                    );

                                $historyPayment = $history->planRequest?->payment;
                            @endphp

                            <tr class="hover:bg-slate-800/60">

                                <td class="px-4 py-4 text-slate-300">
                                    {{ $index + 1 }}
                                </td>

                                <td class="px-4 py-4 text-white">
                                    {{ $index === 0 ? 'Initial' : 'Renewal ' . $index }}

                                    @if ($isCurrent)
                                        <span class="block text-xs text-indigo-400 mt-1">
                                            Currently Viewing
                                        </span>
                                    @endif
                                </td>

                                <td class="px-4 py-4 text-white">
                                    {{ $history->plan?->plan ?? 'N/A' }}
                                </td>

                                <td class="px-4 py-4 text-slate-300 whitespace-nowrap">
                                    {{ $history->start_date->format('d M Y') }}
                                </td>

                                <td class="px-4 py-4 text-slate-300 whitespace-nowrap">
                                    {{ $history->end_date->format('d M Y') }}
                                </td>

                                <td class="px-4 py-4 text-green-400 whitespace-nowrap">
                                    ₹{{ number_format((float) ($historyPayment?->payment ?? 0), 2) }}
                                </td>

                                <td class="px-4 py-4">

                                    @if ($history->status === 'cancelled')

                                        <span class="px-3 py-1 text-xs rounded-full bg-slate-500/10 text-slate-400">
                                            Cancelled
                                        </span>

                                    @elseif ($isHistoryExpired)

                                        <span class="px-3 py-1 text-xs rounded-full bg-red-500/10 text-red-400">
                                            Expired
                                        </span>

                                    @elseif ($history->status === 'active' && $history->start_date->gt(today()))

                                        <span class="px-3 py-1 text-xs rounded-full bg-blue-500/10 text-blue-400">
                                            Not Started
                                        </span>

                                    @else

                                        <span class="px-3 py-1 text-xs rounded-full bg-green-500/10 text-green-400">
                                            Active
                                        </span>

                                    @endif

                                </td>

                                <td class="px-4 py-4 whitespace-nowrap">

                                    @if (!$isCurrent)
                                        <a href="{{ route('admin.subscriptions.show', $history->id) }}"
                                        class="text-indigo-400 hover:text-indigo-300 font-medium">
                                            View Details
                                        </a>
                                    @else
                                        <span class="text-slate-500">Current</span>
                                    @endif

                                </td>

                            </tr>

                        @endforeach

                    </tbody>
                </table>
            </div>

        @else

            <p class="text-slate-400">
                No subscription history found.
            </p>

        @endif

    </div>


</div>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const refundType = document.getElementById('refund_type');
        const refundFields = document.getElementById('refund_fields');

        if (!refundType || !refundFields) {
            return;
        }

        const refundInputs = [
            document.getElementById('refund_amount'),
            document.getElementById('refund_date'),
            document.getElementById('refund_method'),
            document.getElementById('refund_reason'),
        ];

        function toggleRefundFields() {
            const showRefund = refundType.value === 'refund';

            refundFields.classList.toggle('hidden', !showRefund);

            refundInputs.forEach(function (input) {
                if (input) {
                    input.required = showRefund;
                }
            });
        }

        refundType.addEventListener('change', toggleRefundFields);

        toggleRefundFields();
    });
</script>


@endsection
