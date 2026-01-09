<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the dashboard based on user role.
     */
    public function index()
    {
        $user = auth()->user();
        $shortUrls = collect();

        // Role-based data filtering
        if ($user->role_id == 1) {
            // SuperAdmin: Show company-wise URL generated total data
            $shortUrls = ShortUrl::with(['company'])
                ->selectRaw('company_id, COUNT(*) as total_urls, SUM(clicks) as total_clicks')
                ->groupBy('company_id')
                ->get();
            
            return view('dashboard', compact('shortUrls', 'user'));
        } elseif ($user->role_id == 2) {
            // Admin: Show all short URLs from their company
            $shortUrls = ShortUrl::with(['user', 'company'])
                ->where('company_id', $user->company_id)
                ->orderBy('created_at', 'desc')
                ->get();
        } elseif ($user->role_id == 3) {
            // Member: Show only their own short URLs
            $shortUrls = ShortUrl::with(['user', 'company'])
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('dashboard', compact('shortUrls', 'user'));
    }
}
