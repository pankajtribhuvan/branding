<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CustomerDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $customer = $user->customer;

        if (!$customer) {
            return response()->json([
                'status' => false,
                'message' => 'Customer profile not found.',
            ], 404);
        }

        // Load content counts
        $customer->loadCount([
            'services',
            'photoGalleries',
            'videoGalleries',
            'inquiries',
        ]);

        $today = now()->startOfDay();

        // 1. Find current active subscription
        $subscription = $customer->subscriptions()
            ->with('plan')
            ->where('status', 'active')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->orderByDesc('start_date')
            ->first();

        $subscriptionStatus = 'active';

        // 2. Check upcoming subscription
        if (!$subscription) {
            $subscription = $customer->subscriptions()
                ->with('plan')
                ->where('status', 'active')
                ->whereDate('start_date', '>', $today)
                ->orderBy('start_date')
                ->first();

            if ($subscription) {
                $subscriptionStatus = 'upcoming';
            }
        }

        // 3. Check subscription history
        if (!$subscription) {
            $subscription = $customer->subscriptions()
                ->with('plan')
                ->orderByDesc('start_date')
                ->first();

            if ($subscription) {
                $subscriptionStatus = $subscription->status === 'cancelled'
                    ? 'cancelled'
                    : 'expired';
            } else {
                $subscriptionStatus = 'no_subscription';
            }
        }

        // Access permissions
        $canModify = $subscriptionStatus === 'active';

        // Inquiry feature access
        // Active Subscription -> Plan -> is_inquiry_form
        $canViewInquiries = $canModify
            && (bool) ($subscription?->plan?->is_inquiry_form ?? false);

        $remainingDays = null;
        $daysUntilStart = null;

        if ($subscriptionStatus === 'active') {
            $remainingDays = (int) $today->diffInDays(
                $subscription->end_date->copy()->startOfDay()
            );
        }

        if ($subscriptionStatus === 'upcoming') {
            $daysUntilStart = (int) $today->diffInDays(
                $subscription->start_date->copy()->startOfDay()
            );
        }

        return response()->json([
            'status' => true,
            'message' => 'Customer dashboard fetched successfully.',

            // User Details
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'mobile' => $user->mobile,
            ],

            // Customer Details
            'customer' => [
                'id' => $customer->id,
                'business_name' => $customer->business_name,
                'slug' => $customer->slug,
                'category' => $customer->category,
                'owner_name' => $customer->owner_name,
                'designation' => $customer->designation,
                'tagline' => $customer->tagline,
                'photo' => $customer->photo,
                'taluka' => $customer->taluka,
                'district' => $customer->district,
                'is_published' => $customer->is_published,
            ],

            // Subscription Status
            'subscription_status' => $subscriptionStatus,

            // Subscription & Complete Plan Details
            'subscription' => $subscription ? [
                'id' => $subscription->id,
                'plan_id' => $subscription->plan_id,

                'plan' => $subscription->plan ? [
                    'id' => $subscription->plan->id,
                    'plan' => $subscription->plan->plan,
                    'price' => $subscription->plan->price,
                    'duration_months' => $subscription->plan->duration_months,

                    // Plan Limits
                    'photo_limit' => $subscription->plan->photo_limit,
                    'video_limit' => $subscription->plan->video_limit,
                    'max_sms_devices' => (int) $subscription->plan->max_sms_devices,

                    // Plan Features
                    'is_ads' => (bool) $subscription->plan->is_ads,
                    'is_inquiry_form' => (bool) $subscription->plan->is_inquiry_form,
                    'is_google_review' => (bool) $subscription->plan->is_google_review,
                    'is_wp_autoreply' => (bool) $subscription->plan->is_wp_autoreply,
                ] : null,

                'start_date' => $subscription->start_date->format('Y-m-d'),
                'end_date' => $subscription->end_date->format('Y-m-d'),
            ] : null,

            // Subscription Days
            'remaining_days' => $remainingDays,
            'days_until_start' => $daysUntilStart,

            // Access Permissions
            'access' => [
                'can_view' => true,
                'can_add' => $canModify,
                'can_edit' => $canModify,
                'can_delete' => $canModify,
                'can_modify' => $canModify,

                // Inquiry Feature Permission
                'can_view_inquiries' => $canViewInquiries,
            ],

            // Renewal Status
            'renewal_required' => in_array(
                $subscriptionStatus,
                ['expired', 'cancelled', 'no_subscription']
            ),

            // Dashboard Statistics
            'statistics' => [
                'services_count' => $customer->services_count,
                'photos_count' => $customer->photo_galleries_count,
                'videos_count' => $customer->video_galleries_count,
                'inquiries_count' => $customer->inquiries_count,

                // Public Website Visits
                'website_visits_count' => (int) $customer->slug_visit_count,
            ],
        ], 200);
    }
}
