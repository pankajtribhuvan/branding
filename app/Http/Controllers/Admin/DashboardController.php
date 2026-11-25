<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Plan;
use App\Models\CustomerPayment;
use App\Models\CustomerRefund;
use App\Models\CustomerPlanRequest;
use App\Models\CustomerSubscription;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $next30Days = $today->copy()->addDays(30);

        // Customer Statistics
        $totalCustomers = Customer::count();

        $activeCustomers = Customer::where('is_active', true)->count();

        $publishedWebsites = Customer::where('is_published', true)->count();

        // Plan Statistics
        $totalPlans = Plan::count();

        // Payment Statistics
        $totalPayments = CustomerPayment::count();

        $totalCollection = CustomerPayment::sum('payment');

        // Refund Statistics
        $totalRefunds = CustomerRefund::sum('amount');

        $netCollection = $totalCollection - $totalRefunds;

        // Subscription Statistics
        $activeSubscriptions = CustomerSubscription::where('status', 'active')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->count();

        $expiredSubscriptions = CustomerSubscription::where(function ($query) use ($today) {
            $query->where('status', 'expired')
                ->orWhere(function ($subQuery) use ($today) {
                    $subQuery->where('status', 'active')
                        ->whereDate('end_date', '<', $today);
                });
        })->count();

        $upcomingExpiries = CustomerSubscription::where('status', 'active')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->whereDate('end_date', '<=', $next30Days)
            ->count();

        // Plan Request Statistics
        $pendingPlanRequests = CustomerPlanRequest::where('status', 'pending')->count();

        return view('admin.dashboard', compact(
            'totalCustomers',
            'activeCustomers',
            'publishedWebsites',
            'totalPlans',
            'totalPayments',
            'activeSubscriptions',
            'expiredSubscriptions',
            'upcomingExpiries',
            'pendingPlanRequests',
            'totalCollection',
            'totalRefunds',
            'netCollection'
        ));
    }
}
