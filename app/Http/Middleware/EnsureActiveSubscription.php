<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\CustomerSubscription;

class EnsureActiveSubscription
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        $customer = $user->customer;

        $today = now()->toDateString();

        $hasActiveSubscription = CustomerSubscription::where(
            'customer_id',
            $customer->id
        )
            ->where('status', 'active')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->exists();

        if (!$hasActiveSubscription) {
            return response()->json([
                'success' => false,
                'message' => 'Your subscription is not active. Please renew your plan to continue.',
                'access' => [
                    'can_view' => true,
                    'can_add' => false,
                    'can_edit' => false,
                    'can_delete' => false,
                ],
            ], 403);
        }

        return $next($request);
    }
}
