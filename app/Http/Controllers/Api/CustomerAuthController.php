<?php

namespace App\Http\Controllers\Api;
use App\Models\Customer;
use App\Models\CustomerDevice;
use Illuminate\Support\Facades\DB;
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

        // Device Information
        'device_id' => ['required', 'uuid'],
        'device_name' => ['nullable', 'string', 'max:255'],
        'device_model' => ['nullable', 'string', 'max:255'],
        'platform' => ['required', 'string', 'in:android'],
    ]);

    // 1. Verify Login Credentials
    $user = User::where('mobile', $validated['mobile'])->first();

    if (!$user || !Hash::check($validated['password'], $user->password)) {
        return response()->json([
            'status' => false,
            'message' => 'Invalid mobile number or password.',
        ], 401);
    }

    // 2. Verify Customer Role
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

    // 3. Register Device and Generate Token
    $result = DB::transaction(function () use ($user, $customer, $validated) {

        // Lock customer row to prevent simultaneous device registrations
        $lockedCustomer = Customer::whereKey($customer->id)
            ->lockForUpdate()
            ->firstOrFail();

        $today = now()->startOfDay();

        // Find Active Subscription
        $subscription = $lockedCustomer->subscriptions()
            ->with('plan')
            ->where('status', 'active')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->orderByDesc('start_date')
            ->first();

        $deviceRegistered = false;

        // SMS Device Registration only with Active Subscription
        if ($subscription && $subscription->plan) {

            $maxDevices = (int) ($subscription->plan->max_sms_devices ?? 1);

            // Find Existing Device
            $device = CustomerDevice::where('customer_id', $lockedCustomer->id)
                ->where('device_id', $validated['device_id'])
                ->lockForUpdate()
                ->first();

            // Count Currently Active Devices
            $activeDeviceCount = CustomerDevice::where(
                'customer_id',
                $lockedCustomer->id
            )
                ->where('is_active', true)
                ->count();

            // Check Device Limit
            if (
                (!$device || !$device->is_active)
                && $activeDeviceCount >= $maxDevices
            ) {
                return [
                    'limit_reached' => true,
                ];
            }

            // Revoke Previous Token for Same Device
            if ($device && $device->accessToken) {
                $device->accessToken->delete();
            }

            // Create New Sanctum Token
            $newToken = $user->createToken('customer-app');

            // Create or Update Device
            if (!$device) {
                $device = new CustomerDevice();
                $device->customer_id = $lockedCustomer->id;
                $device->device_id = $validated['device_id'];
            }

            $device->device_name = $validated['device_name'] ?? null;
            $device->device_model = $validated['device_model'] ?? null;
            $device->platform = $validated['platform'];
            $device->personal_access_token_id = $newToken->accessToken->id;
            $device->is_active = true;
            $device->last_seen_at = now();
            $device->save();

            $token = $newToken->plainTextToken;
            $deviceRegistered = true;

        } else {

            // No Active Subscription: Normal App Login Only
            $newToken = $user->createToken('customer-app');
            $token = $newToken->plainTextToken;
        }

        return [
            'limit_reached' => false,
            'token' => $token,
            'device_registered' => $deviceRegistered,
        ];
    });

    // 4. Device Limit Reached
    if ($result['limit_reached']) {
        return response()->json([
            'status' => false,
            'message' => 'Maximum device limit reached for your current plan. Please deactivate an existing device.',
        ], 403);
    }

    // 5. Login Successful
    return response()->json([
        'status' => true,
        'message' => 'Login successful.',
        'token' => $result['token'],
        'sms_device_registered' => $result['device_registered'],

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
     * Customer Registration
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'mobile' => ['required', 'string', 'max:20', 'unique:users,mobile'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],

            'business_name' => ['required', 'string', 'max:255'],
            'business_name2' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'owner_name' => ['nullable', 'string', 'max:255'],
            'district' => ['nullable', 'string', 'max:255'],
            'taluka' => ['nullable', 'string', 'max:255'],
        ]);

        return \Illuminate\Support\Facades\DB::transaction(function () use ($validated) {

            $user = User::create([
                'name' => $validated['name'],
                'mobile' => $validated['mobile'],
                'password' => Hash::make($validated['password']),
                'role' => 'customer',
            ]);

            $slug = \Illuminate\Support\Str::slug($validated['business_name']);

            $baseSlug = $slug ?: 'business';
            $slug = $baseSlug;
            $counter = 1;

            while (\App\Models\Customer::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter++;
            }

            $customer = \App\Models\Customer::create([
                'user_id' => $user->id,
                'business_name' => $validated['business_name'],
                'business_name2' => $validated['business_name2'] ?? null,
                'slug' => $slug,
                'category' => $validated['category'] ?? null,
                'owner_name' => $validated['owner_name'] ?? null,
                'district' => $validated['district'] ?? null,
                'taluka' => $validated['taluka'] ?? null,
                'is_active' => true,
                'is_published' => false,
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Registration successful. You can now login.',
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
            ], 201);
        });
    }


    // public function login(Request $request)
    // {
    //     $validated = $request->validate([
    //         'mobile' => ['required', 'string', 'max:20'],
    //         'password' => ['required', 'string'],
    //     ]);

    //     $user = User::where('mobile', $validated['mobile'])->first();

    //     if (!$user || !Hash::check($validated['password'], $user->password)) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Invalid mobile number or password.',
    //         ], 401);
    //     }

    //     if ($user->role !== 'customer') {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'You are not authorized to access this application.',
    //         ], 403);
    //     }

    //     $customer = $user->customer;

    //     if (!$customer) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Customer profile not found.',
    //         ], 403);
    //     }

    //     if (!$customer->is_active) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Your account is inactive. Please contact administrator.',
    //         ], 403);
    //     }

    //     $token = $user->createToken('customer-app')->plainTextToken;

    //     return response()->json([
    //         'status' => true,
    //         'message' => 'Login successful.',
    //         'token' => $token,
    //         'user' => [
    //             'id' => $user->id,
    //             'name' => $user->name,
    //             'mobile' => $user->mobile,
    //         ],
    //         'customer' => [
    //             'id' => $customer->id,
    //             'business_name' => $customer->business_name,
    //             'slug' => $customer->slug,
    //             'is_active' => $customer->is_active,
    //             'is_published' => $customer->is_published,
    //         ],
    //     ], 200);
    // }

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
 * Get Registered Devices
 */
public function devices(Request $request)
{
    $user = $request->user();

    if ($user->role !== 'customer') {
        return response()->json([
            'status' => false,
            'message' => 'Unauthorized access.',
        ], 403);
    }

    $customer = $user->customer;

    if (!$customer) {
        return response()->json([
            'status' => false,
            'message' => 'Customer profile not found.',
        ], 404);
    }

    $devices = $customer->devices()
        ->orderByDesc('last_seen_at')
        ->get([
            'id',
            'device_id',
            'device_name',
            'device_model',
            'platform',
            'is_active',
            'last_seen_at',
            'created_at',
        ]);

    return response()->json([
        'status' => true,
        'message' => 'Devices fetched successfully.',
        'devices' => $devices,
        'total_devices' => $devices->count(),
        'active_devices' => $devices->where('is_active', true)->count(),
    ], 200);
}

/**
 * Deactivate Registered Device
 */
public function deactivateDevice(Request $request, string $id)
{
    $user = $request->user();

    if ($user->role !== 'customer') {
        return response()->json([
            'status' => false,
            'message' => 'Unauthorized access.',
        ], 403);
    }

    $customer = $user->customer;

    if (!$customer) {
        return response()->json([
            'status' => false,
            'message' => 'Customer profile not found.',
        ], 404);
    }

    $device = $customer->devices()
        ->where('id', $id)
        ->first();

    if (!$device) {
        return response()->json([
            'status' => false,
            'message' => 'Device not found.',
        ], 404);
    }

    if (!$device->is_active) {
        return response()->json([
            'status' => false,
            'message' => 'Device is already deactivated.',
        ], 422);
    }

    DB::transaction(function () use ($device) {

        // Revoke associated Sanctum token
        if ($device->accessToken) {
            $device->accessToken->delete();
        }

        // Deactivate device
        $device->update([
            'personal_access_token_id' => null,
            'is_active' => false,
        ]);
    });

    return response()->json([
        'status' => true,
        'message' => 'Device deactivated successfully.',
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
