
@extends('admin.layouts.app')

@section('title', 'Customer Plan Requests')

@section('content')

<div class="space-y-6">

    {{-- Page Header --}}
    <div>
        <h1 class="text-3xl font-bold text-slate-100">
            Customer Plan Requests
        </h1>
        <p class="text-slate-400 mt-1">
            Manage customer subscription plan requests.
        </p>
    </div>

    {{-- Search and Filter --}}
    <form method="GET"
          action="{{ route('admin.plan-requests.index') }}"
          class="bg-slate-900 border border-slate-700 rounded-xl p-4">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div class="md:col-span-2">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search business, owner or mobile..."
                       class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">
            </div>

            <div>
                <select name="status"
                        class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                    <option value="">All Requests</option>

                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>
                        Pending
                    </option>

                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>
                        Approved
                    </option>

                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>
                        Rejected
                    </option>

                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>
                        Cancelled
                    </option>

                </select>
            </div>

        </div>

        <div class="flex justify-end gap-3 mt-4">

            <a href="{{ route('admin.plan-requests.index') }}"
               class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white rounded-lg">
                Reset
            </a>

            <button type="submit"
                    class="px-5 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg">
                Search
            </button>

        </div>
    </form>

    {{-- Requests Table --}}
    <div class="bg-slate-900 border border-slate-700 rounded-xl overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-slate-950 text-slate-300 text-sm">
                    <tr>
                        <th class="px-5 py-4">#</th>
                        <th class="px-5 py-4">Customer</th>
                        <th class="px-5 py-4">Business</th>
                        <th class="px-5 py-4">Selected Plan</th>
                        <th class="px-5 py-4">Request Type</th>
                        <th class="px-5 py-4">Plan Price</th>
                        <th class="px-5 py-4">Request Date</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-700 text-sm">

                    @forelse ($requests as $planRequest)

                        <tr class="hover:bg-slate-800/50">

                            {{-- ID --}}
                            <td class="px-5 py-4 text-slate-400">
                                {{ $requests->firstItem() + $loop->index }}
                            </td>

                            {{-- Customer --}}
                            <td class="px-5 py-4">

                                <div class="font-semibold text-white">
                                    {{ $planRequest->customer->owner_name ?? 'N/A' }}
                                </div>

                                <div class="text-slate-400 text-xs mt-1">
                                    {{ $planRequest->customer->user->mobile ?? 'N/A' }}
                                </div>

                            </td>

                            {{-- Business --}}
                            <td class="px-5 py-4 text-slate-300">
                                {{ $planRequest->customer->business_name ?? 'N/A' }}
                            </td>

                            {{-- Plan --}}
                            <td class="px-5 py-4 text-white font-semibold">
                                {{ $planRequest->plan->plan ?? 'N/A' }}
                            </td>

                            <td class="px-5 py-4">
                                @php
                                    $requestType = $planRequest->request_type ?: 'new';

                                    $requestTypeClasses = [
                                        'new' => 'bg-blue-500/10 text-blue-400',
                                        'renewal' => 'bg-purple-500/10 text-purple-400',
                                        'upgrade' => 'bg-indigo-500/10 text-indigo-400',
                                    ];
                                @endphp

                                <span class="px-3 py-1 text-xs rounded-full {{ $requestTypeClasses[$requestType] ?? 'bg-slate-500/10 text-slate-400' }}">
                                    {{ ucfirst($requestType) }}
                                </span>
                            </td>

                            {{-- Price --}}
                            <td class="px-5 py-4 text-slate-300">
                                ₹{{ number_format((float) $planRequest->plan_price, 2) }}
                            </td>

                            {{-- Request Date --}}
                            <td class="px-5 py-4 text-slate-300">
                                {{ $planRequest->created_at?->format('d M Y') ?? 'N/A' }}
                            </td>

                            {{-- Status --}}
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
                            {{-- Actions --}}
                            <td class="px-5 py-4 text-center">
                                <a href="{{ route('admin.plan-requests.show', $planRequest->id) }}"
                                class="inline-flex items-center px-4 py-2 rounded-lg bg-indigo-500/10 text-indigo-400 hover:bg-indigo-500/20">
                                    View
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9"
                                class="px-5 py-10 text-center text-slate-400">
                                No plan requests found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if ($requests->hasPages())

            <div class="p-4 border-t border-slate-700">
                {{ $requests->links() }}
            </div>

        @endif

    </div>

</div>

@endsection
