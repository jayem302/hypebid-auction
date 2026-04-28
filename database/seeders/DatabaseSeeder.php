<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Auction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Bidder (Unverified ID, Unverified Email)
        User::create([
            'name' => 'BIDDER',
            'email' => 'test@bidder.ph',
            'password' => Hash::make('password'),
            'role' => 'bidder',
            'verification_status' => 'unverified',
            'email_verified_at' => null, 
        ]);

        // 2. Create Bidder 2 (Unverified ID, Unverified Email)
        User::create([
            'name' => 'BIDDER 2',
            'email' => 'test@bidder2.ph',
            'password' => Hash::make('password'),
            'role' => 'bidder',
            'verification_status' => 'unverified',
            'email_verified_at' => null,
        ]);

        // 3. Create Seller (Unverified ID, Unverified Email)
        $seller = User::create([
            'name' => 'SELLER',
            'email' => 'test@seller.ph',
            'password' => Hash::make('password'),
            'role' => 'seller',
            'verification_status' => 'unverified',
            'email_verified_at' => null,
        ]);

        // 4. Create Admin (Verified ID, Verified Email)
        User::create([
            'name' => 'ADMIN',
            'email' => 'test@admin.ph',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'verification_status' => 'verified', 
            'email_verified_at' => Carbon::now(), 
        ]);

        // 5. Create ACTIVE Auctions
        Auction::create([
            'seller_id' => $seller->id,
            'title' => 'Apple MacBook Pro M3 Max 1TB',
            'description' => "Brand new, sealed in box.\n\nSpecs:\n- 36GB Unified Memory\n- 1TB SSD Storage\n- Space Black",
            'category' => 'Electronics',
            'location' => 'Quezon City, Metro Manila',
            'estimated_price' => 200000.00,
            'starting_bid' => 150000.00,
            'current_bid' => 155000.00,
            'images' => json_encode(['https://placehold.co/800x600/f8fafc/333333?text=MacBook+Pro+M3']),
            'end_time' => Carbon::now()->addDays(2),
            'status' => 'active',
        ]);

        Auction::create([
            'seller_id' => $seller->id,
            'title' => 'Dyson V15 Detect Absolute',
            'description' => 'Open box condition. Complete accessories with laser fluffy optic head.',
            'category' => 'Appliances',
            'location' => 'Makati City',
            'estimated_price' => 50000.00,
            'starting_bid' => 25000.00,
            'current_bid' => 28000.00,
            'images' => json_encode(['https://placehold.co/800x600/f8fafc/333333?text=Dyson+V15']),
            'end_time' => Carbon::now()->addHours(5),
            'status' => 'active',
        ]);

        // 6. Create PENDING Auction (Waiting for admin approval)
        Auction::create([
            'seller_id' => $seller->id,
            'title' => 'Herman Miller Aeron Chair (Size B)',
            'description' => 'Used for 1 year, mint condition. Fully loaded with posture fit SL.',
            'category' => 'Furniture',
            'location' => 'BGC, Taguig',
            'estimated_price' => 80000.00,
            'starting_bid' => 40000.00,
            'current_bid' => 40000.00,
            'images' => json_encode(['https://placehold.co/800x600/f8fafc/333333?text=Aeron+Chair']),
            'end_time' => Carbon::now()->addDays(5),
            'status' => 'pending',
        ]);

        // 7. Create ENDED Auction (To test the closed/winning UI states)
        Auction::create([
            'seller_id' => $seller->id,
            'title' => 'Sony PlayStation 5 Disc Edition',
            'description' => 'Lightly used. Comes with 2 DualSense controllers and original cables.',
            'category' => 'Toys & Games',
            'location' => 'Manila',
            'estimated_price' => 30000.00,
            'starting_bid' => 15000.00,
            'current_bid' => 25500.00,
            'images' => json_encode(['https://placehold.co/800x600/f8fafc/333333?text=PlayStation+5']),
            'end_time' => Carbon::now()->subDays(1), // Set in the past so it is automatically ended
            'status' => 'ended',
        ]);
    }
}