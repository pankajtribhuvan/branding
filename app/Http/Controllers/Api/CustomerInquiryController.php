<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerInquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerInquiryController extends Controller
{
    // Public: Visitor submits an inquiry using business slug
    public function store(Request $request, string $slug)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact' => 'required|string|max:30',
            'message' => 'nullable|string',
        ]);

        $customer = Customer::where('slug', $slug)
            ->where('is_active', true)
            ->where('is_published', true)
            ->first();

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Business website is not available.',
            ], 404);
        }

        
        $today = now()->toDateString();

        $activeSubscription = $customer->subscriptions()
            ->with('plan')
            ->where('status', 'active')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->first();

        if (!$activeSubscription || !$activeSubscription->plan?->is_inquiry_form) {
            return response()->json([
                'success' => false,
                'message' => 'This business is currently not accepting inquiries.',
            ], 403);
        }


        $inquiry = $customer->inquiries()->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Inquiry submitted successfully.',
            'data' => $inquiry,
        ], 201);
    }

    // Customer: Get own inquiries
    public function index(Request $request)
    {
        $inquiries = $request->user()
            ->customer
            ->inquiries()
            ->latest()
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $inquiries,
        ]);
    }

    // Customer: Get one own inquiry
    public function show(Request $request, string $id)
    {
        $inquiry = $request->user()
            ->customer
            ->inquiries()
            ->where('id', $id)
            ->first();

        if (!$inquiry) {
            return response()->json([
                'success' => false,
                'message' => 'Inquiry not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $inquiry,
        ]);
    }

    // Customer: Delete own inquiry
    public function destroy(Request $request, string $id)
    {
        $inquiry = $request->user()
            ->customer
            ->inquiries()
            ->where('id', $id)
            ->first();

        if (!$inquiry) {
            return response()->json([
                'success' => false,
                'message' => 'Inquiry not found.',
            ], 404);
        }

        $inquiry->delete();

        return response()->json([
            'success' => true,
            'message' => 'Inquiry deleted successfully.',
        ]);
    }
}
