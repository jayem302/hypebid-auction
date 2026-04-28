<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Auction;
use App\Models\Claim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;

class AdminController extends Controller
{
    /**
     * Display the Admin Dashboard with all necessary data.
     */
    public function index()
    {
        // 1. AUTO-SWEEP: Automatically update expired active auctions to 'ended' in the database
        Auction::where('status', 'active')
            ->where('end_time', '<=', now())
            ->update(['status' => 'ended']);

        // 2. Data for Approvals Tab
        $pendingUsers = User::where('verification_status', 'pending')->get(); 
        $pendingAuctions = Auction::with('seller')->where('status', 'pending')->orderBy('created_at', 'desc')->get();

        // 3. Data for User Management Tab
        $allUsers = User::orderBy('created_at', 'desc')->get();

        // 4. Data for Auction Management Tab
        $allAuctions = Auction::with('seller')->orderBy('created_at', 'desc')->get();

        // 5. Data for Claims Manager Tab
        $claims = Claim::with(['user', 'auction'])->orderBy('created_at', 'desc')->get();

        return Inertia::render('Admin/Dashboard', [
            'auth' => ['user' => auth()->user()],
            'pendingUsers' => $pendingUsers,
            'pendingAuctions' => $pendingAuctions,
            'allUsers' => $allUsers,          
            'allAuctions' => $allAuctions,     
            'claims' => $claims, 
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
        $user->update(['verification_status' => 'verified']);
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

    // --- CLAIMS MANAGEMENT (UPGRADED WITH EMAIL NOTIFICATIONS) ---
    /**
     * Update the status of a claim and notify the user via email.
     */
    public function updateClaimStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed'
        ]);

        // Find the claim and eager load the user and auction for the email
        $claim = Claim::with(['user', 'auction'])->findOrFail($id);
        
        // Update the status in the database
        $claim->update(['status' => $request->status]);

        // Send Email Notification to the user based on the new status
        try {
            $user = $claim->user;
            $auction = $claim->auction;
            $statusName = strtoupper($request->status);
            
            $subject = "Hypebid Update: Claim {$statusName} for LOT #" . str_pad($auction->id, 4, '0', STR_PAD_LEFT);
            
            if ($request->status === 'processing') {
                $message = "Hi {$user->name},\n\n"
                         . "Good news! We have verified your payment for LOT #{$auction->id} ({$auction->title}).\n"
                         . "Your item is now being processed and packed securely.\n\n"
                         . "Reference ID: {$claim->reference_id}\n\n"
                         . "We will notify you again once your item is ready for shipping or pickup.\n\n"
                         . "Thank you,\nThe Hypebid Team";
            } elseif ($request->status === 'completed') {
                $message = "Hi {$user->name},\n\n"
                         . "Your claimed item LOT #{$auction->id} ({$auction->title}) has been marked as COMPLETED!\n\n"
                         . "The item has been successfully handed over to our courier or has been picked up.\n"
                         . "Reference ID: {$claim->reference_id}\n\n"
                         . "Thank you for participating and trusting Hypebid. Enjoy your new premium item!\n\n"
                         . "Best,\nThe Hypebid Team";
            } else {
                // Fallback for pending or other statuses
                $message = "Your claim status for LOT #{$auction->id} has been updated to: {$statusName}.";
            }

            // Send the email
            Mail::raw($message, function ($mail) use ($user, $subject) {
                $mail->to($user->email)->subject($subject);
            });

        } catch (\Exception $e) {
            // Log the error if the email fails, but don't break the application
            \Log::error('Claim Status Update Email Failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Claim status updated to ' . $request->status . ' and user has been notified.');
    }
}