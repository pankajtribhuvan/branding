
@extends('admin.layouts.app')

@section('title', 'Manage Subscriptions')

@section('content')

<div class="space-y-6">

    {{-- Page Header --}}
    <div>
        <h1 class="text-3xl font-bold text-slate-100">
            Manage Subscriptions
        </h1>

        <p class="text-slate-400 mt-1">
            View and manage customer subscriptions.
        </p>
    </div>

    {{-- Search and Filters --}}
    <form method="GET"
          action="{{ route('admin.subscriptions.index') }}"
          class="bg-slate-900 border border-slate-700 rounded-xl p-4">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            {{-- Search --}}
            <div>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search business, owner, mobile..."
                    class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">
            </div>

            {{-- Subscription Status --}}
            <div>
                <select
                    name="status"
                    class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                    <option value="">All Subscription Status</option>

                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>
                        Expired
                    </option>

                    <option value="upcoming" {{ request('status') === 'upcoming' ? 'selected' : '' }}>
                        Upcoming Expiry (30 Days)
                    </option>

                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>
                        Cancelled
                    </option>

                </select>
            </div>

        </div>

        <div class="flex justify-end gap-3 mt-4">

            <a href="{{ route('admin.subscriptions.index') }}"
               class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white rounded-lg">
                Reset
            </a>

            <button type="submit"
                    class="px-5 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg">
                Search
            </button>

        </div>

    </form>

    {{-- Subscriptions Table --}}
    <div class="bg-slate-900 border border-slate-700 rounded-xl overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-slate-950 text-slate-300 text-sm">

                    <tr>
                        <th class="px-5 py-4">#</th>
                        <th class="px-5 py-4">Customer / Business</th>
                        <th class="px-5 py-4">Plan</th>
                        <th class="px-5 py-4">Mobile</th>
                        <th class="px-5 py-4">Start Date</th>
                        <th class="px-5 py-4">End Date</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-center">Actions</th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-slate-700 text-sm">

                    @forelse ($subscriptions as $subscription)

                        @php
                            $today = today();

                            $isCancelled = $subscription->status === 'cancelled';

                            $isExpired = $subscription->status === 'expired'
                                || (
                                    $subscription->status === 'active'
                                    && $subscription->end_date->lt($today)
                                );

                            $isNotStarted = $subscription->status === 'active'
                                && $subscription->start_date->gt($today)
                                && !$isExpired;

                            $isValid = $subscription->status === 'active'
                                && $subscription->start_date->lte($today)
                                && $subscription->end_date->gte($today);

                            $isUpcoming = $isValid
                                && $subscription->end_date->lte($today->copy()->addDays(30));

                            $remainingDays = $isValid
                                ? (int) $today->diffInDays($subscription->end_date, false)
                                : null;

                            $daysUntilStart = $isNotStarted
                                ? (int) $today->diffInDays($subscription->start_date, false)
                                : null;
                        @endphp

                        <tr class="hover:bg-slate-800/50">

                            {{-- Serial Number --}}
                            <td class="px-5 py-4 text-slate-400">
                                {{ $subscriptions->firstItem() + $loop->index }}
                            </td>

                            {{-- Customer Details --}}
                            <td class="px-5 py-4">

                                <div class="font-semibold text-white">
                                    {{ $subscription->customer?->business_name ?? 'N/A' }}
                                </div>

                                <div class="text-slate-400 mt-1">
                                    {{ $subscription->customer?->owner_name ?? 'N/A' }}
                                </div>

                            </td>

                            {{-- Plan --}}
                            <td class="px-5 py-4 text-slate-300">
                                {{ $subscription->plan?->plan ?? 'N/A' }}
                            </td>

                            {{-- Mobile --}}
                            <td class="px-5 py-4 text-slate-300 whitespace-nowrap">
                                {{ $subscription->customer?->user?->mobile ?? 'N/A' }}
                            </td>

                            {{-- Start Date --}}
                            <td class="px-5 py-4 text-slate-300 whitespace-nowrap">
                                {{ $subscription->start_date->format('d M Y') }}

                                @if ($isNotStarted)
                                    <div class="text-xs text-blue-400 mt-1">
                                        Starts in {{ $daysUntilStart }} days
                                    </div>
                                @endif
                            </td>

                            {{-- End Date --}}
                            <td class="px-5 py-4 whitespace-nowrap">

                                <div class="text-slate-300">
                                    {{ $subscription->end_date->format('d M Y') }}
                                </div>

                                @if ($isCancelled)

                                    <div class="text-xs text-slate-500 mt-1">
                                        Cancelled
                                    </div>

                                @elseif ($isExpired)

                                    <div class="text-xs text-red-400 mt-1">
                                        Expired
                                    </div>

                                @elseif ($isNotStarted)

                                    <div class="text-xs text-blue-400 mt-1">
                                        Not Started
                                    </div>

                                @else

                                    <div class="text-xs {{ $isUpcoming ? 'text-yellow-400' : 'text-green-400' }} mt-1">
                                        {{ $remainingDays }} days remaining
                                    </div>

                                @endif

                            </td>

                            {{-- Status --}}
                            <td class="px-5 py-4">

                                @if ($isCancelled)

                                    <span class="px-3 py-1 text-xs rounded-full bg-slate-500/10 text-slate-400">
                                        Cancelled
                                    </span>

                                @elseif ($isExpired)

                                    <span class="px-3 py-1 text-xs rounded-full bg-red-500/10 text-red-400">
                                        Expired
                                    </span>

                                @elseif ($isNotStarted)

                                    <span class="px-3 py-1 text-xs rounded-full bg-blue-500/10 text-blue-400">
                                        Not Started
                                    </span>

                                @elseif ($isUpcoming)

                                    <span class="px-3 py-1 text-xs rounded-full bg-yellow-500/10 text-yellow-400">
                                        Upcoming Expiry
                                    </span>

                                @else

                                    <span class="px-3 py-1 text-xs rounded-full bg-green-500/10 text-green-400">
                                        Active
                                    </span>

                                @endif

                            </td>

                            {{-- Actions --}}
                            <td class="px-5 py-4 text-center">

                                <a href="{{ route('admin.subscriptions.show', $subscription->id) }}"
                                   class="inline-flex px-3 py-2 rounded-lg bg-indigo-500/10 text-indigo-400 hover:bg-indigo-500/20">
                                    View Details
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8"
                                class="px-5 py-10 text-center text-slate-400">

                                No subscriptions found.

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if ($subscriptions->hasPages())

            <div class="p-4 border-t border-slate-700">
                {{ $subscriptions->links() }}
            </div>

        @endif

    </div>

</div>

@endsection
