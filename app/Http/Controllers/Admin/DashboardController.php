<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Plan;
use App\Models\CustomerPayment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCustomers = Customer::count();

        $totalPlans = Plan::count();

        $totalPayments = CustomerPayment::count();

        return view('admin.dashboard', compact(
            'totalCustomers',
            'totalPlans',
            'totalPayments'
        ));
    }
}
