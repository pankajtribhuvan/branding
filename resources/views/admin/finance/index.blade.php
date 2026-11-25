
@extends('admin.layouts.app')

@section('title', 'Finance Overview')

@section('content')

<div class="space-y-8">

    {{-- Page Heading --}}
    <div>
        <h1 class="text-3xl font-bold text-white">
            Finance Overview
        </h1>

        <p class="mt-2 text-slate-400">
            Track collections, refunds and net revenue.
        </p>
    </div>

    {{-- Date Filter --}}
    <div class="bg-slate-900 border border-slate-700 rounded-2xl p-6">

        <form method="GET" action="{{ route('admin.finance.index') }}"
              class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5 items-end">

            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">
                    From Date
                </label>

                <input
                    type="date"
                    name="from_date"
                    value="{{ $fromDate }}"
                    required
                    class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-indigo-500"
                >
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">
                    To Date
                </label>

                <input
                    type="date"
                    name="to_date"
                    value="{{ $toDate }}"
                    required
                    class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-indigo-500"
                >
            </div>

            <div class="flex gap-3">
                <button
                    type="submit"
                    class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-5 py-3 rounded-xl transition"
                >
                    Apply Filter
                </button>

                <a
                    href="{{ route('admin.finance.index') }}"
                    class="flex-1 text-center bg-slate-800 hover:bg-slate-700 text-slate-300 font-medium px-5 py-3 rounded-xl transition"
                >
                    Reset
                </a>
            </div>

        </form>
    </div>

    {{-- Finance Statistics --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">

        {{-- Total Collection --}}
        <div class="bg-slate-900 border border-slate-700 rounded-2xl p-6">

            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-400">
                    Total Collection
                </p>

                <span class="text-2xl text-emerald-400">₹</span>
            </div>

            <h2 class="mt-4 text-3xl font-bold text-white">
                ₹{{ number_format((float) $totalCollection, 2) }}
            </h2>

            <p class="mt-2 text-xs text-slate-500">
                Payments received during selected period
            </p>

        </div>

        {{-- Total Refunds --}}
        <div class="bg-slate-900 border border-slate-700 rounded-2xl p-6">

            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-400">
                    Total Refunds
                </p>

                <span class="text-2xl text-rose-400">↩</span>
            </div>

            <h2 class="mt-4 text-3xl font-bold text-white">
                ₹{{ number_format((float) $totalRefunds, 2) }}
            </h2>

            <p class="mt-2 text-xs text-slate-500">
                Refunds given during selected period
            </p>

        </div>

        {{-- Net Collection --}}
        <div class="bg-slate-900 border border-slate-700 rounded-2xl p-6">

            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-400">
                    Net Collection
                </p>

                <span class="text-2xl text-indigo-400">₹</span>
            </div>

            <h2 class="mt-4 text-3xl font-bold text-white">
                ₹{{ number_format((float) $netCollection, 2) }}
            </h2>

            <p class="mt-2 text-xs text-slate-500">
                Total collection minus total refunds
            </p>

        </div>

    </div>

    {{-- Finance Information --}}
    <div class="bg-slate-900 border border-slate-700 rounded-2xl p-6">

        <h2 class="text-xl font-semibold text-white">
            Finance Summary
        </h2>

        <p class="mt-3 text-sm leading-6 text-slate-400">
            This overview displays payment collections and refunds
            independently based on their respective transaction dates.
            Cancelled subscriptions do not remove their original payments
            from the collection records.
        </p>

        <p class="mt-3 text-xs text-slate-500">
            Selected Period:
            {{ \Carbon\Carbon::parse($fromDate)->format('d M Y') }}
            -
            {{ \Carbon\Carbon::parse($toDate)->format('d M Y') }}
        </p>

    </div>

</div>

@endsection
