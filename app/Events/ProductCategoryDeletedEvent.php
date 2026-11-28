<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ProductCategoryDeletedEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    private array $references;
    private bool $main;

    /**
     * Create a new event instance.
     */
    public function __construct(array $references, bool $main = false)
    {
        $this->references = $references;
        $this->main = $main;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('channel-name'),
        ];
    }

    public function getReferences(): array
    {
        return $this->references;
    }

    public function isMain(): bool
    {
        return $this->main;
    }

}
