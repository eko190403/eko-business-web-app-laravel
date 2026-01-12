<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentApiController extends Controller
{
    /**
     * Display a listing of appointments
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isAdmin() || $user->isStaff()) {
            $appointments = Appointment::with(['user', 'staff'])
                ->latest()
                ->paginate(20);
        } else {
            $appointments = $user->appointments()
                ->with('staff')
                ->latest()
                ->paginate(20);
        }

        return response()->json($appointments);
    }

    /**
     * Store a newly created appointment
     */
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required|date_format:H:i',
            'staff_id' => 'nullable|exists:users,id',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Check for conflicts
        if (Appointment::hasConflict($request->date, $request->time, $request->staff_id)) {
            return response()->json([
                'message' => 'This time slot is already booked.',
                'errors' => ['time' => ['This time slot is already booked.']]
            ], 422);
        }

        $appointment = Appointment::create([
            'user_id' => $request->user()->id,
            'staff_id' => $request->staff_id,
            'date' => $request->date,
            'time' => $request->time,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        $appointment->load(['user', 'staff']);

        return response()->json([
            'message' => 'Appointment created successfully.',
            'appointment' => $appointment
        ], 201);
    }

    /**
     * Display the specified appointment
     */
    public function show(Request $request, Appointment $appointment)
    {
        $user = $request->user();

        // Authorization check
        if (!$user->isAdmin() && !$user->isStaff() && $appointment->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $appointment->load(['user', 'staff']);

        return response()->json($appointment);
    }

    /**
     * Update the specified appointment
     */
    public function update(Request $request, Appointment $appointment)
    {
        $user = $request->user();

        // Authorization check
        if (!$user->isAdmin() && !$user->isStaff() && $appointment->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $request->validate([
            'date' => 'sometimes|required|date|after_or_equal:today',
            'time' => 'sometimes|required|date_format:H:i',
            'staff_id' => 'nullable|exists:users,id',
            'notes' => 'nullable|string|max:1000',
            'status' => 'sometimes|required|in:pending,approved,canceled',
        ]);

        // Check for conflicts if date/time changed
        if ($request->has('date') || $request->has('time')) {
            $date = $request->input('date', $appointment->date);
            $time = $request->input('time', $appointment->time);
            $staffId = $request->input('staff_id', $appointment->staff_id);

            if (Appointment::hasConflict($date, $time, $staffId, $appointment->id)) {
                return response()->json([
                    'message' => 'This time slot is already booked.',
                    'errors' => ['time' => ['This time slot is already booked.']]
                ], 422);
            }
        }

        $appointment->update($request->only(['date', 'time', 'staff_id', 'notes', 'status']));
        $appointment->load(['user', 'staff']);

        return response()->json([
            'message' => 'Appointment updated successfully.',
            'appointment' => $appointment
        ]);
    }

    /**
     * Remove the specified appointment
     */
    public function destroy(Request $request, Appointment $appointment)
    {
        $user = $request->user();

        // Only admin can delete appointments
        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $appointment->delete();

        return response()->json([
            'message' => 'Appointment deleted successfully.'
        ]);
    }
}
