<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::with('user');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('business_name', 'like', "%{$search}%")
                    ->orWhere('owner_name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('district', 'like', "%{$search}%")
                    ->orWhere('taluka', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('mobile', 'like', "%{$search}%");
                    });
            });
        }

        // Account Status Filter
        if ($request->account_status === 'active') {
            $query->where('is_active', true);
        } elseif ($request->account_status === 'inactive') {
            $query->where('is_active', false);
        }

        // Website Status Filter
        if ($request->website_status === 'published') {
            $query->where('is_published', true);
        } elseif ($request->website_status === 'unpublished') {
            $query->where('is_published', false);
        }

        $customers = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function show(Customer $customer)
    {
        $customer->load([
            'user',
            'planRequests.plan',
            'planRequests.payment',
            'planRequests.subscription',
            'payments.plan',
            'subscriptions.plan',
        ]);

        return view('admin.customers.show', compact('customer'));
    }



    public function toggleAccountStatus(Customer $customer)
    {
        $customer->is_active = !$customer->is_active;

        // Deactivating account must unpublish website
        if (!$customer->is_active) {
            $customer->is_published = false;
        }

        $customer->save();

        return back()->with(
            'success',
            'Customer account has been ' .
            ($customer->is_active ? 'activated.' : 'deactivated.')
        );
    }


    public function toggleWebsiteStatus(Customer $customer)
    {
        $customer->is_published = !$customer->is_published;
        $customer->save();

        return back()->with(
            'success',
            'Customer website has been ' .
            ($customer->is_published ? 'published.' : 'unpublished.')
        );
    }


}
