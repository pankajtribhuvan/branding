<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class CustomerAuthController extends Controller
{
    /**
     * Customer Login
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'mobile' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('mobile', $validated['mobile'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid mobile number or password.',
            ], 401);
        }

        if ($user->role !== 'customer') {
            return response()->json([
                'status' => false,
                'message' => 'You are not authorized to access this application.',
            ], 403);
        }

        $customer = $user->customer;

        if (!$customer) {
            return response()->json([
                'status' => false,
                'message' => 'Customer profile not found.',
            ], 403);
        }

        if (!$customer->is_active) {
            return response()->json([
                'status' => false,
                'message' => 'Your account is inactive. Please contact administrator.',
            ], 403);
        }

        $token = $user->createToken('customer-app')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Login successful.',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'mobile' => $user->mobile,
            ],
            'customer' => [
                'id' => $customer->id,
                'business_name' => $customer->business_name,
                'slug' => $customer->slug,
                'is_active' => $customer->is_active,
                'is_published' => $customer->is_published,
            ],
        ], 200);
    }

    /**
     * Customer Profile
     */
    public function profile(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'customer') {
            return response()->json([
                'status' => false,
                'message' => 'You are not authorized to access this application.',
            ], 403);
        }

        $customer = $user->customer;

        if (!$customer) {
            return response()->json([
                'status' => false,
                'message' => 'Customer profile not found.',
            ], 404);
        }

        if (!$customer->is_active) {
            return response()->json([
                'status' => false,
                'message' => 'Your account is inactive. Please contact administrator.',
            ], 403);
        }

        return response()->json([
            'status' => true,
            'message' => 'Customer profile fetched successfully.',

            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'mobile' => $user->mobile,
                'email' => $user->email,
            ],

            'customer' => [
                'id' => $customer->id,
                'business_name' => $customer->business_name,
                'slug' => $customer->slug,
                'category' => $customer->category,

                'owner_name' => $customer->owner_name,
                'designation' => $customer->designation,
                'tagline' => $customer->tagline,

                'taluka' => $customer->taluka,
                'district' => $customer->district,
                'address' => $customer->address,

                'photo' => $customer->photo,
                'theme' => $customer->theme,

                'mobile2' => $customer->mobile2,
                'whatsapp' => $customer->whatsapp,
                'mail' => $customer->mail,
                'direction' => $customer->direction,

                'instagram_link' => $customer->instagram_link,
                'youtube_link' => $customer->youtube_link,

                'is_active' => $customer->is_active,
                'is_published' => $customer->is_published,
            ],
        ], 200);
    }

    /**
     * Customer Logout
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => true,
            'message' => 'Logout successful.',
        ], 200);
    }


    /**
     * Customer Subscription Status
     */
    public function subscriptionStatus(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'customer') {
            return response()->json([
                'status' => false,
                'message' => 'You are not authorized to access this application.',
            ], 403);
        }

        $customer = $user->customer;

        if (!$customer) {
            return response()->json([
                'status' => false,
                'message' => 'Customer profile not found.',
            ], 404);
        }

        if (!$customer->is_active) {
            return response()->json([
                'status' => false,
                'message' => 'Your account is inactive. Please contact administrator.',
            ], 403);
        }

        $today = now()->startOfDay();

        // 1. Find currently active subscription
        $subscription = $customer->subscriptions()
            ->with('plan')
            ->where('status', 'active')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->orderByDesc('start_date')
            ->first();

        $subscriptionStatus = 'active';

        // 2. If no current subscription, check future subscription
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

        // 3. If neither exists, get latest subscription history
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

        // Calculate access permissions
        $canModify = $subscriptionStatus === 'active';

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
            'message' => 'Subscription status fetched successfully.',

            'subscription_status' => $subscriptionStatus,

            'access' => [
                'can_view' => true,
                'can_add' => $canModify,
                'can_edit' => $canModify,
                'can_delete' => $canModify,
                'can_modify' => $canModify,
            ],

            'remaining_days' => $remainingDays,
            'days_until_start' => $daysUntilStart,

            'renewal_required' => in_array(
                $subscriptionStatus,
                ['expired', 'cancelled', 'no_subscription']
            ),

            'subscription' => $subscription ? [
                'id' => $subscription->id,
                'plan_id' => $subscription->plan_id,

                'plan' => $subscription->plan ? [
                    'id' => $subscription->plan->id,
                    'name' => $subscription->plan->plan,
                    'duration_months' => $subscription->plan->duration_months,
                    'photo_limit' => $subscription->plan->photo_limit,
                    'video_limit' => $subscription->plan->video_limit,
                ] : null,

                'start_date' => $subscription->start_date->format('Y-m-d'),
                'end_date' => $subscription->end_date->format('Y-m-d'),
                'status' => $subscriptionStatus,
            ] : null,
        ], 200);
    }


    /**
     * Customer Change Password
     */
    public function changePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'different:current_password',
            ],
        ]);

        $user = $request->user();

        // Verify current password
        if (!Hash::check($validated['current_password'], $user->password)) {
            return response()->json([
                'status' => false,
                'message' => 'Current password is incorrect.',
            ], 422);
        }

        // Update password
        $user->password = Hash::make($validated['new_password']);
        $user->save();

        return response()->json([
            'status' => true,
            'message' => 'Password changed successfully.',
        ], 200);
    }


}
