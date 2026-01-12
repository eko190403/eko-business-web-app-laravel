<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class ChatApiController extends Controller
{
    /**
     * Get all conversations for authenticated user
     */
    public function conversations(Request $request)
    {
        $user = $request->user();

        if ($user->isAdmin() || $user->isStaff()) {
            $conversations = Conversation::with(['user', 'staff', 'latestMessage'])
                ->latest('updated_at')
                ->get();
        } else {
            $conversations = $user->conversations()
                ->with(['staff', 'latestMessage'])
                ->latest('updated_at')
                ->get();
        }

        // Add unread count to each conversation
        $conversations->each(function ($conversation) use ($user) {
            $conversation->unread_count = $conversation->unreadCount($user->id);
        });

        return response()->json($conversations);
    }

    /**
     * Create new conversation
     */
    public function createConversation(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'recipient_id' => 'required|exists:users,id',
            'message' => 'required|string|max:1000',
        ]);

        // Check if conversation already exists
        if ($user->isUser()) {
            $conversation = Conversation::firstOrCreate([
                'user_id' => $user->id,
                'staff_id' => $request->recipient_id,
            ]);
        } else {
            $conversation = Conversation::firstOrCreate([
                'user_id' => $request->recipient_id,
                'staff_id' => $user->id,
            ]);
        }

        // Create first message
        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $user->id,
            'sender_type' => $user->role,
            'message' => $request->message,
        ]);

        $conversation->touch();
        $conversation->load(['user', 'staff', 'latestMessage']);

        return response()->json([
            'message' => 'Conversation created successfully.',
            'conversation' => $conversation
        ], 201);
    }

    /**
     * Get messages for a conversation
     */
    public function messages(Request $request, Conversation $conversation)
    {
        $user = $request->user();

        // Authorization check
        if (!$user->isAdmin() && !$user->isStaff() && $conversation->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $afterId = $request->input('after', 0);

        $messages = $conversation->messages()
            ->with('sender')
            ->where('id', '>', $afterId)
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark messages as read
        $conversation->messages()
            ->where('id', '>', $afterId)
            ->where('sender_id', '!=', $user->id)
            ->update(['is_read' => true]);

        return response()->json([
            'messages' => $messages,
            'unread_count' => $conversation->unreadCount($user->id)
        ]);
    }

    /**
     * Send message in a conversation
     */
    public function sendMessage(Request $request, Conversation $conversation)
    {
        $user = $request->user();

        // Authorization check
        if (!$user->isAdmin() && !$user->isStaff() && $conversation->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $user->id,
            'sender_type' => $user->role,
            'message' => $request->message,
        ]);

        $conversation->touch();
        $message->load('sender');

        return response()->json([
            'message' => 'Message sent successfully.',
            'data' => $message
        ], 201);
    }
}
