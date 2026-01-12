<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\QuestionnaireAnswer;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AppointmentsExport;
use App\Exports\QuestionnaireAnswersExport;

class ExportController extends Controller
{
    /**
     * Export appointments to PDF
     */
    public function appointmentsPdf()
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isStaff()) {
            abort(403);
        }

        $appointments = Appointment::with(['user', 'staff'])->get();

        $pdf = Pdf::loadView('exports.appointments-pdf', compact('appointments'));
        
        return $pdf->download('appointments-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Export appointments to Excel
     */
    public function appointmentsExcel()
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isStaff()) {
            abort(403);
        }

        return Excel::download(new AppointmentsExport, 'appointments-' . date('Y-m-d') . '.xlsx');
    }

    /**
     * Export questionnaire results to PDF
     */
    public function questionnaireResultsPdf($questionnaireId)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isStaff()) {
            abort(403);
        }

        $answers = QuestionnaireAnswer::with(['questionnaire', 'user'])
            ->where('questionnaire_id', $questionnaireId)
            ->get();

        $pdf = Pdf::loadView('exports.questionnaire-results-pdf', compact('answers'));
        
        return $pdf->download('questionnaire-results-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Export questionnaire results to Excel
     */
    public function questionnaireResultsExcel($questionnaireId)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isStaff()) {
            abort(403);
        }

        return Excel::download(
            new QuestionnaireAnswersExport($questionnaireId), 
            'questionnaire-results-' . date('Y-m-d') . '.xlsx'
        );
    }
}
