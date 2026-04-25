<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use App\Models\AuctionParticipant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class AuctionController extends Controller
{
    /**
     * Display a listing of active auctions for the marketplace.
     */
    public function index()
    {
        $auctions = Auction::where('status', 'active')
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
        $user = Auth::user();
        
        $hasPaid = false;

        if ($user) {
            $participant = AuctionParticipant::where('user_id', $user->id)
                ->where('auction_id', $auction->id)
                ->first();
                
            $hasPaid = $participant ? $participant->has_paid : false;
        }

        return inertia('Bidder/Show', [
            'initialAuction' => $auction,
            'hasPaid' => $hasPaid, 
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
            'category' => 'required|string|max:255', // Validating category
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
                    array_unshift($imagePaths, $path); // Put thumbnail first
                } else {
                    $imagePaths[] = $path;
                }
            }
        }

        Auction::create([
            'seller_id' => auth()->id(),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category' => $validated['category'], // Saving category to DB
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
            'category' => 'required|string|max:255', // Validating category on update
            'location' => 'required|string|max:255', 
            'estimated_price' => 'required|numeric|min:0',
            'starting_bid' => 'required|numeric|min:0',
            'end_time' => 'required|date|after:now',
        ]);

        $auction->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category' => $validated['category'], // Updating category in DB
            'location' => $validated['location'], 
            'estimated_price' => $validated['estimated_price'],
            'starting_bid' => $validated['starting_bid'],
            'end_time' => $validated['end_time'],
            'status' => 'pending', // Revert to pending for admin to review again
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
}