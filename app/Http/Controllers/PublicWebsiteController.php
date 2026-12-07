<?php

namespace App\Http\Controllers;

use App\Models\Customer;

class PublicWebsiteController extends Controller
{
    public function show(string $slug)
    {
        $today = today();

        $customer = Customer::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->where('is_published', true)
            ->whereHas('subscriptions', function ($query) use ($today) {
                $query->where('status', 'active')
                    ->whereDate('start_date', '<=', $today)
                    ->whereDate('end_date', '>=', $today);
            })
            ->with([
                'aboutUs',

                'services' => function ($query) {
                    $query->orderBy('sort_order');
                },

                'photoGalleries' => function ($query) {
                    $query->orderBy('sort_order');
                },

                'videoGalleries' => function ($query) {
                    $query->orderBy('sort_order');
                },
            ])
            ->firstOrFail();

        // Increment public website visit count
        $customer->increment('slug_visit_count');

        // Check active subscription's inquiry feature
        $activeSubscription = $customer->subscriptions()
            ->with('plan')
            ->where('status', 'active')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->first();

        $canSendInquiry = (bool) (
            $activeSubscription?->plan?->is_inquiry_form ?? false
        );

        return view('public.website', compact(
            'customer',
            'canSendInquiry'
        ));
    }
}