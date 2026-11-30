<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerPlanRequest;
use App\Models\CustomerSubscription;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerPlanRequestController extends Controller
{
    /**
     * Customer submits a new, renewal or upgrade plan request.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'plan_id' => [
                'required',
                'uuid',
                'exists:plans,id',
            ],
        ]);

        return DB::transaction(function () use ($validated) {

            $user = auth()->user();

            // Lock customer row to prevent concurrent pending requests.
            $customer = Customer::where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if (!$customer || !$customer->is_active) {
                return response()->json([
                    'success' => false,
                    'message' => 'Customer account is not available.',
                ], 403);
            }

            // Only one pending request is allowed per customer.
            $pendingRequest = CustomerPlanRequest::where(
                'customer_id',
                $customer->id
            )
                ->where('status', 'pending')
                ->exists();

            if ($pendingRequest) {
                return response()->json([
                    'success' => false,
                    'message' => 'You already have a pending plan request.',
                ], 409);
            }

            // Fetch selected active plan.
            $newPlan = Plan::whereKey($validated['plan_id'])
                ->where('is_active', true)
                ->first();

            if (!$newPlan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Selected plan is not available.',
                ], 422);
            }

            // Find current active subscription.
            $currentSubscription = CustomerSubscription::where(
                'customer_id',
                $customer->id
            )
                ->where('status', 'active')
                ->whereDate('start_date', '<=', today())
                ->whereDate('end_date', '>=', today())
                ->with('planRequest')
                ->orderByDesc('end_date')
                ->lockForUpdate()
                ->first();

            $requestType = 'new';
            $upgradeFromSubscriptionId = null;
            $upgradeCredit = 0;

            if ($currentSubscription) {

                // Same plan is not allowed while subscription is active.
                if ($currentSubscription->plan_id === $newPlan->id) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Your current plan is already active. Renewal is allowed only after subscription expiry.',
                    ], 422);
                }

                $oldPlanRequest = $currentSubscription->planRequest;

                if (!$oldPlanRequest) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Original subscription purchase details not found.',
                    ], 422);
                }

                // Original purchase price snapshot.
                $oldPlanPrice = (float) $oldPlanRequest->plan_price;

                // Actual amount paid after original discount.
                $oldDiscount = (float) (
                    $oldPlanRequest->discount_amount ?? 0
                );

                $upgradeCredit = round(
                    $oldPlanPrice - $oldDiscount,
                    2
                );

                $newPlanPrice = (float) $newPlan->price;

                // Lower-priced or equal-priced plan is not allowed.
                if ($newPlanPrice <= $oldPlanPrice) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Downgrade is not available. You can only upgrade to a higher-priced plan.',
                    ], 422);
                }

                // Higher-priced plan means upgrade.
                $requestType = 'upgrade';

                $upgradeFromSubscriptionId = $currentSubscription->id;
            }

            // Create request using server-calculated values only.
            $planRequest = CustomerPlanRequest::create([
                'customer_id' => $customer->id,
                'plan_id' => $newPlan->id,
                'plan_price' => $newPlan->price,
                'request_type' => $requestType,
                'upgrade_from_subscription_id' => $upgradeFromSubscriptionId,
                'upgrade_credit' => $upgradeCredit,
                'discount_amount' => 0,
                'discount_reason' => null,
                'status' => 'pending',
            ]);

            $payableBeforeDiscount = round(
                (float) $newPlan->price - $upgradeCredit,
                2
            );

            return response()->json([
                'success' => true,
                'message' => 'Plan request submitted successfully.',
                'data' => [
                    'request_id' => $planRequest->id,
                    'request_type' => $planRequest->request_type,
                    'status' => $planRequest->status,

                    'plan' => [
                        'id' => $newPlan->id,
                        'name' => $newPlan->plan,
                        'price' => $newPlan->price,
                        'duration_months' => $newPlan->duration_months,
                    ],

                    'upgrade' => [
                        'old_subscription_id' => $upgradeFromSubscriptionId,
                        'upgrade_credit' => $upgradeCredit,
                        'payable_before_discount' => $payableBeforeDiscount,
                    ],
                ],
            ], 201);
        });
    }
}
