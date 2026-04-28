<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use App\Models\AuctionParticipant;
use App\Models\Claim; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail; 
use Illuminate\Support\Str; 
use Inertia\Inertia;

class AuctionController extends Controller
{
    /**
     * Display a listing of active auctions for the marketplace.
     */
    public function index()
    {
        // AUTO-SWEEP: Clean up expired auctions in the database before loading the page
        Auction::where('status', 'active')
            ->where('end_time', '<=', now())
            ->update(['status' => 'ended']);

        $auctions = Auction::withCount('bids')
            ->where('status', 'active')
            ->orderBy('end_time', 'asc')
            ->get();

        return Inertia::render('Bidder/Index', [
            'auctions' => $auctions,
            'currentUser' => auth()->user(),
        ]);
    }

    /**
     * Display a specific auction and check if the user has paid the entrance fee.
     */
    public function show($id)
    {
        $auction = Auction::findOrFail($id);
        
        // AUTO-SWEEP: Check this specific item and update DB if time is up
        if ($auction->status === 'active' && now()->greaterThanOrEqualTo($auction->end_time)) {
            $auction->update(['status' => 'ended']);
        }

        $user = Auth::user();
        
        $hasPaid = false;
        $hasBidded = false;

        $highestBid = DB::table('bids')
            ->where('auction_id', $auction->id)
            ->orderBy('amount', 'desc')
            ->first();

        $auction->highest_bidder_id = $highestBid ? $highestBid->user_id : null;

        if (!isset($auction->next_bid)) {
            $auction->next_bid = $auction->current_bid + ($auction->starting_bid * 0.1);
        }

        if ($user) {
            $participant = AuctionParticipant::where('user_id', $user->id)
                ->where('auction_id', $auction->id)
                ->first();
                
            $hasPaid = $participant ? $participant->has_paid : false;

            $hasBidded = DB::table('bids')
                ->where('auction_id', $auction->id)
                ->where('user_id', $user->id)
                ->exists();
        }

        return Inertia::render('Bidder/Show', [
            'initialAuction' => $auction,
            'hasPaid' => $hasPaid, 
            'hasBidded' => $hasBidded,
            'currentUser' => $user, 
        ]);
    }

    /**
     * Store a newly created auction listing in the database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:255', 
            'location' => 'required|string|max:255', 
            'estimated_price' => 'required|numeric|min:0',
            'starting_bid' => 'required|numeric|min:0',
            'end_time' => 'required|date|after:now',
            'images' => 'required|array', 
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048', 
            'thumbnail_index' => 'nullable|integer'
        ]);

        $imagePaths = [];

        if ($request->hasFile('images')) {
            $files = $request->file('images');
            $thumbnailIndex = $request->input('thumbnail_index', 0);

            foreach ($files as $index => $file) {
                $path = $file->store('auctions', 'public');
                if ($index == $thumbnailIndex) {
                    array_unshift($imagePaths, $path); 
                } else {
                    $imagePaths[] = $path;
                }
            }
        }

        Auction::create([
            'seller_id' => auth()->id(),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category' => $validated['category'], 
            'location' => $validated['location'], 
            'estimated_price' => $validated['estimated_price'],
            'starting_bid' => $validated['starting_bid'],
            'current_bid' => $validated['starting_bid'], 
            'images' => $imagePaths, 
            'end_time' => $validated['end_time'],
            'status' => 'pending',
        ]);

        return back()->with('success', 'Item submitted for admin approval!');
    }

    /**
     * Update the specified auction listing.
     */
    public function update(Request $request, $id)
    {
        $auction = Auction::where('seller_id', auth()->id())->findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:255', 
            'location' => 'required|string|max:255', 
            'estimated_price' => 'required|numeric|min:0',
            'starting_bid' => 'required|numeric|min:0',
            'end_time' => 'required|date|after:now',
        ]);

        $auction->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category' => $validated['category'], 
            'location' => $validated['location'], 
            'estimated_price' => $validated['estimated_price'],
            'starting_bid' => $validated['starting_bid'],
            'end_time' => $validated['end_time'],
            'status' => 'pending',
        ]);

        return back()->with('success', 'Auction updated and submitted for review.');
    }

    /**
     * Process dummy payment for auction entrance fee.
     */
    public function payEntranceFee($id)
    {
        $user = Auth::user();
        $auction = Auction::findOrFail($id);
        
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $participant = AuctionParticipant::firstOrCreate(
            ['user_id' => $user->id, 'auction_id' => $auction->id],
            ['has_paid' => true]
        );

        if (!$participant->has_paid) {
            $participant->update(['has_paid' => true]);
        }

        return response()->json([
            'success' => true, 
            'message' => 'Entrance fee paid successfully!'
        ]);
    }

    /**
     * Process the item claim, save to database, and send automated emails.
     */
    public function claimItem($id)
    {
        $auction = Auction::findOrFail($id);
        $user = Auth::user();

        // Get the true highest bidder from the bids table
        $highestBid = DB::table('bids')
            ->where('auction_id', $auction->id)
            ->orderBy('amount', 'desc')
            ->first();

        $actualHighestBidderId = $highestBid ? $highestBid->user_id : null;

        // Check if the auction time has ended based on database imprint
        $hasEnded = now()->greaterThanOrEqualTo($auction->end_time) || $auction->status === 'ended' || $auction->status === 'ENDED';

        // Security Check: Only the actual winner can claim and only if the auction time has ended
        if ((int)$actualHighestBidderId !== (int)$user->id || !$hasEnded) {
            return response()->json([
                'success' => false, 
                'message' => 'You are not authorized to claim this item.'
            ], 403);
        }

        // Force the database to show ended if they are claiming it
        if ($auction->status === 'active') {
            $auction->update(['status' => 'ended']);
        }

        // Prevent duplicate claims
        $existingClaim = Claim::where('auction_id', $auction->id)->first();
        if ($existingClaim) {
            return response()->json([
                'success' => true, 
                'reference_id' => $existingClaim->reference_id,
                'message' => 'You have already claimed this item.'
            ]);
        }

        // Generate a unique Reference ID (e.g., HYPE-0012-A8X9K)
        $referenceId = 'HYPE-' . str_pad($auction->id, 4, '0', STR_PAD_LEFT) . '-' . strtoupper(Str::random(5));

        // Save the claim to the database
        Claim::create([
            'reference_id' => $referenceId,
            'auction_id' => $auction->id,
            'user_id' => $user->id,
            'amount' => $auction->current_bid,
            'status' => 'pending'
        ]);

        $formattedBid = number_format($auction->current_bid, 2);

        // --- EMAIL LOGIC ---
        try {
            // Send to Admin
            $adminEmail = 'admin@hypebid.com'; 
            $adminSubject = "Item Claim Initiated: LOT #" . str_pad($auction->id, 4, '0', STR_PAD_LEFT);
            $adminMessage = "A user has initiated a claim for an auction.\n\n"
                          . "Reference ID: {$referenceId}\n"
                          . "Lot Number: {$auction->id}\n"
                          . "Item Title: {$auction->title}\n"
                          . "Winning Bid: ₱{$formattedBid}\n\n"
                          . "Winner Details:\n"
                          . "Name: {$user->name}\n"
                          . "Email: {$user->email}\n";

            Mail::raw($adminMessage, function ($mail) use ($adminEmail, $adminSubject) {
                $mail->to($adminEmail)->subject($adminSubject);
            });

            // Send to User
            $userSubject = "Hypebid - Claim Instructions for LOT #" . str_pad($auction->id, 4, '0', STR_PAD_LEFT);
            $userMessage = "Hi {$user->name},\n\n"
                         . "Congratulations on winning LOT #{$auction->id} ({$auction->title})!\n\n"
                         . "Your Claim Reference ID is: {$referenceId}\n\n"
                         . "Our admin team has been notified of your claim request. Please keep this Reference ID for your records. "
                         . "We will contact you shortly regarding the payment process and the release of your item.\n\n"
                         . "Thank you for using Hypebid!";

            Mail::raw($userMessage, function ($mail) use ($user, $userSubject) {
                $mail->to($user->email)->subject($userSubject);
            });

        } catch (\Exception $e) {
            \Log::error('Claim Email Failed: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'reference_id' => $referenceId,
            'message' => 'Claim initiated successfully.'
        ]);
    }
}