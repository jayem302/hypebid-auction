<?php

namespace App\Events;

use App\Models\Auction;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class AuctionUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $auction;
    public $message;
    public $previousBidderId;

    public function __construct(Auction $auction, $message = '', $previousBidderId = null)
    {
        $this->auction = $auction;
        $this->message = $message;
        $this->previousBidderId = $previousBidderId;
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('auction.' . $this->auction->id),
        ];
    }

    public function broadcastWith(): array
    {
        // Kukunin natin agad kung sino ang highest bidder para ipasa sa Vue
        $highestBid = DB::table('bids')
            ->where('auction_id', $this->auction->id)
            ->orderBy('amount', 'desc')
            ->first();

        return [
            'auction_id' => $this->auction->id,
            'current_bid' => $this->auction->current_bid,
            'next_bid' => $this->auction->next_bid,
            'premium_fee' => $this->auction->premium_fee,
            'total_payable' => $this->auction->total_payable,
            'end_time' => $this->auction->end_time,
            'message' => $this->message,
            'previous_bidder_id' => $this->previousBidderId,
            // ETO YUNG CRITICAL NA KULANG PARA MAG-UPDATE YUNG BANNER:
            'highest_bidder_id' => $highestBid ? $highestBid->user_id : null,
        ];
    }

    public function broadcastAs(): string
    {
        return 'AuctionUpdated';
    }
}