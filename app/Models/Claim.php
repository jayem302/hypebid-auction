<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Claim extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_id',
        'auction_id',
        'user_id',
        'amount',
        'status',
    ];

    /**
     * Get the auction associated with the claim.
     */
    public function auction()
    {
        return $this->belongsTo(Auction::class);
    }

    /**
     * Get the user who made the claim.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}