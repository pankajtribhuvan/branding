<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomerPlanRequest;
use App\Models\CustomerSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerPlanRequestController extends Controller
{
    // Plan Requests Listing
    public function index(Request $request)
    {
        $query = CustomerPlanRequest::with([
            'customer.user',
            'plan',
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('customer', function ($customerQuery) use ($search) {
                $customerQuery->where('business_name', 'like', "%{$search}%")
                    ->orWhere('owner_name', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('mobile', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $requests = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.plan-requests.index', compact('requests'));
    }

    // View Plan Request Details
    public function show(CustomerPlanRequest $planRequest)
    {
        $planRequest->load([
            'customer.user',
            'plan',
            'payment',
            'subscription',
            'upgradeFromSubscription.plan',
        ]);

        return view('admin.plan-requests.show', compact('planRequest'));
    }

    // Record Customer Payment
    public function storePayment(Request $request, CustomerPlanRequest $planRequest)
    {
        return DB::transaction(function () use ($request, $planRequest) {

            $lockedRequest = CustomerPlanRequest::whereKey($planRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRequest->status !== 'pending') {
                return back()->with(
                    'error',
                    'Payment can only be recorded for pending requests.'
                );
            }

            if ($lockedRequest->payment()->exists()) {
                return back()->with(
                    'error',
                    'Payment has already been recorded for this request.'
                );
            }

            $planPrice = (float) $lockedRequest->plan_price;
            $upgradeCredit = (float) $lockedRequest->upgrade_credit;

            // Upgrade payable is the difference between plan prices.
            $basePayable = round($planPrice - $upgradeCredit, 2);

            if ($basePayable < 0) {
                return back()->with(
                    'error',
                    'Invalid upgrade amount. Please check the plan prices.'
                );
            }

            $validated = $request->validate([
                'discount_amount' => [
                    'required',
                    'numeric',
                    'min:0',
                    'max:' . $basePayable,
                ],
                'discount_reason' => [
                    'nullable',
                    'string',
                    'max:1000',
                ],
                'payment_date' => [
                    'required',
                    'date',
                ],
                'payment_method' => [
                    'required',
                    'in:UPI,Cash,Bank Transfer',
                ],
                'transaction_reference' => [
                    'nullable',
                    'string',
                    'max:255',
                ],
            ]);

            $discountAmount = (float) $validated['discount_amount'];

            $finalPayable = round($basePayable - $discountAmount, 2);

            $lockedRequest->update([
                'discount_amount' => $discountAmount,
                'discount_reason' => $validated['discount_reason'] ?? null,
            ]);

            $lockedRequest->payment()->create([
                'customer_id' => $lockedRequest->customer_id,
                'plan_id' => $lockedRequest->plan_id,
                'payment' => $finalPayable,
                'payment_date' => $validated['payment_date'],
                'payment_method' => $validated['payment_method'],
                'transaction_reference' => $validated['transaction_reference'] ?? null,
            ]);

            return redirect()
                ->route('admin.plan-requests.show', $lockedRequest->id)
                ->with('success', 'Payment recorded successfully.');
        });
    }

    // Approve Plan Request and Activate Subscription
    public function approve(CustomerPlanRequest $planRequest)
    {
        return DB::transaction(function () use ($planRequest) {

            $lockedRequest = CustomerPlanRequest::whereKey($planRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRequest->status !== 'pending') {
                return back()->with(
                    'error',
                    'Only pending requests can be approved.'
                );
            }

            // Payment must be recorded before approval.
            $payment = $lockedRequest->payment()->first();

            if (!$payment) {
                return back()->with(
                    'error',
                    'Please record and verify payment before approving this request.'
                );
            }

            if ($lockedRequest->subscription()->exists()) {
                return back()->with(
                    'error',
                    'Subscription already exists for this request.'
                );
            }

            $lockedRequest->load('plan');

            if (!$lockedRequest->plan) {
                return back()->with(
                    'error',
                    'Selected plan was not found.'
                );
            }

            $durationMonths = (int) $lockedRequest->plan->duration_months;

            if ($durationMonths < 1) {
                return back()->with(
                    'error',
                    'Invalid plan duration. Please check the selected plan.'
                );
            }

            // Verify payment amount against the server-calculated payable.
            $basePayable = round(
                (float) $lockedRequest->plan_price
                - (float) $lockedRequest->upgrade_credit,
                2
            );

            $expectedPayment = round(
                $basePayable - (float) $lockedRequest->discount_amount,
                2
            );

            if (
                $expectedPayment < 0 ||
                round((float) $payment->payment, 2) !== $expectedPayment
            ) {
                return back()->with(
                    'error',
                    'Payment amount does not match the calculated payable amount.'
                );
            }

            $startDate = today();

            // UPGRADE REQUEST
            if ($lockedRequest->request_type === 'upgrade') {

                $oldSubscription = CustomerSubscription::whereKey(
                    $lockedRequest->upgrade_from_subscription_id
                )
                    ->where('customer_id', $lockedRequest->customer_id)
                    ->lockForUpdate()
                    ->first();

                if (!$oldSubscription) {
                    return back()->with(
                        'error',
                        'Original subscription for this upgrade was not found.'
                    );
                }

                if (
                    $oldSubscription->status !== 'active' ||
                    $oldSubscription->start_date->gt(today()) ||
                    $oldSubscription->end_date->lt(today())
                ) {
                    return back()->with(
                        'error',
                        'Upgrade is not possible because the original subscription is no longer active.'
                    );
                }

                if (
                    (float) $lockedRequest->plan_price <=
                    (float) $lockedRequest->upgrade_credit
                ) {
                    return back()->with(
                        'error',
                        'Upgrade plan price must be higher than the existing plan price.'
                    );
                }

                // Preserve the original subscription validity.
                $startDate = $oldSubscription->start_date->copy();
                $endDate = $oldSubscription->end_date->copy();

                // Mark old subscription as upgraded.
                $oldSubscription->update([
                    'status' => 'upgraded',
                ]);

            } else {
                // NEW / RENEWAL REQUEST
                // Legacy requests with NULL request_type are also supported.

                $latestSubscription = CustomerSubscription::where(
                    'customer_id',
                    $lockedRequest->customer_id
                )
                    ->where('status', 'active')
                    ->whereDate('end_date', '>=', today())
                    ->orderByDesc('end_date')
                    ->lockForUpdate()
                    ->first();

                // Renewal starts one day after the current subscription ends.
                if ($latestSubscription) {
                    $startDate = $latestSubscription->end_date->copy()->addDay();
                }

                $endDate = $startDate->copy()
                    ->addMonthsNoOverflow($durationMonths);
            }


            // Create the new subscription.
            $lockedRequest->subscription()->create([
                'customer_id' => $lockedRequest->customer_id,
                'plan_id' => $lockedRequest->plan_id,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'status' => 'active',
            ]);

            $lockedRequest->update([
                'status' => 'approved',
            ]);

            return redirect()
                ->route('admin.plan-requests.show', $lockedRequest->id)
                ->with(
                    'success',
                    'Plan request approved and subscription activated successfully.'
                );
        });
    }

    // Reject Plan Request
    public function reject(CustomerPlanRequest $planRequest)
    {
        return DB::transaction(function () use ($planRequest) {

            $lockedRequest = CustomerPlanRequest::whereKey($planRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRequest->status !== 'pending') {
                return back()->with(
                    'error',
                    'Only pending requests can be rejected.'
                );
            }

            if ($lockedRequest->payment()->exists()) {
                return back()->with(
                    'error',
                    'Request cannot be rejected because payment is already recorded.'
                );
            }

            $lockedRequest->update([
                'status' => 'rejected',
            ]);

            return back()->with(
                'success',
                'Plan request rejected successfully.'
            );
        });
    }

    // Cancel Plan Request
    public function cancel(CustomerPlanRequest $planRequest)
    {
        return DB::transaction(function () use ($planRequest) {

            $lockedRequest = CustomerPlanRequest::whereKey($planRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRequest->status !== 'pending') {
                return back()->with(
                    'error',
                    'Only pending requests can be cancelled.'
                );
            }

            if ($lockedRequest->payment()->exists()) {
                return back()->with(
                    'error',
                    'Request cannot be cancelled because payment is already recorded.'
                );
            }

            $lockedRequest->update([
                'status' => 'cancelled',
            ]);

            return back()->with(
                'success',
                'Plan request cancelled successfully.'
            );
        });
    }
}
