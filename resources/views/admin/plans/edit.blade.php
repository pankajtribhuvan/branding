
@extends('admin.layouts.app')

@section('title', 'Edit Plan')

@section('content')

<div class="max-w-4xl mx-auto">

    {{-- Page Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-3xl font-bold text-slate-100">Edit Plan</h1>
            <p class="text-slate-400 mt-1">Update subscription plan details and features.</p>
        </div>

        <a href="{{ route('admin.plans.index') }}"
           class="px-4 py-2 rounded-lg bg-slate-700 text-white hover:bg-slate-600">
            Back
        </a>
    </div>

    {{-- Edit Form --}}
    <form action="{{ route('admin.plans.update', $plan->id) }}"
          method="POST"
          class="bg-slate-900 border border-slate-700 rounded-2xl p-6 space-y-6">

        @csrf
        @method('PUT')

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 rounded-lg p-4">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Basic Details --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            {{-- Plan Name --}}
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">
                    Plan Name / Number *
                </label>

                <input type="text"
                       name="plan"
                       value="{{ old('plan', $plan->plan) }}"
                       required
                       class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">
            </div>

            {{-- Price --}}
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">
                    Price (₹) *
                </label>

                <input type="number"
                       name="price"
                       value="{{ old('price', $plan->price) }}"
                       min="0"
                       step="0.01"
                       required
                       class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">
            </div>

            {{-- Duration --}}
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">
                    Plan Duration *
                </label>

                <select name="duration_months"
                        required
                        class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                    <option value="3"
                        {{ old('duration_months', $plan->duration_months) == 3 ? 'selected' : '' }}>
                        3 Months
                    </option>

                    <option value="6"
                        {{ old('duration_months', $plan->duration_months) == 6 ? 'selected' : '' }}>
                        6 Months
                    </option>

                    <option value="12"
                        {{ old('duration_months', $plan->duration_months) == 12 ? 'selected' : '' }}>
                        12 Months
                    </option>

                </select>
            </div>

            {{-- Photo Limit --}}
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">
                    Photo Limit *
                </label>

                <input type="number"
                       name="photo_limit"
                       value="{{ old('photo_limit', $plan->photo_limit) }}"
                       min="0"
                       required
                       class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">
            </div>

            {{-- Video Limit --}}
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">
                    Video Limit *
                </label>

                <input type="number"
                       name="video_limit"
                       value="{{ old('video_limit', $plan->video_limit) }}"
                       min="0"
                       required
                       class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">
            </div>
            {{-- Maximum SMS Devices --}}
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">
                    Maximum SMS Devices *
                </label>

                <select name="max_sms_devices" required
                        class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:border-indigo-500 focus:outline-none">

                    <option value="1" {{ old('max_sms_devices', $plan->max_sms_devices) == 1 ? 'selected' : '' }}>
                        1 Device
                    </option>

                    <option value="2" {{ old('max_sms_devices', $plan->max_sms_devices) == 2 ? 'selected' : '' }}>
                            2 Devices
                    </option>

                    <option value="3" {{ old('max_sms_devices', $plan->max_sms_devices) == 3 ? 'selected' : '' }}>
                        3 Devices
                    </option>

                </select>

                <p class="text-xs text-slate-400 mt-1">
                    Maximum number of devices allowed for SMS Module.
                </p>
            </div>

        </div>

        {{-- Features --}}
        <div class="border-t border-slate-700 pt-5">

            <h2 class="text-lg font-semibold text-white mb-4">
                Plan Features
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                @php
                    $features = [
                        'is_ads' => 'Advertisements',
                        'is_inquiry_form' => 'Inquiry Form',
                        'is_google_review' => 'Google Review',
                        'is_wp_autoreply' => 'WhatsApp Auto Reply',
                    ];
                @endphp

                @foreach ($features as $field => $label)

                    <label class="flex items-center gap-3 bg-slate-950 border border-slate-700 rounded-lg p-4 cursor-pointer">

                        <input type="checkbox"
                               name="{{ $field }}"
                               value="1"
                               {{ old($field, $plan->$field) ? 'checked' : '' }}
                               class="w-4 h-4 rounded border-slate-600 text-indigo-600 focus:ring-indigo-500">

                        <span class="text-slate-300">
                            {{ $label }}
                        </span>

                    </label>

                @endforeach

            </div>
        </div>

        {{-- Actions --}}
        <div class="flex justify-end gap-3 border-t border-slate-700 pt-5">

            <a href="{{ route('admin.plans.index') }}"
               class="px-5 py-2.5 rounded-lg bg-slate-700 text-white hover:bg-slate-600">
                Cancel
            </a>

            <button type="submit"
                    class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-500">
                Update Plan
            </button>

        </div>

    </form>

</div>

@endsection
