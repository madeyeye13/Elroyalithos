<?php
// app/Http/Controllers/ChatController.php

namespace App\Http\Controllers;

use App\Models\ChatConversation;
use App\Models\ChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Events\NewMessageEvent;
use App\Events\AdminReplyEvent;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'user_name' => 'nullable|string|max:100',
            'user_email' => 'nullable|email|max:100',
            'session_id' => 'nullable|string'
        ]);

        // Use provided session ID or generate one
        $sessionId = $request->session_id ?: Session::getId();
        
        // Find or create conversation
        $conversation = ChatConversation::firstOrCreate(
            ['session_id' => $sessionId],
            [
                'user_name' => $request->user_name,
                'user_email' => $request->user_email,
                'status' => 'active',
                'last_message_at' => now()
            ]
        );

        // Update user info if provided
        if ($request->user_name || $request->user_email) {
            $conversation->update([
                'user_name' => $request->user_name ?: $conversation->user_name,
                'user_email' => $request->user_email ?: $conversation->user_email
            ]);
        }

        // Create user message
        $message = ChatMessage::create([
            'conversation_id' => $conversation->id,
            'message' => $request->message,
            'sender_type' => 'user',
            'sender_name' => $conversation->user_name ?: 'Guest'
        ]);

        // Update conversation
        $conversation->update([
            'last_message_at' => now(),
            'has_unread_user_messages' => true
        ]);

        $botReply = null;
        
        // Send auto-reply only once
        if (!$conversation->auto_reply_sent) {
            $botReply = ChatMessage::create([
                'conversation_id' => $conversation->id,
                'message' => "Hi there! 👋 Thanks for reaching out. I'm ElBot, and I'll connect you with our team. We typically reply within 1 minute!",
                'sender_type' => 'bot',
                'sender_name' => 'ElBot'
            ]);

            $conversation->update(['auto_reply_sent' => true]);
        }

        // Broadcast new message to admin
        try {
            broadcast(new NewMessageEvent($conversation, $message));
        } catch (\Exception $e) {
            Log::error('Failed to broadcast new message: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => $message->load('conversation'),
            'conversation_id' => $conversation->id,
            'bot_reply' => $botReply
        ]);
    }

    public function getMessages(Request $request)
    {
        // Use session_id or conversation_id from request
        $sessionId = $request->session_id ?: Session::getId();
        $conversationId = $request->conversation_id;
        
        $conversation = null;
        
        if ($conversationId) {
            $conversation = ChatConversation::find($conversationId);
        }
        
        if (!$conversation) {
            $conversation = ChatConversation::where('session_id', $sessionId)->first();
        }
        
        if (!$conversation) {
            return response()->json(['messages' => []]);
        }

        $messages = $conversation->messages()
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark admin messages as read
        $conversation->messages()
            ->where('sender_type', 'admin')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $conversation->update(['has_unread_admin_messages' => false]);

        return response()->json([
            'messages' => $messages,
            'conversation_id' => $conversation->id
        ]);
    }

    public function adminDashboard()
    {
        if (!auth()->check() || !auth()->user()->is_admin) {
            return redirect()->route('login');
        }

        $conversations = ChatConversation::with(['latestMessage'])
            ->where('status', 'active')
            ->orderBy('last_message_at', 'desc')
            ->get();

        return view('admin.chat-dashboard', compact('conversations'));
    }

    public function getConversation(Request $request, $id)
    {
        if (!auth()->check() || !auth()->user()->is_admin) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $conversation = ChatConversation::with('messages')->findOrFail($id);
        
        // Mark user messages as read
        $conversation->messages()
            ->where('sender_type', 'user')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $conversation->update(['has_unread_user_messages' => false]);

        return response()->json($conversation);
    }

    public function adminReply(Request $request, $id)
    {
        if (!auth()->check() || !auth()->user()->is_admin) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $request->validate([
            'message' => 'required|string|max:1000'
        ]);

        $conversation = ChatConversation::findOrFail($id);

        $message = ChatMessage::create([
            'conversation_id' => $conversation->id,
            'message' => $request->message,
            'sender_type' => 'admin',
            'sender_name' => auth()->user()->name
        ]);

        $conversation->update([
            'last_message_at' => now(),
            'has_unread_admin_messages' => true
        ]);

        // Broadcast reply to user using session_id instead of conversation_id
        try {
            broadcast(new AdminReplyEvent($conversation, $message));
        } catch (\Exception $e) {
            Log::error('Failed to broadcast admin reply: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }

    public function endChat($id)
{
    if (!auth()->check() || !auth()->user()->is_admin) {
        return response()->json(['error' => 'Unauthorized'], 403);
    }

    $conversation = ChatConversation::findOrFail($id);

    $conversation->update([
        'status' => 'closed'
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Chat ended successfully.'
    ]);
}




}