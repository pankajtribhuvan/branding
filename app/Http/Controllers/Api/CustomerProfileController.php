<?php

namespace App\Http\Controllers\Api;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CustomerProfileController extends Controller
{
    /**
     * Get logged-in customer's profile details.
     */
    public function show(Request $request)
    {
        $customer = $request->user()->customer;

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
                'business_name' => $customer->business_name,
                'slug' => $customer->slug,
                'category' => $customer->category,
                'taluka' => $customer->taluka,
                'district' => $customer->district,
                'owner_name' => $customer->owner_name,
                'designation' => $customer->designation,
                'tagline' => $customer->tagline,
                'theme' => $customer->theme,
                'photo' => $customer->photo,
                'photo_url' => $customer->photo
                    ? asset(Storage::disk('public')->url($customer->photo))
                    : null,
                'mobile2' => $customer->mobile2,
                'whatsapp' => $customer->whatsapp,
                'direction' => $customer->direction,
                'instagram_link' => $customer->instagram_link,
                'youtube_link' => $customer->youtube_link,
                'mail' => $customer->mail,
                'address' => $customer->address,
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
        $customer = $request->user()->customer;

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer profile not found.',
            ], 404);
        }

        \Log::info('Customer Photo Upload Debug', [
    'has_file' => $request->hasFile('photo'),
    'file_exists' => $request->file('photo') !== null,
    'is_valid' => $request->file('photo')?->isValid(),
    'original_name' => $request->file('photo')?->getClientOriginalName(),
    'mime_type' => $request->file('photo')?->getMimeType(),
    'size' => $request->file('photo')?->getSize(),
    'upload_error' => $request->file('photo')?->getError(),
]);

        $validated = $request->validate([

            // Business details
            'business_name' => [
                'sometimes',
                'required',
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

            'owner_name' => [
                'sometimes',
                'nullable',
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

            // Social media links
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

                // Automatically generate unique slug when business name changes.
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
                \App\Models\Customer::where('slug', $slug)
                    ->where('id', '!=', $customer->id)
                    ->exists()
            ) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }

            $validated['slug'] = $slug;
        }

        // Handle profile photo upload separately.
   if ($request->hasFile('photo')) {

    $file = $request->file('photo');

    if (!$file->isValid()) {
        throw new \Exception(
            'Photo upload failed. Error code: ' . $file->getError()
        );
    }

    $newPhoto = $file->store('customer-profiles', 'public');

    if (!$newPhoto) {
        throw new \Exception('Unable to store photo on public disk.');
    }

    if ($customer->photo) {
        Storage::disk('public')->delete($customer->photo);
    }

    $validated['photo'] = $newPhoto;

} else {
    unset($validated['photo']);
}

        // Update only customer-editable fields.
        $customer->update($validated);

        $customer->refresh();

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully.',
            'data' => [
                'id' => $customer->id,
                'user_id' => $customer->user_id,
                'business_name' => $customer->business_name,
                'slug' => $customer->slug,
                'category' => $customer->category,
                'taluka' => $customer->taluka,
                'district' => $customer->district,
                'owner_name' => $customer->owner_name,
                'designation' => $customer->designation,
                'tagline' => $customer->tagline,
                'theme' => $customer->theme,
                'photo' => $customer->photo,
                'photo_url' => $customer->photo
                    ? asset(Storage::disk('public')->url($customer->photo))
                    : null,
                'mobile2' => $customer->mobile2,
                'whatsapp' => $customer->whatsapp,
                'direction' => $customer->direction,
                'instagram_link' => $customer->instagram_link,
                'youtube_link' => $customer->youtube_link,
                'mail' => $customer->mail,
                'address' => $customer->address,
                'is_active' => (bool) $customer->is_active,
                'is_published' => (bool) $customer->is_published,
                'created_at' => $customer->created_at,
                'updated_at' => $customer->updated_at,
            ],
        ]);
    }
}
