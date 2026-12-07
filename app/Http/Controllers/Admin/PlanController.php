<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PlanController extends Controller
{
    // Plan Listing
    public function index(Request $request)
    {
        $query = Plan::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('plan', 'like', "%{$search}%");
        }

        if ($request->status === 'active') {
            $query->where('is_active', true);
        } elseif ($request->status === 'inactive') {
            $query->where('is_active', false);
        }

        $plans = $query->latest()->paginate(10)->withQueryString();

        return view('admin.plans.index', compact('plans'));
    }

    // Create Plan Form
    public function create()
    {
        return view('admin.plans.create');
    }

    // Store Plan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'plan' => ['required', 'string', 'max:255', Rule::unique('plans', 'plan')],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'duration_months' => ['required', 'integer', Rule::in([3, 6, 12])],
            'max_sms_devices' => ['required', 'integer', Rule::in([1, 2, 3])],
            'photo_limit' => ['required', 'integer', 'min:0'],
            'video_limit' => ['required', 'integer', 'min:0'],
            'is_ads' => ['nullable', 'boolean'],
            'is_inquiry_form' => ['nullable', 'boolean'],
            'is_google_review' => ['nullable', 'boolean'],
            'is_wp_autoreply' => ['nullable', 'boolean'],
        ]);

        $validated['is_ads'] = $request->boolean('is_ads');
        $validated['is_inquiry_form'] = $request->boolean('is_inquiry_form');
        $validated['is_google_review'] = $request->boolean('is_google_review');
        $validated['is_wp_autoreply'] = $request->boolean('is_wp_autoreply');
        $validated['is_active'] = true;

        Plan::create($validated);

        return redirect()
            ->route('admin.plans.index')
            ->with('success', 'Plan created successfully.');
    }

    // Edit Plan Form
    public function edit(Plan $plan)
    {
        return view('admin.plans.edit', compact('plan'));
    }

    // Update Plan
    public function update(Request $request, Plan $plan)
    {
        $validated = $request->validate([
            'plan' => [
                'required',
                'string',
                'max:255',
                Rule::unique('plans', 'plan')->ignore($plan->id),
            ],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'duration_months' => ['required', 'integer', Rule::in([3, 6, 12])],
            'max_sms_devices' => ['required', 'integer', Rule::in([1, 2, 3])],
            'photo_limit' => ['required', 'integer', 'min:0'],
            'video_limit' => ['required', 'integer', 'min:0'],
            'is_ads' => ['nullable', 'boolean'],
            'is_inquiry_form' => ['nullable', 'boolean'],
            'is_google_review' => ['nullable', 'boolean'],
            'is_wp_autoreply' => ['nullable', 'boolean'],
        ]);

        $validated['is_ads'] = $request->boolean('is_ads');
        $validated['is_inquiry_form'] = $request->boolean('is_inquiry_form');
        $validated['is_google_review'] = $request->boolean('is_google_review');
        $validated['is_wp_autoreply'] = $request->boolean('is_wp_autoreply');

        $plan->update($validated);

        return redirect()
            ->route('admin.plans.index')
            ->with('success', 'Plan updated successfully.');
    }

    // Lock / Unlock Plan
    public function toggleStatus(Plan $plan)
    {
        $plan->update([
            'is_active' => !$plan->is_active,
        ]);

        $message = $plan->is_active
            ? 'Plan unlocked successfully.'
            : 'Plan locked successfully.';

        return redirect()
            ->route('admin.plans.index')
            ->with('success', $message);
    }

    // Delete Plan
    public function destroy(Plan $plan)
    {
        if ($plan->payments()->exists()) {
            return redirect()
                ->route('admin.plans.index')
                ->with('error', 'This plan cannot be deleted because payment records exist. You can lock this plan instead.');
        }

        $plan->delete();

        return redirect()
            ->route('admin.plans.index')
            ->with('success', 'Plan deleted successfully.');
    }
}
