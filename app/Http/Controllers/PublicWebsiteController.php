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

        return view('public.website', compact('customer'));
    }
}
