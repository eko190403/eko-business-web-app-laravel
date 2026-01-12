@extends('layouts.app')

@section('title', 'Staff Dashboard')

@section('content')
<div class="space-y-6">
    <h1 class="text-3xl font-bold">Staff Dashboard</h1>
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-500 text-sm font-medium">My Appointments</h3>
            <p class="text-3xl font-bold text-blue-600">{{ $stats['my_appointments'] }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-500 text-sm font-medium">Pending</h3>
            <p class="text-3xl font-bold text-yellow-600">{{ $stats['pending_appointments'] }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-500 text-sm font-medium">Upcoming</h3>
            <p class="text-3xl font-bold text-green-600">{{ $stats['upcoming_appointments'] }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-500 text-sm font-medium">Conversations</h3>
            <p class="text-3xl font-bold text-purple-600">{{ $stats['my_conversations'] }}</p>
        </div>
    </div>

    <!-- Appointments -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold mb-4">My Appointments</h2>
        @if($appointments->count() > 0)
        <div class="space-y-3">
            @foreach($appointments as $appointment)
            <div class="border-l-4 border-blue-500 pl-4 py-2">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="font-medium">{{ $appointment->date->format('M d, Y') }} at {{ $appointment->time }}</p>
                        <p class="text-sm text-gray-600">Patient: {{ $appointment->user->name }}</p>
                        <span class="inline-block px-2 py-1 text-xs rounded
                            @if($appointment->status === 'approved') bg-green-100 text-green-800
                            @elseif($appointment->status === 'pending') bg-yellow-100 text-yellow-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ ucfirst($appointment->status) }}
                        </span>
                    </div>
                    <a href="{{ route('appointments.show', $appointment) }}" class="text-blue-500 hover:text-blue-700">Manage</a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-gray-500">No appointments assigned</p>
        @endif
    </div>

    <!-- Recent Conversations -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold mb-4">Recent Conversations</h2>
        @if($conversations->count() > 0)
        <div class="space-y-3">
            @foreach($conversations as $conversation)
            <div class="border-b pb-3">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="font-medium">{{ $conversation->user->name }}</p>
                        <p class="text-sm text-gray-600">
                            {{ $conversation->latestMessage ? Str::limit($conversation->latestMessage->message, 50) : 'No messages yet' }}
                        </p>
                    </div>
                    <a href="{{ route('chat.show', $conversation) }}" class="text-blue-500 hover:text-blue-700">Open</a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-gray-500">No conversations yet</p>
        @endif
    </div>
</div>
@endsection
