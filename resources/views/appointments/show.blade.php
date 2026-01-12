@extends('layouts.app')

@section('title', 'Appointment Details')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold">Appointment Details</h1>
        <a href="{{ route('appointments.index') }}" class="text-blue-500 hover:text-blue-700">← Back to Appointments</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="grid grid-cols-2 gap-6">
            <div>
                <p class="text-sm text-gray-500">Date</p>
                <p class="font-medium text-lg">{{ $appointment->date->format('M d, Y') }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Time</p>
                <p class="font-medium text-lg">{{ $appointment->time }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Patient</p>
                <p class="font-medium">{{ $appointment->user->name }}</p>
                <p class="text-sm text-gray-600">{{ $appointment->user->email }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Staff</p>
                <p class="font-medium">{{ $appointment->staff->name ?? 'Not assigned' }}</p>
                @if($appointment->staff)
                <p class="text-sm text-gray-600">{{ $appointment->staff->email }}</p>
                @endif
            </div>
            <div>
                <p class="text-sm text-gray-500">Status</p>
                <span class="inline-block px-3 py-1 text-sm rounded
                    @if($appointment->status === 'approved') bg-green-100 text-green-800
                    @elseif($appointment->status === 'pending') bg-yellow-100 text-yellow-800
                    @else bg-red-100 text-red-800 @endif">
                    {{ ucfirst($appointment->status) }}
                </span>
            </div>
            <div>
                <p class="text-sm text-gray-500">Created</p>
                <p class="font-medium">{{ $appointment->created_at->format('M d, Y') }}</p>
            </div>
        </div>

        @if($appointment->notes)
        <div class="mt-6">
            <p class="text-sm text-gray-500 mb-2">Notes</p>
            <p class="p-4 bg-gray-50 rounded">{{ $appointment->notes }}</p>
        </div>
        @endif

        <!-- Actions -->
        <div class="mt-6 flex flex-wrap gap-4">
            @if((auth()->user()->isAdmin() || auth()->user()->isStaff()) && $appointment->status === 'pending')
            <form method="POST" action="{{ route('appointments.updateStatus', $appointment) }}">
                @csrf
                <input type="hidden" name="status" value="approved">
                <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">
                    Approve
                </button>
            </form>
            @endif

            @if($appointment->status !== 'canceled')
            <form method="POST" action="{{ route('appointments.cancel', $appointment) }}">
                @csrf
                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600"
                    onclick="return confirm('Are you sure you want to cancel this appointment?')">
                    Cancel Appointment
                </button>
            </form>
            @endif

            @if(auth()->user()->isAdmin())
            <form method="POST" action="{{ route('appointments.destroy', $appointment) }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-gray-700 text-white px-4 py-2 rounded-lg hover:bg-gray-800"
                    onclick="return confirm('Are you sure you want to delete this appointment?')">
                    Delete
                </button>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection
