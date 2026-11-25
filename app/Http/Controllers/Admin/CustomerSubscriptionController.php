<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomerPayment;
use App\Models\CustomerRefund;
use App\Models\CustomerSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CustomerSubscriptionController extends Controller
{
    // Subscription Listing
    public function index(Request $request)
    {
        $today = today();
        $upcomingDate = $today->copy()->addDays(30);

        $query = CustomerSubscription::with([
            'customer.user',
            'plan',
            'planRequest.payment',
        ]);

        // Search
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

        // Status Filter
        if ($request->status === 'active') {

            // Currently valid subscriptions only
            $query->where('status', 'active')
                ->whereDate('start_date', '<=', $today)
                ->whereDate('end_date', '>=', $today);

        } elseif ($request->status === 'expired') {

            // Explicitly expired OR active subscriptions whose end date has passed
            $query->where(function ($q) use ($today) {
                $q->where('status', 'expired')
                    ->orWhere(function ($subQuery) use ($today) {
                        $subQuery->where('status', 'active')
                            ->whereDate('end_date', '<', $today);
                    });
            });

        } elseif ($request->status === 'cancelled') {

            $query->where('status', 'cancelled');

        } elseif ($request->status === 'upcoming') {

            // Currently valid subscriptions expiring within the next 30 days
            $query->where('status', 'active')
                ->whereDate('start_date', '<=', $today)
                ->whereDate('end_date', '>=', $today)
                ->whereDate('end_date', '<=', $upcomingDate);
        }

        $subscriptions = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.subscriptions.index', compact('subscriptions'));
    }

    
    // Subscription Details
    public function show(CustomerSubscription $subscription)
    {
        $subscription->load([
            'customer.user',
            'customer.subscriptions' => function ($query) {
                $query->with([
                    'plan',
                    'planRequest.payment.refund',
                    'refund',
                ])->orderBy('start_date', 'asc')
                ->orderBy('created_at', 'asc');
            },
            'plan',
            'planRequest.payment.refund',
            'refund',
        ]);

        return view('admin.subscriptions.show', compact('subscription'));
    }

    // Cancel Subscription With Optional Refund
    public function cancel(Request $request, CustomerSubscription $subscription)
    {
        $validated = $request->validate([
            'refund_type' => ['required', 'in:none,refund'],

            'amount' => ['required_if:refund_type,refund', 'nullable', 'numeric', 'gt:0'],
            'refund_date' => ['required_if:refund_type,refund', 'nullable', 'date'],
            'refund_method' => [
                'required_if:refund_type,refund',
                'nullable',
                'in:upi,cash,bank_transfer',
            ],
            'transaction_reference' => ['nullable', 'string', 'max:255'],
            'reason' => ['required_if:refund_type,refund', 'nullable', 'string', 'max:2000'],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        return DB::transaction(function () use ($subscription, $validated) {

            $lockedSubscription = CustomerSubscription::whereKey($subscription->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedSubscription->status !== 'active') {
                throw ValidationException::withMessages([
                    'subscription' => 'Only active subscriptions can be cancelled.',
                ]);
            }

            if ($lockedSubscription->end_date->lt(today())) {
                throw ValidationException::withMessages([
                    'subscription' => 'Expired subscriptions cannot be cancelled.',
                ]);
            }

            // Process Refund only when Admin selects With Refund
            if ($validated['refund_type'] === 'refund') {

                // Find and lock the original payment linked to this subscription request
                $payment = CustomerPayment::where(
                    'customer_plan_request_id',
                    $lockedSubscription->customer_plan_request_id
                )
                    ->lockForUpdate()
                    ->first();

                if (!$payment) {
                    throw ValidationException::withMessages([
                        'refund_type' => 'No payment record found. Refund cannot be processed.',
                    ]);
                }

                // Prevent more than one refund for the same payment
                if (CustomerRefund::where('customer_payment_id', $payment->id)->exists()) {
                    throw ValidationException::withMessages([
                        'refund_type' => 'A refund has already been recorded for this payment.',
                    ]);
                }

                // Compare amounts in paise to avoid floating-point comparison issues
                $refundAmountInPaise = (int) round((float) $validated['amount'] * 100);
                $paymentAmountInPaise = (int) round((float) $payment->payment * 100);

                if ($refundAmountInPaise > $paymentAmountInPaise) {
                    throw ValidationException::withMessages([
                        'amount' => 'Refund amount cannot exceed the original payment amount.',
                    ]);
                }

                CustomerRefund::create([
                    'customer_payment_id' => $payment->id,
                    'customer_subscription_id' => $lockedSubscription->id,
                    'amount' => $validated['amount'],
                    'refund_date' => $validated['refund_date'],
                    'refund_method' => $validated['refund_method'],
                    'transaction_reference' => $validated['transaction_reference'] ?? null,
                    'reason' => $validated['reason'],
                    'remarks' => $validated['remarks'] ?? null,
                ]);
            }

            // Cancel Subscription
            $lockedSubscription->update([
                'status' => 'cancelled',
            ]);

            // Immediately Unpublish Customer Website
            $lockedSubscription->customer()->update([
                'is_published' => false,
            ]);

            return back()->with(
                'success',
                $validated['refund_type'] === 'refund'
                    ? 'Subscription cancelled and refund recorded successfully. Customer website unpublished.'
                    : 'Subscription cancelled successfully. Customer website unpublished.'
            );
        });
    }
}
