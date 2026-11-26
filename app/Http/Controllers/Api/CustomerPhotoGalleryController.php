<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CustomerPhotoGalleryController extends Controller
{
    // Get all photos
    public function index(Request $request)
    {
        $photos = $request->user()
            ->customer
            ->photoGalleries()
            ->orderBy('sort_order')
            ->get()
            ->map(function ($photo) {
                $photo->photo_url = $photo->photo
                    ? asset(Storage::url($photo->photo))
                    : null;

                return $photo;
            });

        return response()->json([
            'success' => true,
            'data' => $photos,
        ]);
    }

    // Add photo
    public function store(Request $request)
    {
        $validated = $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $path = $request->file('photo')
            ->store('customer-photos', 'public');

        $photo = $request->user()
            ->customer
            ->photoGalleries()
            ->create([
                'photo' => $path,
                'sort_order' => $validated['sort_order'] ?? 0,
            ]);

        $photo->photo_url = asset(Storage::url($photo->photo));

        return response()->json([
            'success' => true,
            'message' => 'Photo uploaded successfully.',
            'data' => $photo,
        ], 201);
    }

    // Update photo
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $photo = $request->user()
            ->customer
            ->photoGalleries()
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

    // Delete photo
    public function destroy(Request $request, string $id)
    {
        $photo = $request->user()
            ->customer
            ->photoGalleries()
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
