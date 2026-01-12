@extends('layouts.app')

@section('title', 'Chat')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold">Conversations</h1>
        <a href="{{ route('chat.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">
            New Conversation
        </a>
    </div>

    <div class="bg-white rounded-lg shadow">
        @if($conversations->count() > 0)
        <div class="divide-y divide-gray-200">
            @foreach($conversations as $conversation)
            <a href="{{ route('chat.show', $conversation) }}" class="block hover:bg-gray-50 p-6 transition">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <h3 class="font-bold text-lg">
                            @if(auth()->user()->isUser())
                                {{ $conversation->staff->name ?? 'Staff' }}
                            @else
                                {{ $conversation->user->name }}
                            @endif
                        </h3>
                        <p class="text-sm text-gray-600 mt-1">
                            {{ $conversation->latestMessage ? Str::limit($conversation->latestMessage->message, 60) : 'No messages yet' }}
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            {{ $conversation->updated_at->diffForHumans() }}
                        </p>
                    </div>
                    <span class="text-blue-500">→</span>
                </div>
            </a>
            @endforeach
        </div>
        @else
        <div class="p-6 text-center text-gray-500">
            No conversations yet. Start a new conversation!
        </div>
        @endif
    </div>
</div>
@endsection
