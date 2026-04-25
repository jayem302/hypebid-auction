<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Auction;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminController extends Controller
{
    public function index()
    {
        // 1. Data para sa Approvals Tab
        $pendingUsers = User::where('verification_status', 'pending')->get(); 
        $pendingAuctions = Auction::with('seller')->where('status', 'pending')->orderBy('created_at', 'desc')->get();

        // 2. Data para sa User Management Tab
        $allUsers = User::orderBy('created_at', 'desc')->get();

        // 3. Data para sa Auction Management Tab
        $allAuctions = Auction::with('seller')->orderBy('created_at', 'desc')->get();

        return Inertia::render('Admin/Dashboard', [
            'auth' => ['user' => auth()->user()],
            'pendingUsers' => $pendingUsers,
            'pendingAuctions' => $pendingAuctions,
            'allUsers' => $allUsers,          
            'allAuctions' => $allAuctions,     
            'stats' => [
                'pending_verifications' => $pendingUsers->count(),
                'pending_items' => $pendingAuctions->count(),
                'total_users' => $allUsers->count(),
                'active_auctions' => $allAuctions->where('status', 'active')->count(),
            ]
        ]);
    }

    // --- USER APPROVALS ---
    public function approveUser($id)
    {
        $user = User::findOrFail($id);
        $user->update(['verification_status' => 'approved']);
        return back()->with('success', 'User approved successfully.');
    }

    public function rejectUser($id)
    {
        $user = User::findOrFail($id);
        $user->update(['verification_status' => 'rejected']); 
        return back()->with('success', 'User rejected.');
    }

    // --- AUCTION ITEM APPROVALS ---
    public function approveAuction($id)
    {
        $auction = Auction::findOrFail($id);
        $auction->update(['status' => 'active']);
        return back()->with('success', 'Item approved and is now live!');
    }

    public function rejectAuction($id)
    {
        $auction = Auction::findOrFail($id);
        $auction->update(['status' => 'rejected']);
        return back()->with('success', 'Item rejected.');
    }
}