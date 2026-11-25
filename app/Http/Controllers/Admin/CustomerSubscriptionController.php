<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\CustomerSubscription;
use Illuminate\Http\Request;

class CustomerSubscriptionController extends Controller
{
    // Subscription Listing
    public function index(Request $request)
    {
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
            $query->where('status', 'active')
                ->whereDate('end_date', '>=', today());

        } elseif ($request->status === 'expired') {
            $query->where(function ($q) {
                $q->where('status', 'expired')
                    ->orWhere(function ($subQuery) {
                        $subQuery->where('status', 'active')
                            ->whereDate('end_date', '<', today());
                    });
            });

        } elseif ($request->status === 'cancelled') {
            $query->where('status', 'cancelled');

        } elseif ($request->status === 'upcoming') {
            $query->where('status', 'active')
                ->whereDate('end_date', '>=', today())
                ->whereDate('end_date', '<=', today()->copy()->addDays(30));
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
            'plan',
            'planRequest.payment',
        ]);

        return view('admin.subscriptions.show', compact('subscription'));
    }

    
    // Cancel Subscription Immediately
    public function cancel(CustomerSubscription $subscription)
    {
        return DB::transaction(function () use ($subscription) {

            $lockedSubscription = CustomerSubscription::whereKey($subscription->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedSubscription->status !== 'active') {
                return back()->with(
                    'error',
                    'Only active subscriptions can be cancelled.'
                );
            }

            if ($lockedSubscription->end_date->lt(today())) {
                return back()->with(
                    'error',
                    'Expired subscriptions cannot be cancelled.'
                );
            }

            $lockedSubscription->update([
                'status' => 'cancelled',
            ]);

            // Immediately Unpublish Customer Website
            $lockedSubscription->customer()->update([
                'is_published' => false,
            ]);

            return back()->with(
                'success',
                'Subscription cancelled and customer website unpublished successfully.'
            );
        });
    }

}
