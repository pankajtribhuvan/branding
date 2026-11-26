<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CustomerAboutUsController extends Controller
{
    /**
     * View About Us
     */
    public function show(Request $request)
    {
        $customer = $request->user()->customer;

        $aboutUs = $customer->aboutUs;

        return response()->json([
            'status' => true,
            'message' => 'About Us details fetched successfully.',
            'data' => $aboutUs ? [
                'id' => $aboutUs->id,
                'aboutus_details' => $aboutUs->aboutus_details,
            ] : null,
        ], 200);
    }

    /**
     * Add About Us
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'aboutus_details' => ['required', 'string'],
        ]);

        $customer = $request->user()->customer;

        if ($customer->aboutUs()->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'About Us details already exist. Please update them.',
            ], 409);
        }

        $aboutUs = $customer->aboutUs()->create([
            'aboutus_details' => $validated['aboutus_details'],
        ]);

        return response()->json([
            'status' => true,
            'message' => 'About Us details added successfully.',
            'data' => $aboutUs,
        ], 201);
    }

    /**
     * Update About Us
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'aboutus_details' => ['required', 'string'],
        ]);

        $customer = $request->user()->customer;

        $aboutUs = $customer->aboutUs;

        if (!$aboutUs) {
            return response()->json([
                'status' => false,
                'message' => 'About Us details not found.',
            ], 404);
        }

        $aboutUs->update([
            'aboutus_details' => $validated['aboutus_details'],
        ]);

        return response()->json([
            'status' => true,
            'message' => 'About Us details updated successfully.',
            'data' => $aboutUs->fresh(),
        ], 200);
    }

    /**
     * Delete About Us
     */
    public function destroy(Request $request)
    {
        $customer = $request->user()->customer;

        $aboutUs = $customer->aboutUs;

        if (!$aboutUs) {
            return response()->json([
                'status' => false,
                'message' => 'About Us details not found.',
            ], 404);
        }

        $aboutUs->delete();

        return response()->json([
            'status' => true,
            'message' => 'About Us details deleted successfully.',
        ], 200);
    }
}
