<?php
// app/Events/AdminReplyEvent.php

namespace App\Events;

use App\Models\ChatConversation;
use App\Models\ChatMessage;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow; // Changed from ShouldBroadcast
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AdminReplyEvent implements ShouldBroadcastNow // Changed from ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $conversation;
    public $message;

    public function __construct(ChatConversation $conversation, ChatMessage $message)
    {
        $this->conversation = $conversation;
        $this->message = $message;
    }

    public function broadcastOn()
    {
        // Use session_id instead of conversation_id to match frontend subscription
        return new Channel('user-chat.' . $this->conversation->session_id);
    }

    public function broadcastAs()
    {
        return 'admin-reply';
    }

    public function broadcastWith()
    {
        return [
            'message' => [
                'id' => $this->message->id,
                'message' => $this->message->message,
                'sender_type' => $this->message->sender_type,
                'sender_name' => $this->message->sender_name,
                'created_at' => $this->message->created_at->toISOString(),
                'conversation_id' => $this->message->conversation_id
            ],
            'conversation' => [
                'id' => $this->conversation->id,
                'session_id' => $this->conversation->session_id
            ]
        ];
    }
}