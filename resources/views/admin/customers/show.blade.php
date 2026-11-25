
@extends('admin.layouts.app')

@section('title', 'Customer Details')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-slate-100">
                Customer Details
            </h1>
            <p class="text-slate-400 mt-1">
                View customer profile, business and subscription information.
            </p>
        </div>

        <a href="{{ route('admin.customers.index') }}"
           class="inline-flex items-center justify-center px-5 py-3 bg-slate-700 hover:bg-slate-600 text-white font-semibold rounded-lg">
            ← Back to Customers
        </a>
    </div>

    {{-- Customer Profile --}}
    <div class="bg-slate-900 border border-slate-700 rounded-xl p-6">

        <h2 class="text-lg font-semibold text-white mb-5">
            Customer Profile
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <p class="text-sm text-slate-400">Business Name</p>
                <p class="text-white font-medium">
                    {{ $customer->business_name }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">Owner Name</p>
                <p class="text-white font-medium">
                    {{ $customer->owner_name ?: 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">Designation</p>
                <p class="text-white font-medium">
                    {{ $customer->designation ?: 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">Category</p>
                <p class="text-white font-medium">
                    {{ $customer->category ?: 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">Tagline</p>
                <p class="text-white font-medium">
                    {{ $customer->tagline ?: 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">Website Slug</p>
                <p class="text-white font-medium break-all">
                    {{ $customer->slug }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">Taluka</p>
                <p class="text-white font-medium">
                    {{ $customer->taluka ?: 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">District</p>
                <p class="text-white font-medium">
                    {{ $customer->district ?: 'N/A' }}
                </p>
            </div>

            <div class="md:col-span-2">
                <p class="text-sm text-slate-400">Address</p>
                <p class="text-white font-medium">
                    {{ $customer->address ?: 'N/A' }}
                </p>
            </div>

        </div>
    </div>

    {{-- Login Information --}}
    <div class="bg-slate-900 border border-slate-700 rounded-xl p-6">

        <h2 class="text-lg font-semibold text-white mb-5">
            Login Information
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <p class="text-sm text-slate-400">Customer Name</p>
                <p class="text-white font-medium">
                    {{ $customer->user?->name ?? 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">Mobile Number</p>
                <p class="text-white font-medium">
                    {{ $customer->user?->mobile ?? 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">Email</p>
                <p class="text-white font-medium">
                    {{ $customer->user?->email ?? 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-400">Registered Date</p>
                <p class="text-white font-medium">
                    {{ $customer->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                </p>
            </div>

        </div>
    </div>

    
    {{-- Account & Website Status --}}
    <div class="bg-slate-900 border border-slate-700 rounded-xl p-6">

        <h2 class="text-lg font-semibold text-white mb-5">
            Account & Website Status
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Customer Account --}}
            <div class="bg-slate-800/50 border border-slate-700 rounded-xl p-5">

                <p class="text-sm text-slate-400 mb-3">
                    Customer Account
                </p>

                <div class="flex flex-wrap items-center justify-between gap-3">

                    @if ($customer->is_active)
                        <span class="inline-block px-3 py-1 text-xs rounded-full bg-green-500/10 text-green-400">
                            Active
                        </span>
                    @else
                        <span class="inline-block px-3 py-1 text-xs rounded-full bg-red-500/10 text-red-400">
                            Inactive
                        </span>
                    @endif

                    <form method="POST"
                        action="{{ route('admin.customers.toggle-account-status', $customer->id) }}"
                        onsubmit="return confirm('Are you sure you want to {{ $customer->is_active ? 'deactivate' : 'activate' }} this customer account?');">
                        @csrf

                        <button type="submit"
                                class="px-4 py-2 text-sm font-semibold rounded-lg
                                {{ $customer->is_active
                                    ? 'bg-red-500/10 text-red-400 hover:bg-red-500/20'
                                    : 'bg-green-500/10 text-green-400 hover:bg-green-500/20' }}">

                            {{ $customer->is_active ? 'Deactivate Account' : 'Activate Account' }}

                        </button>
                    </form>

                </div>
            </div>

            {{-- Public Website --}}
            <div class="bg-slate-800/50 border border-slate-700 rounded-xl p-5">

                <p class="text-sm text-slate-400 mb-3">
                    Public Website
                </p>

                <div class="flex flex-wrap items-center justify-between gap-3">

                    @if ($customer->is_published)
                        <span class="inline-block px-3 py-1 text-xs rounded-full bg-green-500/10 text-green-400">
                            Published
                        </span>
                    @else
                        <span class="inline-block px-3 py-1 text-xs rounded-full bg-yellow-500/10 text-yellow-400">
                            Unpublished
                        </span>
                    @endif

                    <form method="POST"
                        action="{{ route('admin.customers.toggle-website-status', $customer->id) }}"
                        onsubmit="return confirm('Are you sure you want to {{ $customer->is_published ? 'unpublish' : 'publish' }} this website?');">
                        @csrf

                        <button type="submit"
                                class="px-4 py-2 text-sm font-semibold rounded-lg
                                {{ $customer->is_published
                                    ? 'bg-yellow-500/10 text-yellow-400 hover:bg-yellow-500/20'
                                    : 'bg-green-500/10 text-green-400 hover:bg-green-500/20' }}">

                            {{ $customer->is_published ? 'Unpublish Website' : 'Publish Website' }}

                        </button>
                    </form>

                </div>
            </div>

        </div>

    </div>


    {{-- Subscription History --}}
    <div class="bg-slate-900 border border-slate-700 rounded-xl overflow-hidden">

        <div class="p-6 border-b border-slate-700">
            <h2 class="text-lg font-semibold text-white">
                Subscription History
            </h2>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-slate-950 text-slate-300 text-sm">
                    <tr>
                        <th class="px-5 py-4">#</th>
                        <th class="px-5 py-4">Plan</th>
                        <th class="px-5 py-4">Start Date</th>
                        <th class="px-5 py-4">End Date</th>
                        <th class="px-5 py-4">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-700 text-sm">

                    @forelse ($customer->subscriptions as $subscription)

                        <tr class="hover:bg-slate-800/50">

                            <td class="px-5 py-4 text-slate-400">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-5 py-4 text-white font-medium">
                                {{ $subscription->plan?->plan ?? 'N/A' }}
                            </td>

                            <td class="px-5 py-4 text-slate-300 whitespace-nowrap">
                                {{ $subscription->start_date?->format('d M Y') ?? 'N/A' }}
                            </td>

                            <td class="px-5 py-4 text-slate-300 whitespace-nowrap">
                                {{ $subscription->end_date?->format('d M Y') ?? 'N/A' }}
                            </td>

                            <td class="px-5 py-4">
                                @if ($subscription->status === 'active')
                                    <span class="px-3 py-1 text-xs rounded-full bg-green-500/10 text-green-400">
                                        Active
                                    </span>
                                @else
                                    <span class="px-3 py-1 text-xs rounded-full bg-slate-500/10 text-slate-400">
                                        {{ ucfirst($subscription->status) }}
                                    </span>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-400">
                                No subscription records found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

    {{-- Payment History --}}
    <div class="bg-slate-900 border border-slate-700 rounded-xl overflow-hidden">

        <div class="p-6 border-b border-slate-700">
            <h2 class="text-lg font-semibold text-white">
                Payment History
            </h2>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-slate-950 text-slate-300 text-sm">
                    <tr>
                        <th class="px-5 py-4">#</th>
                        <th class="px-5 py-4">Plan</th>
                        <th class="px-5 py-4">Amount</th>
                        <th class="px-5 py-4">Payment Date</th>
                        <th class="px-5 py-4">Method</th>
                        <th class="px-5 py-4">Transaction Reference</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-700 text-sm">

                    @forelse ($customer->payments as $payment)

                        <tr class="hover:bg-slate-800/50">

                            <td class="px-5 py-4 text-slate-400">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-5 py-4 text-white font-medium">
                                {{ $payment->plan?->plan ?? 'N/A' }}
                            </td>

                            <td class="px-5 py-4 text-green-400 font-semibold whitespace-nowrap">
                                ₹{{ number_format((float) $payment->payment, 2) }}
                            </td>

                            <td class="px-5 py-4 text-slate-300 whitespace-nowrap">
                                {{ $payment->payment_date?->format('d M Y') ?? 'N/A' }}
                            </td>

                            <td class="px-5 py-4 text-slate-300">
                                {{ $payment->payment_method ?: 'N/A' }}
                            </td>

                            <td class="px-5 py-4 text-slate-300 break-all">
                                {{ $payment->transaction_reference ?: 'N/A' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-400">
                                No payment records found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

    {{-- Plan Request History --}}
    <div class="bg-slate-900 border border-slate-700 rounded-xl overflow-hidden">

        <div class="p-6 border-b border-slate-700">
            <h2 class="text-lg font-semibold text-white">
                Plan Request History
            </h2>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-slate-950 text-slate-300 text-sm">
                    <tr>
                        <th class="px-5 py-4">#</th>
                        <th class="px-5 py-4">Plan</th>
                        <th class="px-5 py-4">Original Price</th>
                        <th class="px-5 py-4">Discount</th>
                        <th class="px-5 py-4">Final Payable</th>
                        <th class="px-5 py-4">Request Date</th>
                        <th class="px-5 py-4">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-700 text-sm">

                    @forelse ($customer->planRequests as $planRequest)

                        <tr class="hover:bg-slate-800/50">

                            <td class="px-5 py-4 text-slate-400">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-5 py-4 text-white font-medium">
                                {{ $planRequest->plan?->plan ?? 'N/A' }}
                            </td>

                            <td class="px-5 py-4 text-slate-300 whitespace-nowrap">
                                ₹{{ number_format((float) $planRequest->plan_price, 2) }}
                            </td>

                            <td class="px-5 py-4 text-green-400 whitespace-nowrap">
                                ₹{{ number_format((float) $planRequest->discount_amount, 2) }}
                            </td>

                            <td class="px-5 py-4 text-indigo-400 font-semibold whitespace-nowrap">
                                ₹{{ number_format(
                                    (float) $planRequest->plan_price -
                                    (float) $planRequest->discount_amount,
                                    2
                                ) }}
                            </td>

                            <td class="px-5 py-4 text-slate-300 whitespace-nowrap">
                                {{ $planRequest->created_at?->format('d M Y') ?? 'N/A' }}
                            </td>

                            <td class="px-5 py-4">

                                @php
                                    $statusClasses = [
                                        'pending' => 'bg-yellow-500/10 text-yellow-400',
                                        'approved' => 'bg-green-500/10 text-green-400',
                                        'rejected' => 'bg-red-500/10 text-red-400',
                                        'cancelled' => 'bg-slate-500/10 text-slate-400',
                                    ];

                                    $statusClass = $statusClasses[$planRequest->status]
                                        ?? 'bg-slate-500/10 text-slate-400';
                                @endphp

                                <span class="px-3 py-1 text-xs rounded-full {{ $statusClass }}">
                                    {{ ucfirst($planRequest->status) }}
                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-slate-400">
                                No plan request records found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

</div>

@endsection
