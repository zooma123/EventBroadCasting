<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class UserEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;

    public function __construct(string $message)
    {
        $this->message = $message;
        Log::info('UserEvent constructed with message: ' . $message);
    }

    public function broadcastOn(): Channel
    {
        Log::info('Broadcasting on channel: users');
        return new Channel('users');
    }

    public function broadcastAs(): string
    {
        Log::info('Broadcasting as: UserEvent');
        return 'UserEvent';
    }

    public function broadcastWith(): array
    {
        Log::info('Broadcasting payload: ' . $this->message);
        return [
            'message' => $this->message,
        ];
    }
}
