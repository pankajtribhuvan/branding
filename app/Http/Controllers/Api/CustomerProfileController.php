<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CustomerProfileController extends Controller
{
    /**
     * Get logged-in customer's profile details.
     */
    public function show(Request $request)
    {
        $user = $request->user();
        $customer = $user->customer;

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer profile not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Profile details fetched successfully.',
            'data' => [
                'id' => $customer->id,
                'user_id' => $customer->user_id,

                // Business details
                'business_name' => $customer->business_name,
                'business_name2' => $customer->business_name2,
                'slug' => $customer->slug,
                'category' => $customer->category,
                'taluka' => $customer->taluka,
                'district' => $customer->district,

                // Owner details
                'owner_name' => $customer->owner_name,
                'designation' => $customer->designation,

                'tagline' => $customer->tagline,
                'theme' => $customer->theme,

                // Profile photo
                'photo' => $customer->photo,
                'photo_url' => $customer->photo
                    ? asset(Storage::disk('public')->url($customer->photo))
                    : null,

                // Login mobile from users table
                'mobile' => $user->mobile,

                // Contact details
                'mobile2' => $customer->mobile2,
                'whatsapp' => $customer->whatsapp,
                'direction' => $customer->direction,
                'website_url' => $customer->website_url,
                'facebook_url' => $customer->facebook_url,
                'instagram_link' => $customer->instagram_link,
                'youtube_link' => $customer->youtube_link,
                'mail' => $customer->mail,
                'address' => $customer->address,

                // Website statistics
                'slug_visit_count' => $customer->slug_visit_count,

                // Status
                'is_active' => (bool) $customer->is_active,
                'is_published' => (bool) $customer->is_published,

                'created_at' => $customer->created_at,
                'updated_at' => $customer->updated_at,
            ],
        ]);
    }

    /**
     * Update logged-in customer's profile.
     */
    public function update(Request $request)
    {
        $user = $request->user();
        $customer = $user->customer;

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer profile not found.',
            ], 404);
        }

        $validated = $request->validate([

            // Business details
            'business_name' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                "regex:/^[A-Za-z0-9\s&.,()'-]+$/",
            ],

            'business_name2' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
            ],

            'category' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
            ],

            'taluka' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
            ],

            'district' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
            ],

            // Owner details
            'owner_name' => [
                'sometimes',
                'required',
                'string',
                'max:255',
            ],

            'designation' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
            ],

            'tagline' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
            ],

            // Theme selection
            'theme' => [
                'sometimes',
                'required',
                'string',
                Rule::in([
                    'theme-1',
                    'theme-2',
                    'theme-3',
                    'theme-4',
                    'theme-5',
                    'theme-6',
                    'theme-7',
                    'theme-8',
                    'theme-9',
                    'theme-10',
                ]),
            ],

            // Profile photo
            'photo' => [
                'sometimes',
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            // Contact details
            'mobile2' => [
                'sometimes',
                'nullable',
                'string',
                'max:20',
            ],

            'whatsapp' => [
                'sometimes',
                'nullable',
                'string',
                'max:20',
            ],

            'mail' => [
                'sometimes',
                'nullable',
                'email',
                'max:255',
            ],

            'address' => [
                'sometimes',
                'nullable',
                'string',
            ],

            'direction' => [
                'sometimes',
                'nullable',
                'string',
                'max:2048',
            ],

            // Social media and website links
            'website_url' => [
                'sometimes',
                'nullable',
                'url',
                'max:2048',
            ],

            'facebook_url' => [
                'sometimes',
                'nullable',
                'url',
                'max:2048',
            ],

            'instagram_link' => [
                'sometimes',
                'nullable',
                'url',
                'max:2048',
            ],

            'youtube_link' => [
                'sometimes',
                'nullable',
                'url',
                'max:2048',
            ],
        ]);

        // Generate unique slug from English business_name.
        if (
            isset($validated['business_name']) &&
            $validated['business_name'] !== $customer->business_name
        ) {
            $baseSlug = Str::slug($validated['business_name']);

            if (empty($baseSlug)) {
                $baseSlug = 'business';
            }

            $slug = $baseSlug;
            $counter = 2;

            while (
                Customer::where('slug', $slug)
                    ->where('id', '!=', $customer->id)
                    ->exists()
            ) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }

            $validated['slug'] = $slug;
        }

        // Keep old photo path for cleanup after successful update.
        $oldPhoto = $customer->photo;
        $newPhoto = null;

        // Upload new photo, if provided.
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');

            if (!$file->isValid()) {
                throw new \Exception(
                    'Photo upload failed. Error code: ' . $file->getError()
                );
            }

            $newPhoto = $file->store('customer-profiles', 'public');

            if (!$newPhoto) {
                throw new \Exception(
                    'Unable to store photo on public disk.'
                );
            }

            $validated['photo'] = $newPhoto;
        } else {
            unset($validated['photo']);
        }

        try {
            // Update Customer and User together.
            DB::transaction(function () use (
                $customer,
                $user,
                $validated
            ) {
                $customer->update($validated);

                // Sync users.name with customers.owner_name.
                if (array_key_exists('owner_name', $validated)) {
                    $user->update([
                        'name' => $validated['owner_name'],
                    ]);
                }
            });
        } catch (\Throwable $e) {
            // Remove newly uploaded photo if database update fails.
            if ($newPhoto) {
                Storage::disk('public')->delete($newPhoto);
            }

            throw $e;
        }

        // Delete old photo only after successful database update.
        if ($newPhoto && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        $customer->refresh();
        $user->refresh();

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully.',
            'data' => [
                'id' => $customer->id,
                'user_id' => $customer->user_id,

                // Business details
                'business_name' => $customer->business_name,
                'business_name2' => $customer->business_name2,
                'slug' => $customer->slug,
                'category' => $customer->category,
                'taluka' => $customer->taluka,
                'district' => $customer->district,

                // Owner details
                'owner_name' => $customer->owner_name,
                'designation' => $customer->designation,

                'tagline' => $customer->tagline,
                'theme' => $customer->theme,

                // Profile photo
                'photo' => $customer->photo,
                'photo_url' => $customer->photo
                    ? asset(Storage::disk('public')->url($customer->photo))
                    : null,

                // Login mobile
                'mobile' => $user->mobile,

                // Contact details
                'mobile2' => $customer->mobile2,
                'whatsapp' => $customer->whatsapp,
                'direction' => $customer->direction,
                'website_url' => $customer->website_url,
                'facebook_url' => $customer->facebook_url,
                'instagram_link' => $customer->instagram_link,
                'youtube_link' => $customer->youtube_link,
                'mail' => $customer->mail,
                'address' => $customer->address,

                // Website statistics
                'slug_visit_count' => $customer->slug_visit_count,

                // Status
                'is_active' => (bool) $customer->is_active,
                'is_published' => (bool) $customer->is_published,

                'created_at' => $customer->created_at,
                'updated_at' => $customer->updated_at,
            ],
        ]);
    }
}
