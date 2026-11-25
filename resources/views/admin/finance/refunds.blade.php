
@extends('admin.layouts.app')

@section('title', 'Refunds')

@section('content')

<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-slate-100">Refunds</h1>
            <p class="text-slate-400 mt-1">View all refunds issued to customers.</p>
        </div>

        <a href="{{ route('admin.finance.refunds.pdf', request()->query()) }}"
           class="inline-flex items-center justify-center px-5 py-3 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold rounded-lg">
            Download PDF
        </a>
    </div>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="bg-green-500/10 border border-green-500/30 text-green-400 rounded-lg p-4">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-500/10 border border-red-500/30 text-red-400 rounded-lg p-4">
            {{ session('error') }}
        </div>
    @endif

    {{-- Search and Filters --}}
    <form method="GET"
          action="{{ route('admin.finance.refunds') }}"
          class="bg-slate-900 border border-slate-700 rounded-xl p-4">

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">

            {{-- Search --}}
            <div class="xl:col-span-2">
                <label class="block text-sm text-slate-400 mb-2">Search Customer</label>
                <input type="text"
                       name="search"
                       value="{{ $filters['search'] ?? '' }}"
                       placeholder="Business name, owner name or mobile..."
                       class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">
            </div>

            {{-- From Date --}}
            <div>
                <label class="block text-sm text-slate-400 mb-2">From Date</label>
                <input type="date"
                       name="from_date"
                       value="{{ $filters['from_date'] ?? '' }}"
                       class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">
            </div>

            {{-- To Date --}}
            <div>
                <label class="block text-sm text-slate-400 mb-2">To Date</label>
                <input type="date"
                       name="to_date"
                       value="{{ $filters['to_date'] ?? '' }}"
                       class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">
            </div>

            {{-- Refund Method --}}
            <div>
                <label class="block text-sm text-slate-400 mb-2">Refund Method</label>
                <select name="refund_method"
                        class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">
                    <option value="">All Methods</option>
                    <option value="upi" {{ ($filters['refund_method'] ?? '') === 'upi' ? 'selected' : '' }}>
                        UPI
                    </option>
                    <option value="cash" {{ ($filters['refund_method'] ?? '') === 'cash' ? 'selected' : '' }}>
                        Cash
                    </option>
                    <option value="bank_transfer" {{ ($filters['refund_method'] ?? '') === 'bank_transfer' ? 'selected' : '' }}>
                        Bank Transfer
                    </option>
                </select>
            </div>

        </div>

        {{-- Filter Actions --}}
        <div class="flex flex-wrap justify-end gap-3 mt-4">
            <a href="{{ route('admin.finance.refunds') }}"
               class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white rounded-lg">
                Reset
            </a>

            <button type="submit"
                    class="px-5 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg">
                Apply Filters
            </button>
        </div>

    </form>

    {{-- Refunds Table --}}
    <div class="bg-slate-900 border border-slate-700 rounded-xl overflow-hidden">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 px-5 py-4 border-b border-slate-700">
            <h2 class="text-lg font-semibold text-white">Refund History</h2>
            <p class="text-sm text-slate-400">
                Total Records: {{ $refunds->total() }}
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">

                <thead class="bg-slate-950 text-slate-300 text-sm">
                    <tr>
                        <th class="px-5 py-4">#</th>
                        <th class="px-5 py-4">Refund Date</th>
                        <th class="px-5 py-4">Business</th>
                        <th class="px-5 py-4">Owner</th>
                        <th class="px-5 py-4">Mobile</th>
                        <th class="px-5 py-4">Plan</th>
                        <th class="px-5 py-4">Original Payment</th>
                        <th class="px-5 py-4">Refund Amount</th>
                        <th class="px-5 py-4">Method</th>
                        <th class="px-5 py-4">Reason</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-700 text-sm">

                    @forelse ($refunds as $refund)
                        <tr class="hover:bg-slate-800/50">

                            <td class="px-5 py-4 text-slate-400">
                                {{ $refunds->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4 text-slate-300 whitespace-nowrap">
                                {{ $refund->refund_date?->format('d M Y') ?? '-' }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-white">
                                {{ $refund->payment?->customer?->business_name ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-slate-300">
                                {{ $refund->payment?->customer?->owner_name ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-slate-300 whitespace-nowrap">
                                {{ $refund->payment?->customer?->user?->mobile ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-slate-300">
                                {{ $refund->payment?->plan?->plan ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-slate-300 whitespace-nowrap">
                                ₹{{ number_format((float) ($refund->payment?->payment ?? 0), 2) }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-red-400 whitespace-nowrap">
                                ₹{{ number_format((float) $refund->amount, 2) }}
                            </td>

                            <td class="px-5 py-4">
                                @php
                                    $methodLabels = [
                                        'upi' => 'UPI',
                                        'cash' => 'Cash',
                                        'bank_transfer' => 'Bank Transfer',
                                    ];
                                @endphp

                                <span class="px-3 py-1 text-xs rounded-full bg-red-500/10 text-red-300 whitespace-nowrap">
                                    {{ $methodLabels[$refund->refund_method] ?? ucfirst(str_replace('_', ' ', $refund->refund_method ?? '')) }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-slate-400 max-w-xs">
                                <span title="{{ $refund->reason }}">
                                    {{ \Illuminate\Support\Str::limit($refund->reason, 50) ?: '-' }}
                                </span>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-5 py-10 text-center text-slate-400">
                                No refund records found.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        @if ($refunds->hasPages())
            <div class="p-4 border-t border-slate-700">
                {{ $refunds->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
