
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
                <p class="text-sm font-medium text-slate-400">
                    Total Customers
                </p>
                <span class="text-2xl text-indigo-400">♙</span>
            </div>

            <h2 class="mt-4 text-3xl font-bold text-white">
                {{ number_format($totalCustomers) }}
            </h2>

            <p class="mt-2 text-xs text-slate-500">
                Registered business customers
            </p>
        </div>

        {{-- Total Plans --}}
        <div class="bg-slate-900 border border-slate-700 rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-400">
                    Total Plans
                </p>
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
                <p class="text-sm font-medium text-slate-400">
                    Total Payments
                </p>
                <span class="text-2xl text-indigo-400">₹</span>
            </div>

            <h2 class="mt-4 text-3xl font-bold text-white">
                {{ number_format($totalPayments) }}
            </h2>

            <p class="mt-2 text-xs text-slate-500">
                Recorded payment transactions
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
