<?php

namespace App\Events;

use App\Models\ChatMessage;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;

class MessageSentEvent implements ShouldBroadcastNow
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    /**
     * @var ChatMessage $message
     */
    public ChatMessage $message;

    /**
     * @param ChatMessage $message
     */
    public function __construct(ChatMessage $message)
    {
        $this->message = $message;
    }

    /**
     * @return string[]
     */
    public function broadcastOn()
    {
        return ['chat.' . $this->message->chat_id];
        // return new PrivateChannel('chat.' . $this->message->chat_id);

    }

    /**
     * @return string
     */
    public function broadcastAs(): string
    {
        return 'message.sent';

        // return 'new-message';
    }

    /**
     * @return array
     */
    public function broadcastWith(): array
    {
        return [
            'id' => (int)$this->message->id,
            'chat_id' => (int)$this->message->chat_id,
            'sender_id' => (int)$this->message->sender_id,
            'message' => $this->message->message,
            'is_read' => (bool)$this->message->is_read,
            'status' => $this->message->status,
            'created_at' => $this->message->created_at->toDateTimeString(),
            'attachment' => $this->message->attachment,
        ];
    }
}
