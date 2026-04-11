<?php

namespace App\Events;

use App\Models\MadingItem;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MadingItemUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public MadingItem $madingItem,
        public string $action, // 'created', 'updated', 'deleted'
    ) {}

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('mading'),
        ];
    }

    /**
     * Data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'action' => $this->action,
            'item'   => $this->madingItem->load('user:id,name,avatar')->toArray(),
        ];
    }

    public function broadcastAs(): string
    {
        return 'mading.item.updated';
    }
}
