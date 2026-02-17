<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FurnitureInquiry;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->role === 'admin') {
            // Admin sees all inquiries
            $inquiries = FurnitureInquiry::with('user')
                ->orderBy('created_at', 'desc')
                ->get();
            return view('dashboard.admin', compact('inquiries'));
        }
        
        // Customer sees only their inquiries
        $inquiries = FurnitureInquiry::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('dashboard.customer', compact('inquiries'));
    }
}