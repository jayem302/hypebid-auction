<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\AuctionController;
use App\Http\Controllers\IdentityVerificationController;
use App\Http\Controllers\AdminController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (No Login Required)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return Inertia::render('Home', [
        'currentUser' => auth()->user(),
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION, // 7.4 based on your server
    ]);
})->name('home');

Route::get('/auctions', [AuctionController::class, 'index'])->name('auction.index');

/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES (Login Required)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // --- PROFILE MANAGEMENT (Used by Account Settings Dropdown) ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- IDENTITY VERIFICATION ---
    Route::get('/verify-identity', [IdentityVerificationController::class, 'show'])->name('verification.show');
    Route::post('/verify-identity', [IdentityVerificationController::class, 'store'])->name('verification.store');

    // --- BIDDER ROUTES ---
    Route::get('/auctions/{id}', [AuctionController::class, 'show'])->name('auction.show');
    Route::post('/auctions/{id}/bid', [BidController::class, 'placeBid'])->name('auction.bid');
    
    // ✅ DINAGDAG: Route para sa Dummy Payment (Solves the 404 Error)
    Route::post('/auctions/{id}/pay-fee', [AuctionController::class, 'payEntranceFee'])->name('auctions.pay-fee');

    // --- SELLER ROUTES ---
    Route::get('/dashboard', function () {
        $myAuctions = \App\Models\Auction::where('seller_id', auth()->id())
                        ->orderBy('created_at', 'desc')
                        ->get();

        return Inertia::render('Seller/Dashboard', [
            'myAuctions' => $myAuctions
        ]);
    })->name('dashboard');

    Route::post('/auctions', [AuctionController::class, 'store'])->name('auctions.store');
    
    // ✅ DINAGDAG: Update Route para gumana ang "Update & Request Review"
    Route::put('/auctions/{id}', [AuctionController::class, 'update'])->name('auctions.update'); 

    // --- ADMIN ROUTES ---
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        
        // User Verification Approvals
        Route::post('/users/{id}/approve', [AdminController::class, 'approveUser'])->name('users.approve');
        Route::post('/users/{id}/reject', [AdminController::class, 'rejectUser'])->name('users.reject');
        
        // Item/Auction Approvals
        Route::post('/auctions/{id}/approve', [AdminController::class, 'approveAuction'])->name('auctions.approve');
        Route::post('/auctions/{id}/reject', [AdminController::class, 'rejectAuction'])->name('auctions.reject');
    });

});

require __DIR__.'/auth.php';