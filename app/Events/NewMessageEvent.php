<?php
// app/Events/NewMessageEvent.php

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

class NewMessageEvent implements ShouldBroadcastNow // Changed from ShouldBroadcast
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
        // Broadcast to admin dashboard channel for real-time notifications
        // Remove the conversation ID suffix so admin can subscribe to single channel
        return new Channel('admin-chat');
    }

    public function broadcastAs()
    {
        return 'new-message';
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
                'session_id' => $this->conversation->session_id,
                'user_name' => $this->conversation->user_name,
                'user_email' => $this->conversation->user_email,
                'status' => $this->conversation->status,
                'last_message_at' => $this->conversation->last_message_at->toISOString(),
                'has_unread_user_messages' => $this->conversation->has_unread_user_messages,
                'has_unread_admin_messages' => $this->conversation->has_unread_admin_messages
            ]
        ];
    }
}