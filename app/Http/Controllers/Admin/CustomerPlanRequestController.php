<?php

namespace App\Http\Controllers\Admin;
use App\Models\CustomerSubscription;
use App\Http\Controllers\Controller;
use App\Models\CustomerPlanRequest;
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

        // Search by business name, owner name or mobile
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

        // Filter by request status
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
        ]);

        return view('admin.plan-requests.show', compact('planRequest'));
    }

    // Record Customer Payment
    public function storePayment(Request $request, CustomerPlanRequest $planRequest)
    {
        return DB::transaction(function () use ($request, $planRequest) {

            // Lock request to prevent duplicate payment processing
            $lockedRequest = CustomerPlanRequest::whereKey($planRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Only pending requests can receive payment
            if ($lockedRequest->status !== 'pending') {
                return back()->with(
                    'error',
                    'Payment can only be recorded for pending requests.'
                );
            }

            // Prevent multiple payments for the same request
            if ($lockedRequest->payment()->exists()) {
                return back()->with(
                    'error',
                    'Payment has already been recorded for this request.'
                );
            }

            $planPrice = (float) $lockedRequest->plan_price;

            // Validate payment and discount details
            $validated = $request->validate([
                'discount_amount' => [
                    'required',
                    'numeric',
                    'min:0',
                    'max:' . $planPrice,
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

            // Calculate final payable amount on the server
            $discountAmount = (float) $validated['discount_amount'];

            $finalPayable = round($planPrice - $discountAmount, 2);

            // Save discount details in the request
            $lockedRequest->update([
                'discount_amount' => $discountAmount,
                'discount_reason' => $validated['discount_reason'] ?? null,
            ]);

            // Create exactly one payment for this request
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

            // Lock request to prevent duplicate approvals
            $lockedRequest = CustomerPlanRequest::whereKey($planRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Only pending requests can be approved
            if ($lockedRequest->status !== 'pending') {
                return back()->with(
                    'error',
                    'Only pending requests can be approved.'
                );
            }

            // Payment must be recorded before approval
            if (!$lockedRequest->payment()->exists()) {
                return back()->with(
                    'error',
                    'Please record and verify payment before approving this request.'
                );
            }

            // Prevent duplicate subscription
            if ($lockedRequest->subscription()->exists()) {
                return back()->with(
                    'error',
                    'Subscription already exists for this request.'
                );
            }

            // Load selected plan
            $lockedRequest->load('plan');

            $durationMonths = (int) $lockedRequest->plan->duration_months;

            if ($durationMonths < 1) {
                return back()->with(
                    'error',
                    'Invalid plan duration. Please check the selected plan.'
                );
            }

            /*
            // Subscription starts on Admin Approval Date
            $startDate = today();

            // Calculate subscription expiry date
            $endDate = $startDate->copy()
                ->addMonthsNoOverflow($durationMonths);
            */

            // Find the latest active subscription with a future or current end date
            $latestSubscription = CustomerSubscription::where(
                'customer_id',
                $lockedRequest->customer_id
            )
                ->where('status', 'active')
                ->whereDate('end_date', '>=', today())
                ->orderByDesc('end_date')
                ->lockForUpdate()
                ->first();

            // Renewal starts after the existing subscription ends.
            // Otherwise, a new subscription starts today.
            if ($latestSubscription) {
                $startDate = $latestSubscription->end_date->copy()->addDay();
            } else {
                $startDate = today();
            }

            // Calculate new subscription expiry date
            $endDate = $startDate->copy()
                ->addMonthsNoOverflow($durationMonths);
                
    
                // Create subscription
            $lockedRequest->subscription()->create([
                'customer_id' => $lockedRequest->customer_id,
                'plan_id' => $lockedRequest->plan_id,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'status' => 'active',
            ]);

            // Update request status
            $lockedRequest->update([
                'status' => 'approved',
            ]);

            return redirect()
                ->route('admin.plan-requests.show', $lockedRequest->id)
                ->with('success', 'Plan request approved and subscription activated successfully.');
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
