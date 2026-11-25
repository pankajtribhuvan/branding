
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

            
                {{-- Cancel Subscription Button --}}
                @if (
                    $subscription->status === 'active' &&
                    !$subscription->end_date->lt(today())
                )
                    <form method="POST"
                          action="{{ route('admin.subscriptions.cancel', $subscription->id) }}"
                          onsubmit="return confirm('Are you sure you want to cancel this subscription immediately? Customer write access will be disabled.')"
                          class="mt-4">

                        @csrf
                        @method('PATCH')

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

</div>

@endsection
