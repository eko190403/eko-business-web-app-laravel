@extends('layouts.app')

@section('title', 'User Dashboard')

@section('content')
<div class="space-y-6">
    <h1 class="text-3xl font-bold">User Dashboard</h1>
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-500 text-sm font-medium">Total Appointments</h3>
            <p class="text-3xl font-bold text-blue-600">{{ $stats['my_appointments'] }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-500 text-sm font-medium">Pending</h3>
            <p class="text-3xl font-bold text-yellow-600">{{ $stats['pending_appointments'] }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-500 text-sm font-medium">Approved</h3>
            <p class="text-3xl font-bold text-green-600">{{ $stats['approved_appointments'] }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-500 text-sm font-medium">Conversations</h3>
            <p class="text-3xl font-bold text-purple-600">{{ $stats['my_conversations'] }}</p>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold mb-4">Quick Actions</h2>
        <div class="flex gap-4">
            <a href="{{ route('appointments.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">
                Book Appointment
            </a>
            <a href="{{ route('chat.create') }}" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">
                Start Chat
            </a>
            <a href="{{ route('questionnaires.index') }}" class="bg-purple-500 text-white px-4 py-2 rounded-lg hover:bg-purple-600">
                Take Questionnaire
            </a>
        </div>
    </div>

    <!-- Upcoming Appointments -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold mb-4">Upcoming Appointments</h2>
        @if($appointments->count() > 0)
        <div class="space-y-3">
            @foreach($appointments as $appointment)
            <div class="border-l-4 border-blue-500 pl-4 py-2">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="font-medium">{{ $appointment->date->format('M d, Y') }} at {{ $appointment->time }}</p>
                        <p class="text-sm text-gray-600">Staff: {{ $appointment->staff->name ?? 'Not assigned' }}</p>
                        <span class="inline-block px-2 py-1 text-xs rounded
                            @if($appointment->status === 'approved') bg-green-100 text-green-800
                            @elseif($appointment->status === 'pending') bg-yellow-100 text-yellow-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ ucfirst($appointment->status) }}
                        </span>
                    </div>
                    <a href="{{ route('appointments.show', $appointment) }}" class="text-blue-500 hover:text-blue-700">View</a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-gray-500">No upcoming appointments</p>
        @endif
    </div>

    <!-- Available Questionnaires -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold mb-4">Available Questionnaires</h2>
        @if($questionnaires->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($questionnaires as $questionnaire)
            <div class="border rounded-lg p-4">
                <h3 class="font-bold text-lg">{{ $questionnaire->title }}</h3>
                <p class="text-gray-600 text-sm mb-2">{{ $questionnaire->description }}</p>
                <a href="{{ route('questionnaires.show', $questionnaire) }}" class="text-blue-500 hover:text-blue-700">Take Questionnaire →</a>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-gray-500">No questionnaires available</p>
        @endif
    </div>
</div>
@endsection
