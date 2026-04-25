<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Auction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'seller_id',
        'title',
        'description',
        'location',     // ✅ ADDED LOCATION HERE
        'estimated_price',
        'starting_bid', 
        'current_bid',
        'images',       
        'start_time',
        'end_time',
        'status',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'estimated_price' => 'decimal:2',
        'starting_bid' => 'decimal:2', 
        'current_bid' => 'decimal:2',
        'images' => 'array', 
    ];

    protected $appends = [
        'next_bid',
        'premium_fee',
        'total_payable'
    ];

    public function getNextBidAttribute(): float
    {
        $current = $this->current_bid > 0 ? $this->current_bid : ($this->starting_bid ?? 0);

        if ($current < 50) {
            return $current + 10;
        } elseif ($current >= 51 && $current <= 100) {
            return $current + 50;
        } elseif ($current >= 101 && $current <= 300) {
            return $current + 50;
        } else {
            return $current + 100;
        }
    }

    public function getPremiumFeeAttribute(): float
    {
        return $this->current_bid * 0.10;
    }

    public function getTotalPayableAttribute(): float
    {
        return $this->current_bid + $this->premium_fee;
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class)->orderBy('amount', 'desc');
    }

    public function participants(): HasMany
    {
        return $this->hasMany(AuctionParticipant::class);
    }
}