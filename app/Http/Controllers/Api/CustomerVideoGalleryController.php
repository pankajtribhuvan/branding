<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CustomerVideoGalleryController extends Controller
{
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

    private function isValidYoutubeUrl(string $url): bool
    {
        $parts = parse_url($url);

        if (!$parts || empty($parts['host'])) {
            return false;
        }

        $host = strtolower($parts['host']);

        $allowedHosts = [
            'youtube.com',
            'www.youtube.com',
            'm.youtube.com',
            'youtu.be',
            'www.youtu.be',
        ];

        if (!in_array($host, $allowedHosts, true)) {
            return false;
        }

        $videoId = null;

        if (in_array($host, ['youtu.be', 'www.youtu.be'], true)) {
            $path = trim($parts['path'] ?? '', '/');
            $videoId = explode('/', $path)[0] ?? null;
        } else {
            $path = trim($parts['path'] ?? '', '/');

            if ($path === 'watch') {
                parse_str($parts['query'] ?? '', $query);
                $videoId = $query['v'] ?? null;
            } elseif (preg_match('#^(shorts|embed|live)/([^/?]+)#', $path, $matches)) {
                $videoId = $matches[2];
            }
        }

        return is_string($videoId)
            && preg_match('/^[A-Za-z0-9_-]{11}$/', $videoId) === 1;
    }

    private function youtubeUrlRule(): \Closure
    {
        return function ($attribute, $value, $fail) {
            if (!$this->isValidYoutubeUrl($value)) {
                $fail('Please enter a valid YouTube video URL.');
            }
        };
    }

    // Get all videos
    public function index(Request $request)
    {
        $customer = $request->user()->customer;

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer profile not found.',
            ], 404);
        }

        $plan = $this->getActivePlan($customer);

        $videoLimit = (int) ($plan?->video_limit ?? 0);

        $videos = $customer->videoGalleries()
            ->orderBy('sort_order')
            ->get();

        $uploadedCount = $videos->count();

        return response()->json([
            'success' => true,
            'data' => $videos,
            'video_limit' => $videoLimit,
            'uploaded_count' => $uploadedCount,
            'remaining_videos' => max(0, $videoLimit - $uploadedCount),
        ]);
    }

    // Add video
    public function store(Request $request)
    {
        $customer = $request->user()->customer;

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer profile not found.',
            ], 404);
        }

        $plan = $this->getActivePlan($customer);

        if (!$plan) {
            return response()->json([
                'success' => false,
                'message' => 'No active subscription found.',
            ], 403);
        }

        $validated = $request->validate([
            'video_url' => [
                'required',
                'url',
                'max:2048',
                $this->youtubeUrlRule(),
            ],
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $uploadedCount = $customer->videoGalleries()->count();
        $videoLimit = (int) $plan->video_limit;

        if ($uploadedCount >= $videoLimit) {
            return response()->json([
                'success' => false,
                'message' => 'Video gallery limit reached.',
                'video_limit' => $videoLimit,
                'uploaded_count' => $uploadedCount,
                'remaining_videos' => 0,
            ], 422);
        }

        $video = $customer->videoGalleries()->create([
            'video_url' => $validated['video_url'],
            'sort_order' => $validated['sort_order'] ?? $uploadedCount,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Video added successfully.',
            'data' => $video,
            'video_limit' => $videoLimit,
            'uploaded_count' => $uploadedCount + 1,
            'remaining_videos' => max(0, $videoLimit - ($uploadedCount + 1)),
        ], 201);
    }

    // Update video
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
            'video_url' => [
                'sometimes',
                'required',
                'url',
                'max:2048',
                $this->youtubeUrlRule(),
            ],
            'sort_order' => 'sometimes|required|integer|min:0',
        ]);

        $video = $customer->videoGalleries()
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
        $customer = $request->user()->customer;

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer profile not found.',
            ], 404);
        }

        $video = $customer->videoGalleries()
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
