<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\JsonResponse;

class CustomerPlanController extends Controller
{
    /**
     * Get all active plans.
     */
    public function index(): JsonResponse
    {
        $plans = Plan::query()
            ->where('is_active', true)
            ->orderBy('price')
            ->get([
                'id',
                'plan',
                'price',
                'duration_months',
                'photo_limit',
                'video_limit',
                'is_ads',
                'is_inquiry_form',
                'is_google_review',
                'is_wp_autoreply',
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Active plans fetched successfully.',
            'data' => $plans,
        ]);
    }
}
