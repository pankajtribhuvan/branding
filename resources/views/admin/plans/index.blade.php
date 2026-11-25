
@extends('admin.layouts.app')

@section('title', 'Manage Plans')

@section('content')

<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-slate-100">Manage Plans</h1>
            <p class="text-slate-400 mt-1">Create and manage subscription plans.</p>
        </div>

        <a href="{{ route('admin.plans.create') }}"
           class="inline-flex items-center justify-center px-5 py-3 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold rounded-lg">
            + Create Plan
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

    {{-- Search and Filter --}}
    <form method="GET" action="{{ route('admin.plans.index') }}"
          class="bg-slate-900 border border-slate-700 rounded-xl p-4">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div class="md:col-span-2">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search plan..."
                       class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">
            </div>

            <div>
                <select name="status"
                        class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">
                    <option value="">All Plans</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>
                        Active
                    </option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>
                        Inactive
                    </option>
                </select>
            </div>

        </div>

        <div class="flex justify-end gap-3 mt-4">
            <a href="{{ route('admin.plans.index') }}"
               class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white rounded-lg">
                Reset
            </a>

            <button type="submit"
                    class="px-5 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg">
                Search
            </button>
        </div>
    </form>

    {{-- Plans Table --}}
    <div class="bg-slate-900 border border-slate-700 rounded-xl overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-left">

                <thead class="bg-slate-950 text-slate-300 text-sm">
                    <tr>
                        <th class="px-5 py-4">#</th>
                        <th class="px-5 py-4">Plan</th>
                        <th class="px-5 py-4">Price</th>
                        <th class="px-5 py-4">Duration</th>
                        <th class="px-5 py-4">Photo Limit</th>
                        <th class="px-5 py-4">Video Limit</th>
                        <th class="px-5 py-4">Features</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-700 text-sm">

                    @forelse ($plans as $plan)
                        <tr class="hover:bg-slate-800/50">

                            <td class="px-5 py-4 text-slate-400">
                                {{ $plans->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-white">
                                {{ $plan->plan }}
                            </td>

                            <td class="px-5 py-4 text-slate-300">
                                ₹{{ number_format((float) $plan->price, 2) }}
                            </td>

                            <td class="px-5 py-4 text-slate-300 whitespace-nowrap">
                                {{ $plan->duration_months }} Months
                            </td>

                            <td class="px-5 py-4 text-slate-300">
                                {{ $plan->photo_limit }}
                            </td>

                            <td class="px-5 py-4 text-slate-300">
                                {{ $plan->video_limit }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex flex-wrap gap-1">

                                    @if ($plan->is_ads)
                                        <span class="px-2 py-1 text-xs rounded bg-indigo-500/20 text-indigo-300">Ads</span>
                                    @endif

                                    @if ($plan->is_inquiry_form)
                                        <span class="px-2 py-1 text-xs rounded bg-indigo-500/20 text-indigo-300">Inquiry</span>
                                    @endif

                                    @if ($plan->is_google_review)
                                        <span class="px-2 py-1 text-xs rounded bg-indigo-500/20 text-indigo-300">Google Review</span>
                                    @endif

                                    @if ($plan->is_wp_autoreply)
                                        <span class="px-2 py-1 text-xs rounded bg-indigo-500/20 text-indigo-300">WhatsApp Reply</span>
                                    @endif

                                    @if (!$plan->is_ads && !$plan->is_inquiry_form && !$plan->is_google_review && !$plan->is_wp_autoreply)
                                        <span class="text-slate-500">No extra features</span>
                                    @endif

                                </div>
                            </td>

                            <td class="px-5 py-4">
                                @if ($plan->is_active)
                                    <span class="px-3 py-1 text-xs rounded-full bg-green-500/10 text-green-400">
                                        Active
                                    </span>
                                @else
                                    <span class="px-3 py-1 text-xs rounded-full bg-red-500/10 text-red-400">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-2">

                                    {{-- Edit --}}
                                    <a href="{{ route('admin.plans.edit', $plan->id) }}"
                                       class="px-3 py-2 rounded-lg bg-indigo-500/10 text-indigo-400 hover:bg-indigo-500/20">
                                        Edit
                                    </a>

                                    {{-- Lock / Unlock --}}
                                    <form action="{{ route('admin.plans.toggle-status', $plan->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to {{ $plan->is_active ? 'lock' : 'unlock' }} this plan?');">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="px-3 py-2 rounded-lg {{ $plan->is_active ? 'bg-yellow-500/10 text-yellow-400 hover:bg-yellow-500/20' : 'bg-green-500/10 text-green-400 hover:bg-green-500/20' }}">
                                            {{ $plan->is_active ? 'Lock' : 'Unlock' }}
                                        </button>
                                    </form>

                                    {{-- Delete --}}
                                    <form action="{{ route('admin.plans.destroy', $plan->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this plan? This action cannot be undone.');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="px-3 py-2 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500/20">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-5 py-10 text-center text-slate-400">
                                No plans found.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        @if ($plans->hasPages())
            <div class="p-4 border-t border-slate-700">
                {{ $plans->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
