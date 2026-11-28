<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AccountUpdateEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    protected array $data;
    protected string $channel;
    protected string $category;

    /**
     * Create a new event instance.
     */
    public function __construct(array $data, string $channel, string $category)
    {
        $this->data = $data;
        $this->channel = $channel;
        $this->category = $category;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('channel-name'),
        ];
    }

    public function getData(): array
    {
        return $this->data;
    }

    public function getChannel(): string
    {
        return $this->channel;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

}
