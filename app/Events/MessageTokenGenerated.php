<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageTokenGenerated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public int $conversationId, 
        public string $token 
    ) {}

    public function broadcastOn(): array
    {
        // return new Channel("chat.{$this->conversationId}");

        return [
        new Channel('chat.test'),
    ];
    }

    public function broadcastAs(): string
    {
        return 'MessageTokenGenerated';
    }

    
}