<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CustomerVideoGalleryController extends Controller
{
    // Get all videos
    public function index(Request $request)
    {
        $videos = $request->user()
            ->customer
            ->videoGalleries()
            ->orderBy('sort_order')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $videos,
        ]);
    }

    // Add video
    public function store(Request $request)
    {
        $validated = $request->validate([
            'video_url' => 'required|url|max:2048',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $video = $request->user()
            ->customer
            ->videoGalleries()
            ->create([
                'video_url' => $validated['video_url'],
                'sort_order' => $validated['sort_order'] ?? 0,
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Video added successfully.',
            'data' => $video,
        ], 201);
    }

    // Update video
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'video_url' => 'sometimes|required|url|max:2048',
            'sort_order' => 'sometimes|required|integer|min:0',
        ]);

        $video = $request->user()
            ->customer
            ->videoGalleries()
            ->where('id', $id)
            ->first();

        if (!$video) {
            return response()->json([
                'success' => false,
                'message' => 'Video not found.',
            ], 404);
        }

        $video->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Video updated successfully.',
            'data' => $video,
        ]);
    }

    // Delete video
    public function destroy(Request $request, string $id)
    {
        $video = $request->user()
            ->customer
            ->videoGalleries()
            ->where('id', $id)
            ->first();

        if (!$video) {
            return response()->json([
                'success' => false,
                'message' => 'Video not found.',
            ], 404);
        }

        $video->delete();

        return response()->json([
            'success' => true,
            'message' => 'Video deleted successfully.',
        ]);
    }
}
