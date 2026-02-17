<?php

namespace App\Http\Controllers;

use App\Models\FurnitureInquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class InquiryController extends Controller
{
    /**
     * Store a newly created inquiry in storage.
     */
    public function store(Request $request)
    {
        try {
            // Validate the request
            $validated = $request->validate([
                'furniture_type' => 'required|string',
                'custom_type' => 'nullable|string',
                'material' => 'required|string',
                'width' => 'nullable|numeric',
                'height' => 'nullable|numeric',
                'depth' => 'nullable|numeric',
                'color' => 'required|string',
                'notes' => 'nullable|string',
                'image' => 'required|string', // Base64 image or URL
            ]);

            // Add user_id to the data
            $validated['user_id'] = Auth::id();
            $validated['status'] = 'pending';
            
            // Handle image (you'll implement Supabase storage later)
            // For now, store as text reference
            $validated['image_path'] = $this->handleImageUpload($request->input('image'));

            // Create the inquiry
            $inquiry = FurnitureInquiry::create($validated);

            // Return success response
            return response()->json([
                'success' => true,
                'message' => 'Inquiry submitted successfully',
                'inquiry' => $inquiry
            ], 201);

        } catch (\Exception $e) {
            Log::error('Inquiry submission failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit inquiry',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all inquiries for the authenticated user
     */
    public function index()
    {
        $inquiries = FurnitureInquiry::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($inquiries);
    }

    /**
     * Get a specific inquiry
     */
    public function show($id)
    {
        $inquiry = FurnitureInquiry::where('user_id', Auth::id())
            ->findOrFail($id);

        return response()->json($inquiry);
    }

    /**
     * Handle image upload (temporary - will implement Supabase later)
     */
    private function handleImageUpload($imageData)
    {
        // For now, just return a placeholder or store base64
        // You'll replace this with Supabase storage
        if (str_starts_with($imageData, 'data:image')) {
            // It's a base64 image, store temporarily
            return 'pending_upload_' . time() . '.jpg';
        }
        
        return $imageData;
    }

    public function destroy($id)
{
    try {
        $inquiry = FurnitureInquiry::where('user_id', Auth::id())
            ->where('id', $id)
            ->firstOrFail();
        
        // Only allow deletion if status is pending
        if ($inquiry->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Only pending inquiries can be cancelled'
            ], 400);
        }
        
        $inquiry->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Inquiry cancelled successfully'
        ]);
        
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Inquiry not found'
        ], 404);
    } catch (\Exception $e) {
        Log::error('Inquiry deletion failed: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'Failed to cancel inquiry'
        ], 500);
    }
}
}