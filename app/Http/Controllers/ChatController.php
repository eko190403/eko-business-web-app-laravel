<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    /**
     * Display chat interface
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin() || $user->isStaff()) {
            $conversations = Conversation::with(['user', 'latestMessage'])
                ->latest('updated_at')
                ->get();
        } else {
            $conversations = $user->conversations()
                ->with(['staff', 'latestMessage'])
                ->latest('updated_at')
                ->get();
        }

        return view('chat.index', compact('conversations'));
    }

    /**
     * Show specific conversation
     */
    public function show($conversationId)
    {
        $user = auth()->user();
        $conversation = Conversation::with(['user', 'staff'])->findOrFail($conversationId);

        // Authorization check
        if (!$user->isAdmin() && !$user->isStaff() && $conversation->user_id !== $user->id) {
            abort(403);
        }

        $messages = $conversation->messages()
            ->with('sender')
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark messages as read
        $conversation->markAsRead($user->id);

        return view('chat.show', compact('conversation', 'messages'));
    }

    /**
     * Create new conversation
     */
    public function create()
    {
        $user = auth()->user();

        if ($user->isUser()) {
            // Users can create conversations with staff
            $staff = User::whereIn('role', ['staff', 'admin'])->get();
            return view('chat.create', compact('staff'));
        }

        // Staff/Admin can create conversations with users
        $users = User::where('role', 'user')->get();
        return view('chat.create', compact('users'));
    }

    /**
     * Store new conversation
     */
    public function store(Request $request)
    {
        $user = auth()->user();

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
        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $user->id,
            'sender_type' => $user->role,
            'message' => $request->message,
        ]);

        $conversation->touch();

        return redirect()->route('chat.show', $conversation->id)
            ->with('success', 'Conversation started successfully.');
    }

    /**
     * Send message
     */
    public function sendMessage(Request $request, $conversationId)
    {
        $user = auth()->user();
        $conversation = Conversation::findOrFail($conversationId);

        // Authorization check
        if (!$user->isAdmin() && !$user->isStaff() && $conversation->user_id !== $user->id) {
            abort(403);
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

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message->load('sender'),
            ]);
        }

        return back()->with('success', 'Message sent successfully.');
    }

    /**
     * Get new messages (for AJAX polling)
     */
    public function getMessages(Request $request, $conversationId)
    {
        $user = auth()->user();
        $conversation = Conversation::findOrFail($conversationId);

        // Authorization check
        if (!$user->isAdmin() && !$user->isStaff() && $conversation->user_id !== $user->id) {
            abort(403);
        }

        $afterId = $request->input('after', 0);

        $messages = $conversation->messages()
            ->with('sender')
            ->where('id', '>', $afterId)
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark new messages as read
        $conversation->messages()
            ->where('id', '>', $afterId)
            ->where('sender_id', '!=', $user->id)
            ->update(['is_read' => true]);

        $unreadCount = $conversation->unreadCount($user->id);

        return response()->json([
            'messages' => $messages,
            'unread_count' => $unreadCount,
        ]);
    }

    /**
     * Get unread message counts for all conversations
     */
    public function getUnreadCounts()
    {
        $user = auth()->user();

        if ($user->isAdmin() || $user->isStaff()) {
            $conversations = Conversation::all();
        } else {
            $conversations = $user->conversations;
        }

        $counts = [];
        foreach ($conversations as $conversation) {
            $counts[$conversation->id] = $conversation->unreadCount($user->id);
        }

        return response()->json($counts);
    }
}
