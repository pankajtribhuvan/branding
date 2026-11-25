
@extends('admin.layouts.app')

@section('title', 'Manage Customers')

@section('content')

<div class="space-y-6">

    {{-- Page Header --}}
    <div>
        <h1 class="text-3xl font-bold text-slate-100">
            Manage Customers
        </h1>

        <p class="text-slate-400 mt-1">
            View and manage registered customers.
        </p>
    </div>

    {{-- Search and Filters --}}
    <form method="GET"
          action="{{ route('admin.customers.index') }}"
          class="bg-slate-900 border border-slate-700 rounded-xl p-4">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            {{-- Search --}}
            <div>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search business, owner, mobile..."
                    class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">
            </div>

            {{-- Account Status --}}
            <div>
                <select
                    name="account_status"
                    class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                    <option value="">All Account Status</option>

                    <option value="active"
                        {{ request('account_status') === 'active' ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="inactive"
                        {{ request('account_status') === 'inactive' ? 'selected' : '' }}>
                        Inactive
                    </option>

                </select>
            </div>

            {{-- Website Status --}}
            <div>
                <select
                    name="website_status"
                    class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                    <option value="">All Website Status</option>

                    <option value="published"
                        {{ request('website_status') === 'published' ? 'selected' : '' }}>
                        Published
                    </option>

                    <option value="unpublished"
                        {{ request('website_status') === 'unpublished' ? 'selected' : '' }}>
                        Unpublished
                    </option>

                </select>
            </div>

        </div>

        <div class="flex justify-end gap-3 mt-4">

            <a href="{{ route('admin.customers.index') }}"
               class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white rounded-lg">
                Reset
            </a>

            <button type="submit"
                    class="px-5 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg">
                Search
            </button>

        </div>

    </form>

    {{-- Customers Table --}}
    <div class="bg-slate-900 border border-slate-700 rounded-xl overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-slate-950 text-slate-300 text-sm">

                    <tr>
                        <th class="px-5 py-4">#</th>
                        <th class="px-5 py-4">Customer / Business</th>
                        <th class="px-5 py-4">Mobile</th>
                        <th class="px-5 py-4">Location</th>
                        <th class="px-5 py-4">Category</th>
                        <th class="px-5 py-4">Account Status</th>
                        <th class="px-5 py-4">Website Status</th>
                        <th class="px-5 py-4 text-center">Actions</th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-slate-700 text-sm">

                    @forelse ($customers as $customer)

                        <tr class="hover:bg-slate-800/50">

                            {{-- Serial Number --}}
                            <td class="px-5 py-4 text-slate-400">
                                {{ $customers->firstItem() + $loop->index }}
                            </td>

                            {{-- Customer Details --}}
                            <td class="px-5 py-4">

                                <div class="font-semibold text-white">
                                    {{ $customer->business_name }}
                                </div>

                                <div class="text-slate-400 mt-1">
                                    {{ $customer->owner_name ?? 'N/A' }}
                                </div>

                                <div class="text-xs text-slate-500 mt-1">
                                    {{ $customer->slug }}
                                </div>

                            </td>

                            {{-- Mobile --}}
                            <td class="px-5 py-4 text-slate-300 whitespace-nowrap">
                                {{ $customer->user?->mobile ?? 'N/A' }}
                            </td>

                            {{-- Location --}}
                            <td class="px-5 py-4 text-slate-300">

                                <div>
                                    {{ $customer->taluka ?? 'N/A' }}
                                </div>

                                <div class="text-slate-500 mt-1">
                                    {{ $customer->district ?? '' }}
                                </div>

                            </td>

                            {{-- Category --}}
                            <td class="px-5 py-4 text-slate-300">
                                {{ $customer->category ?? 'N/A' }}
                            </td>

                            {{-- Account Status --}}
                            <td class="px-5 py-4">

                                @if ($customer->is_active)

                                    <span class="px-3 py-1 text-xs rounded-full bg-green-500/10 text-green-400">
                                        Active
                                    </span>

                                @else

                                    <span class="px-3 py-1 text-xs rounded-full bg-red-500/10 text-red-400">
                                        Inactive
                                    </span>

                                @endif

                            </td>

                            {{-- Website Status --}}
                            <td class="px-5 py-4">

                                @if ($customer->is_published)

                                    <span class="px-3 py-1 text-xs rounded-full bg-green-500/10 text-green-400">
                                        Published
                                    </span>

                                @else

                                    <span class="px-3 py-1 text-xs rounded-full bg-yellow-500/10 text-yellow-400">
                                        Unpublished
                                    </span>

                                @endif

                            </td>
                            {{-- Actions --}}
                            <td class="px-5 py-4 text-center">

                                <a href="{{ route('admin.customers.show', $customer->id) }}"
                                class="inline-flex px-3 py-2 rounded-lg bg-indigo-500/10 text-indigo-400 hover:bg-indigo-500/20">
                                    View Details
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8"
                                class="px-5 py-10 text-center text-slate-400">

                                No customers found.

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if ($customers->hasPages())

            <div class="p-4 border-t border-slate-700">
                {{ $customers->links() }}
            </div>

        @endif

    </div>

</div>

@endsection
