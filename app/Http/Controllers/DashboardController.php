<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Conversation;
use App\Models\Questionnaire;
use App\Models\QuestionnaireAnswer;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show the dashboard based on user role
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        } elseif ($user->isStaff()) {
            return $this->staffDashboard();
        } else {
            return $this->userDashboard();
        }
    }

    /**
     * Admin dashboard
     */
    private function adminDashboard()
    {
        $stats = [
            'total_users' => User::where('role', 'user')->count(),
            'total_staff' => User::where('role', 'staff')->count(),
            'pending_appointments' => Appointment::pending()->count(),
            'total_appointments' => Appointment::count(),
            'active_conversations' => Conversation::count(),
            'questionnaire_responses' => QuestionnaireAnswer::count(),
        ];

        $recentAppointments = Appointment::with(['user', 'staff'])
            ->latest()
            ->take(5)
            ->get();

        $recentUsers = User::where('role', 'user')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.admin', compact('stats', 'recentAppointments', 'recentUsers'));
    }

    /**
     * Staff dashboard
     */
    private function staffDashboard()
    {
        $user = auth()->user();

        $stats = [
            'my_appointments' => $user->staffAppointments()->count(),
            'pending_appointments' => $user->staffAppointments()->pending()->count(),
            'my_conversations' => $user->staffConversations()->count(),
            'upcoming_appointments' => $user->staffAppointments()->upcoming()->count(),
        ];

        $appointments = $user->staffAppointments()
            ->with('user')
            ->upcoming()
            ->take(10)
            ->get();

        $conversations = $user->staffConversations()
            ->with(['user', 'latestMessage'])
            ->latest('updated_at')
            ->take(5)
            ->get();

        return view('dashboard.staff', compact('stats', 'appointments', 'conversations'));
    }

    /**
     * User dashboard
     */
    private function userDashboard()
    {
        $user = auth()->user();

        $stats = [
            'my_appointments' => $user->appointments()->count(),
            'pending_appointments' => $user->appointments()->pending()->count(),
            'approved_appointments' => $user->appointments()->approved()->count(),
            'my_conversations' => $user->conversations()->count(),
        ];

        $appointments = $user->appointments()
            ->with('staff')
            ->upcoming()
            ->take(5)
            ->get();

        $questionnaires = Questionnaire::active()->get();

        return view('dashboard.user', compact('stats', 'appointments', 'questionnaires'));
    }
}
