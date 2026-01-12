<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\AppointmentApproved;

class AppointmentController extends Controller
{
    /**
     * Display a listing of appointments
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin() || $user->isStaff()) {
            $appointments = Appointment::with(['user', 'staff'])
                ->latest()
                ->paginate(15);
        } else {
            $appointments = $user->appointments()
                ->with('staff')
                ->latest()
                ->paginate(15);
        }

        return view('appointments.index', compact('appointments'));
    }

    /**
     * Show the form for creating a new appointment
     */
    public function create()
    {
        $staff = User::where('role', 'staff')->get();
        return view('appointments.create', compact('staff'));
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
            return back()->withErrors(['time' => 'This time slot is already booked.'])->withInput();
        }

        $appointment = Appointment::create([
            'user_id' => auth()->id(),
            'staff_id' => $request->staff_id,
            'date' => $request->date,
            'time' => $request->time,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        return redirect()->route('appointments.index')
            ->with('success', 'Appointment created successfully.');
    }

    /**
     * Display the specified appointment
     */
    public function show(Appointment $appointment)
    {
        $user = auth()->user();

        // Authorization check
        if (!$user->isAdmin() && !$user->isStaff() && $appointment->user_id !== $user->id) {
            abort(403);
        }

        $appointment->load(['user', 'staff']);
        return view('appointments.show', compact('appointment'));
    }

    /**
     * Update appointment status
     */
    public function updateStatus(Request $request, Appointment $appointment)
    {
        $user = auth()->user();

        // Only staff and admin can update status
        if (!$user->isAdmin() && !$user->isStaff()) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:pending,approved,canceled',
        ]);

        $appointment->update([
            'status' => $request->status,
        ]);

        // Send email notification if approved
        if ($request->status === 'approved') {
            try {
                Mail::to($appointment->user->email)->send(new AppointmentApproved($appointment));
            } catch (\Exception $e) {
                // Log error but don't fail the request
                \Log::error('Failed to send appointment email: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Appointment status updated successfully.');
    }

    /**
     * Cancel appointment
     */
    public function cancel(Appointment $appointment)
    {
        $user = auth()->user();

        // Users can only cancel their own appointments
        if (!$user->isAdmin() && !$user->isStaff() && $appointment->user_id !== $user->id) {
            abort(403);
        }

        $appointment->update(['status' => 'canceled']);

        return back()->with('success', 'Appointment canceled successfully.');
    }

    /**
     * Remove the specified appointment
     */
    public function destroy(Appointment $appointment)
    {
        // Only admin can delete appointments
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $appointment->delete();

        return redirect()->route('appointments.index')
            ->with('success', 'Appointment deleted successfully.');
    }
}
