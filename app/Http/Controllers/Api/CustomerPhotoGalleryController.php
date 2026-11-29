<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CustomerPhotoGalleryController extends Controller
{
    /**
     * Get the customer's currently active plan.
     */
    private function getActivePlan($customer)
    {
        $subscription = $customer->subscriptions()
            ->where('status', 'active')
            ->whereDate('start_date', '<=', today())
            ->whereDate('end_date', '>=', today())
            ->with('plan')
            ->orderByDesc('end_date')
            ->first();

        return $subscription?->plan;
    }

    /**
     * Get all photos.
     */
    public function index(Request $request)
    {
        $customer = $request->user()->customer;

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer profile not found.',
            ], 404);
        }

        // Get active subscription plan
        $plan = $this->getActivePlan($customer);

        $photoLimit = (int) ($plan?->photo_limit ?? 0);

        $photos = $customer->photoGalleries()
            ->orderBy('sort_order')
            ->get()
            ->map(function ($photo) {
                $photo->photo_url = $photo->photo
                    ? asset(Storage::url($photo->photo))
                    : null;

                return $photo;
            });

        $uploadedCount = $photos->count();

        return response()->json([
            'success' => true,
            'data' => $photos,
            'photo_limit' => $photoLimit,
            'uploaded_count' => $uploadedCount,
            'remaining_photos' => max(
                0,
                $photoLimit - $uploadedCount
            ),
        ]);
    }

    /**
     * Upload a photo.
     */
    public function store(Request $request)
    {
        $customer = $request->user()->customer;

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer profile not found.',
            ], 404);
        }

        // Get active subscription plan
        $plan = $this->getActivePlan($customer);

        if (!$plan) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have an active subscription.',
                'photo_limit' => 0,
                'uploaded_count' => $customer->photoGalleries()->count(),
                'remaining_photos' => 0,
            ], 403);
        }

        $photoLimit = (int) $plan->photo_limit;

        $uploadedCount = $customer->photoGalleries()->count();

        // Check plan photo limit
        if ($uploadedCount >= $photoLimit) {
            return response()->json([
                'success' => false,
                'message' => 'Your plan photo limit has been reached.',
                'photo_limit' => $photoLimit,
                'uploaded_count' => $uploadedCount,
                'remaining_photos' => 0,
            ], 422);
        }

        // Validate image
        $validated = $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        // Store image
        $path = $request->file('photo')
            ->store('customer-photos', 'public');

        $photo = $customer->photoGalleries()->create([
            'photo' => $path,
            'sort_order' => $validated['sort_order'] ?? $uploadedCount,
        ]);

        $photo->photo_url = asset(Storage::url($photo->photo));

        $uploadedCount++;

        return response()->json([
            'success' => true,
            'message' => 'Photo uploaded successfully.',
            'data' => $photo,
            'photo_limit' => $photoLimit,
            'uploaded_count' => $uploadedCount,
            'remaining_photos' => max(
                0,
                $photoLimit - $uploadedCount
            ),
        ], 201);
    }

    /**
     * Update photo.
     */
    public function update(Request $request, string $id)
    {
        $customer = $request->user()->customer;

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer profile not found.',
            ], 404);
        }

        $validated = $request->validate([
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $photo = $customer->photoGalleries()
            ->where('id', $id)
            ->first();

        if (!$photo) {
            return response()->json([
                'success' => false,
                'message' => 'Photo not found.',
            ], 404);
        }

        if ($request->hasFile('photo')) {
            $newPath = $request->file('photo')
                ->store('customer-photos', 'public');

            if ($photo->photo) {
                Storage::disk('public')->delete($photo->photo);
            }

            $photo->photo = $newPath;
        }

        if (array_key_exists('sort_order', $validated)) {
            $photo->sort_order = $validated['sort_order'];
        }

        $photo->save();

        $photo->photo_url = asset(Storage::url($photo->photo));

        return response()->json([
            'success' => true,
            'message' => 'Photo updated successfully.',
            'data' => $photo,
        ]);
    }

    /**
     * Delete photo.
     */
    public function destroy(Request $request, string $id)
    {
        $customer = $request->user()->customer;

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer profile not found.',
            ], 404);
        }

        $photo = $customer->photoGalleries()
            ->where('id', $id)
            ->first();

        if (!$photo) {
            return response()->json([
                'success' => false,
                'message' => 'Photo not found.',
            ], 404);
        }

        if ($photo->photo) {
            Storage::disk('public')->delete($photo->photo);
        }

        $photo->delete();

        return response()->json([
            'success' => true,
            'message' => 'Photo deleted successfully.',
        ]);
    }
}
