<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Auction;
use App\Models\AuctionParticipant;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DummyAuctionSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create a Dummy Seller
        $seller = User::firstOrCreate(
            ['email' => 'seller@nellis.com'],
            [
                'name' => 'Nellis Seller',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Create a Dummy Buyer (This is who you will log in as to test)
        $buyer = User::firstOrCreate(
            ['email' => 'buyer@nellis.com'],
            [
                'name' => 'Test Bidder',
                'password' => Hash::make('password'),
            ]
        );

        // 3. Create a Dummy Auction (Starts now, ends in 2 days)
        $auction = Auction::create([
            'seller_id' => $seller->id,
            'title' => 'Apple MacBook Pro M3 (Open Box)',
            'description' => 'Perfect condition, returned item. Comes with original charger.',
            'estimated_price' => 80000.00,
            'current_bid' => 0.00, // Starts at 0
            'start_time' => Carbon::now(),
            'end_time' => Carbon::now()->addDays(2),
            'status' => 'ACTIVE',
        ]);

        // 4. Mark the Buyer as "Paid" for the P10 Entrance Fee
        AuctionParticipant::create([
            'user_id' => $buyer->id,
            'auction_id' => $auction->id,
            'has_paid' => true,
            'payment_id' => 'dummy_gcash_txn_123',
        ]);
        
        $this->command->info('Dummy Auction and Users created successfully!');
    }
}