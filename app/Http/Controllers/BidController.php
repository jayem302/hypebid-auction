<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use App\Models\Bid;
use App\Models\AuctionParticipant;
use App\Events\AuctionUpdated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class BidController extends Controller
{
    /**
     * Process a new bid for an active auction.
     */
    public function placeBid(Request $request, $auctionId)
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json([
                'success' => false, 
                'message' => 'Unauthorized. Please login.'
            ], 401);
        }

        $auction = Auction::findOrFail($auctionId);

        // 1. ANTI-SHILL BIDDING: Prevent the seller from bidding on their own item
        if ($auction->seller_id === $user->id) {
            return response()->json([
                'success' => false, 
                'message' => 'Marketplace policy: You cannot bid on your own auction listing.'
            ], 403);
        }

        // 2. CHECK AUCTION STATUS: Ensure it is 'active' and the time has not expired
        if (strtolower($auction->status) !== 'active' || Carbon::now()->greaterThanOrEqualTo($auction->end_time)) {
            return response()->json([
                'success' => false, 
                'message' => 'This auction has already ended or is not active.'
            ], 403);
        }

        // 3. ENTRANCE FEE VALIDATION: Check if User paid the ₱10 Entrance Fee
        $participant = AuctionParticipant::where('user_id', $user->id)
                                         ->where('auction_id', $auction->id)
                                         ->first();

        if (!$participant || !$participant->has_paid) {
            return response()->json([
                'success' => false, 
                'message' => 'You must pay the ₱10 entrance fee to join this auction.'
            ], 403);
        }

        // 4. ANTI-SELF OUTBID: Prevent the current highest bidder from bidding against themselves
        $previousHighestBid = Bid::where('auction_id', $auction->id)->orderBy('amount', 'desc')->first();
        
        if ($previousHighestBid && $previousHighestBid->user_id === $user->id) {
            return response()->json([
                'success' => false, 
                'message' => 'You are already the highest bidder for this item.'
            ], 422);
        }

        // 5. SMART INCREMENT VALIDATION: Ensure the bid meets the minimum required jump
        $requiredNextBid = $auction->next_bid;
        $attemptedBid = $request->input('amount');

        if ($attemptedBid < $requiredNextBid) {
            return response()->json([
                'success' => false, 
                'message' => 'Bid must be at least ₱' . number_format($requiredNextBid, 2)
            ], 422);
        }

        $previousBidderId = $previousHighestBid ? $previousHighestBid->user_id : null;

        // 6. PROCESS BID SAFELY: Use Database Transactions
        try {
            DB::beginTransaction();

            $bid = Bid::create([
                'auction_id' => $auction->id,
                'user_id' => $user->id,
                'amount' => $attemptedBid,
                'increment_used' => $attemptedBid - ($auction->current_bid ?? $auction->starting_bid),
            ]);

            $auction->current_bid = $attemptedBid;

            // 7. ANTI-SNIPING LOGIC: If a bid is placed in the last 10 seconds, extend the timer
            $timeRemainingInSeconds = Carbon::now()->diffInSeconds($auction->end_time, false);
            
            if ($timeRemainingInSeconds > 0 && $timeRemainingInSeconds <= 10) {
                $auction->end_time = Carbon::parse($auction->end_time)->addSeconds(10);
            }

            $auction->save();

            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false, 
                'message' => 'An error occurred while saving your bid. Please try again.'
            ], 500);
        }

        // 8. REAL-TIME BROADCAST (Isolated safely so a websocket failure doesn't break the bid)
        try {
            broadcast(new AuctionUpdated($auction, 'A new bid was placed!', $previousBidderId));
        } catch (\Exception $e) {
            Log::error('Websocket broadcast failed: ' . $e->getMessage());
            // We ignore the error for the user because their bid was already saved successfully!
        }

        return response()->json([
            'success' => true,
            'message' => 'Bid placed successfully!',
            'auction' => $auction
        ]);
    }

    /**
     * Simulate paying the ₱10 Entrance Fee
     */
    public function payEntranceFee($auctionId)
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $participant = AuctionParticipant::firstOrCreate(
            ['user_id' => $user->id, 'auction_id' => $auctionId],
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
}