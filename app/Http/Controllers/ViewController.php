<?php

namespace App\Http\Controllers;

use App\Models\FurnitureInquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ViewController extends Controller
{
    public function show3D($id)
    {
        // Get the authenticated user
        $user = Auth::user();
        
        // Check if user is logged in
        if (!$user) {
            abort(401, 'You must be logged in.');
        }
        
        // Find the inquiry
        $inquiry = FurnitureInquiry::with('user')->findOrFail($id);
        
        // Check if user is admin (using the role field)
        $isAdmin = ($user->role === 'admin');
        
        // Check if user owns the inquiry OR is admin
        if ($inquiry->user_id !== $user->id && !$isAdmin) {
            abort(403, 'You do not have permission to view this inquiry.');
        }
        
        return view('viewer.3d', compact('inquiry'));
    }
    
    public function showAR($id)
    {
        // Get the authenticated user
        $user = Auth::user();
        
        // Check if user is logged in
        if (!$user) {
            abort(401, 'You must be logged in.');
        }
        
        // Find the inquiry
        $inquiry = FurnitureInquiry::with('user')->findOrFail($id);
        
        // Check if user is admin (using the role field)
        $isAdmin = ($user->role === 'admin');
        
        // Check if user owns the inquiry OR is admin
        if ($inquiry->user_id !== $user->id && !$isAdmin) {
            abort(403, 'You do not have permission to view this inquiry.');
        }
        
        return view('viewer.ar', compact('inquiry'));
    }

    public function preview(Request $request)
    {
        // Get parameters from the URL with defaults
        $type = $request->get('type', 'chair');
        $material = $request->get('material', 'standard');
        $color = $request->get('color', '3b82f6');
        $width = $request->get('width', '80');
        $height = $request->get('height', '90');
        $depth = $request->get('depth', '70');
        $notes = $request->get('notes', '');
        
        // Pass to view
        return view('viewer.preview', compact('type', 'material', 'color', 'width', 'height', 'depth', 'notes'));
    }
}