
@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="space-y-8">

    {{-- Page Heading --}}
    <div>
        <h1 class="text-3xl font-bold text-white">
            Dashboard
        </h1>

        <p class="mt-2 text-slate-400">
            Welcome to your Branding administration panel.
        </p>
    </div>

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">

        {{-- Total Customers --}}
        <div class="bg-slate-900 border border-slate-700 rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-400">Total Customers</p>
                <span class="text-2xl text-indigo-400">♙</span>
            </div>

            <h2 class="mt-4 text-3xl font-bold text-white">
                {{ number_format($totalCustomers) }}
            </h2>

            <p class="mt-2 text-xs text-slate-500">
                Registered business customers
            </p>
        </div>

        {{-- Active Customers --}}
        <div class="bg-slate-900 border border-slate-700 rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-400">Active Customers</p>
                <span class="text-2xl text-indigo-400">✓</span>
            </div>

            <h2 class="mt-4 text-3xl font-bold text-white">
                {{ number_format($activeCustomers) }}
            </h2>

            <p class="mt-2 text-xs text-slate-500">
                Customers with active accounts
            </p>
        </div>

        {{-- Published Websites --}}
        <div class="bg-slate-900 border border-slate-700 rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-400">Published Websites</p>
                <span class="text-2xl text-indigo-400">◎</span>
            </div>

            <h2 class="mt-4 text-3xl font-bold text-white">
                {{ number_format($publishedWebsites) }}
            </h2>

            <p class="mt-2 text-xs text-slate-500">
                Publicly visible customer websites
            </p>
        </div>

        {{-- Total Plans --}}
        <div class="bg-slate-900 border border-slate-700 rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-400">Total Plans</p>
                <span class="text-2xl text-indigo-400">▤</span>
            </div>

            <h2 class="mt-4 text-3xl font-bold text-white">
                {{ number_format($totalPlans) }}
            </h2>

            <p class="mt-2 text-xs text-slate-500">
                Created subscription plans
            </p>
        </div>

        {{-- Total Payments --}}
        <div class="bg-slate-900 border border-slate-700 rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-400">Total Payments</p>
                <span class="text-2xl text-indigo-400">₹</span>
            </div>

            <h2 class="mt-4 text-3xl font-bold text-white">
                {{ number_format($totalPayments) }}
            </h2>

            <p class="mt-2 text-xs text-slate-500">
                Recorded payment transactions
            </p>
        </div>

        {{-- Active Subscriptions --}}
        <div class="bg-slate-900 border border-slate-700 rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-400">Active Subscriptions</p>
                <span class="text-2xl text-indigo-400">✓</span>
            </div>

            <h2 class="mt-4 text-3xl font-bold text-white">
                {{ number_format($activeSubscriptions) }}
            </h2>

            <p class="mt-2 text-xs text-slate-500">
                Currently valid subscriptions
            </p>
        </div>

        {{-- Expired Subscriptions --}}
        <div class="bg-slate-900 border border-slate-700 rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-400">Expired Subscriptions</p>
                <span class="text-2xl text-indigo-400">⌛</span>
            </div>

            <h2 class="mt-4 text-3xl font-bold text-white">
                {{ number_format($expiredSubscriptions) }}
            </h2>

            <p class="mt-2 text-xs text-slate-500">
                Subscriptions past their expiry date
            </p>
        </div>

        {{-- Upcoming Expiries --}}
        <div class="bg-slate-900 border border-slate-700 rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-400">Upcoming Expiries</p>
                <span class="text-2xl text-indigo-400">◷</span>
            </div>

            <h2 class="mt-4 text-3xl font-bold text-white">
                {{ number_format($upcomingExpiries) }}
            </h2>

            <p class="mt-2 text-xs text-slate-500">
                Subscriptions expiring within 30 days
            </p>
        </div>

        {{-- Pending Plan Requests --}}
        <div class="bg-slate-900 border border-slate-700 rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-400">Pending Plan Requests</p>
                <span class="text-2xl text-indigo-400">◷</span>
            </div>

            <h2 class="mt-4 text-3xl font-bold text-white">
                {{ number_format($pendingPlanRequests) }}
            </h2>

            <p class="mt-2 text-xs text-slate-500">
                Requests waiting for admin action
            </p>
        </div>

        {{-- Total Collection --}}
        <div class="bg-slate-900 border border-slate-700 rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-400">Total Collection</p>
                <span class="text-2xl text-indigo-400">₹</span>
            </div>

            <h2 class="mt-4 text-3xl font-bold text-white">
                ₹{{ number_format($totalCollection, 2) }}
            </h2>

            <p class="mt-2 text-xs text-slate-500">
                Total recorded payments
            </p>
        </div>

        {{-- Total Refunds --}}
        <div class="bg-slate-900 border border-slate-700 rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-400">Total Refunds</p>
                <span class="text-2xl text-indigo-400">↩</span>
            </div>

            <h2 class="mt-4 text-3xl font-bold text-white">
                ₹{{ number_format($totalRefunds, 2) }}
            </h2>

            <p class="mt-2 text-xs text-slate-500">
                Total amount refunded
            </p>
        </div>

        {{-- Net Collection --}}
        <div class="bg-slate-900 border border-slate-700 rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-400">Net Collection</p>
                <span class="text-2xl text-indigo-400">₹</span>
            </div>

            <h2 class="mt-4 text-3xl font-bold text-white">
                ₹{{ number_format($netCollection, 2) }}
            </h2>

            <p class="mt-2 text-xs text-slate-500">
                Collection after deducting refunds
            </p>
        </div>

    </div>

    {{-- Welcome Section --}}
    <div class="bg-slate-900 border border-slate-700 rounded-2xl p-6">

        <h2 class="text-xl font-semibold text-white">
            Branding Management
        </h2>

        <p class="mt-3 text-sm leading-6 text-slate-400">
            Manage your customers, subscription plans and payments
            from one centralized administration panel.
        </p>

    </div>

</div>

@endsection
