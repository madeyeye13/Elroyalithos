<?php
// app/Models/ChatConversation.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatConversation extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'user_name',
        'user_email',
        'status',
        'last_message_at',
        'has_unread_admin_messages',
        'has_unread_user_messages',
        'auto_reply_sent'
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
        'has_unread_admin_messages' => 'boolean',
        'has_unread_user_messages' => 'boolean',
        'auto_reply_sent' => 'boolean'
    ];

    public function messages()
    {
        return $this->hasMany(ChatMessage::class, 'conversation_id');
    }

    public function latestMessage()
    {
        return $this->hasOne(ChatMessage::class, 'conversation_id')->latest();
    }
}