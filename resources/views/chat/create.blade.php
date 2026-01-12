@extends('layouts.app')

@section('title', 'Start Conversation')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Start New Conversation</h1>
    
    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('chat.store') }}">
            @csrf
            
            <div class="mb-4">
                <label for="recipient_id" class="block text-gray-700 font-medium mb-2">
                    @if(auth()->user()->isUser())
                        Select Staff Member
                    @else
                        Select User
                    @endif
                </label>
                <select name="recipient_id" id="recipient_id" required
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Select --</option>
                    @if(auth()->user()->isUser())
                        @foreach($staff as $member)
                        <option value="{{ $member->id }}">{{ $member->name }} ({{ ucfirst($member->role) }})</option>
                        @endforeach
                    @else
                        @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    @endif
                </select>
            </div>
            
            <div class="mb-4">
                <label for="message" class="block text-gray-700 font-medium mb-2">First Message</label>
                <textarea name="message" id="message" rows="4" required
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('message') }}</textarea>
            </div>
            
            <div class="flex gap-4">
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600">
                    Start Conversation
                </button>
                <a href="{{ route('chat.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
