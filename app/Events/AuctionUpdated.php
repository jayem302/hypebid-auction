<?php

namespace App\Events;

use App\Models\Auction;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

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
        // Broadcasts to a public channel specific to this auction
        return [
            new Channel('auction.' . $this->auction->id),
        ];
    }

    public function broadcastWith(): array
    {
        // The exact data that Vue.js will receive in real-time
        return [
            'auction_id' => $this->auction->id,
            'current_bid' => $this->auction->current_bid,
            'next_bid' => $this->auction->next_bid,
            'premium_fee' => $this->auction->premium_fee,
            'total_payable' => $this->auction->total_payable,
            'end_time' => $this->auction->end_time,
            'message' => $this->message,
            'previous_bidder_id' => $this->previousBidderId,
        ];
    }

    public function broadcastAs(): string
    {
        return 'AuctionUpdated';
    }
}