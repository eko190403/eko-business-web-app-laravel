@extends('layouts.app')

@section('title', 'Appointments')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold">Appointments</h1>
        @if(auth()->user()->isUser())
        <a href="{{ route('appointments.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">
            Book Appointment
        </a>
        @endif
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        @if($appointments->count() > 0)
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date & Time</th>
                    @if(!auth()->user()->isUser())
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                    @endif
                    @if(!auth()->user()->isStaff())
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Staff</th>
                    @endif
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($appointments as $appointment)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div>
                            <p class="font-medium">{{ $appointment->date->format('M d, Y') }}</p>
                            <p class="text-sm text-gray-500">{{ $appointment->time }}</p>
                        </div>
                    </td>
                    @if(!auth()->user()->isUser())
                    <td class="px-6 py-4 whitespace-nowrap">{{ $appointment->user->name }}</td>
                    @endif
                    @if(!auth()->user()->isStaff())
                    <td class="px-6 py-4 whitespace-nowrap">{{ $appointment->staff->name ?? 'Not assigned' }}</td>
                    @endif
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded
                            @if($appointment->status === 'approved') bg-green-100 text-green-800
                            @elseif($appointment->status === 'pending') bg-yellow-100 text-yellow-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ ucfirst($appointment->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ route('appointments.show', $appointment) }}" class="text-blue-500 hover:text-blue-700">View</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="px-6 py-4">
            {{ $appointments->links() }}
        </div>
        @else
        <div class="p-6 text-center text-gray-500">
            No appointments found.
        </div>
        @endif
    </div>
</div>
@endsection
