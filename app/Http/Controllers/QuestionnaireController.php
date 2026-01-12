<?php

namespace App\Http\Controllers;

use App\Models\Questionnaire;
use App\Models\QuestionnaireAnswer;
use Illuminate\Http\Request;

class QuestionnaireController extends Controller
{
    /**
     * Display a listing of questionnaires
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin() || $user->isStaff()) {
            $questionnaires = Questionnaire::latest()->paginate(15);
        } else {
            $questionnaires = Questionnaire::active()->latest()->paginate(15);
        }

        return view('questionnaires.index', compact('questionnaires'));
    }

    /**
     * Show the form for creating a new questionnaire (Admin only)
     */
    public function create()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        return view('questionnaires.create');
    }

    /**
     * Store a newly created questionnaire
     */
    public function store(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'questions' => 'required|array',
            'questions.*.question' => 'required|string',
            'questions.*.type' => 'required|in:text,multiple_choice,rating',
            'questions.*.options' => 'nullable|array',
            'questions.*.correct_answer' => 'nullable',
            'questions.*.points' => 'nullable|integer',
        ]);

        $questionnaire = Questionnaire::create([
            'title' => $request->title,
            'description' => $request->description,
            'questions' => $request->questions,
            'is_active' => true,
        ]);

        return redirect()->route('questionnaires.index')
            ->with('success', 'Questionnaire created successfully.');
    }

    /**
     * Display the specified questionnaire
     */
    public function show(Questionnaire $questionnaire)
    {
        $user = auth()->user();

        // Check if user already submitted
        $existingAnswer = QuestionnaireAnswer::where('questionnaire_id', $questionnaire->id)
            ->where('user_id', $user->id)
            ->first();

        return view('questionnaires.show', compact('questionnaire', 'existingAnswer'));
    }

    /**
     * Submit questionnaire answers
     */
    public function submit(Request $request, Questionnaire $questionnaire)
    {
        $user = auth()->user();

        $request->validate([
            'answers' => 'required|array',
        ]);

        // Calculate score
        $score = $questionnaire->calculateScore($request->answers);

        // Store or update answer
        $answer = QuestionnaireAnswer::updateOrCreate(
            [
                'questionnaire_id' => $questionnaire->id,
                'user_id' => $user->id,
            ],
            [
                'answers' => $request->answers,
                'score' => $score,
            ]
        );

        return redirect()->route('questionnaires.result', $answer->id)
            ->with('success', 'Your answers have been submitted successfully.');
    }

    /**
     * Show questionnaire result
     */
    public function result(QuestionnaireAnswer $answer)
    {
        $user = auth()->user();

        // Authorization check
        if (!$user->isAdmin() && !$user->isStaff() && $answer->user_id !== $user->id) {
            abort(403);
        }

        $answer->load(['questionnaire', 'user']);

        return view('questionnaires.result', compact('answer'));
    }

    /**
     * View all results for a questionnaire (Admin/Staff only)
     */
    public function results(Questionnaire $questionnaire)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isStaff()) {
            abort(403);
        }

        $answers = $questionnaire->answers()
            ->with('user')
            ->latest()
            ->paginate(15);

        return view('questionnaires.results', compact('questionnaire', 'answers'));
    }

    /**
     * Toggle questionnaire active status
     */
    public function toggleActive(Questionnaire $questionnaire)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $questionnaire->update([
            'is_active' => !$questionnaire->is_active,
        ]);

        return back()->with('success', 'Questionnaire status updated successfully.');
    }

    /**
     * Delete questionnaire
     */
    public function destroy(Questionnaire $questionnaire)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $questionnaire->delete();

        return redirect()->route('questionnaires.index')
            ->with('success', 'Questionnaire deleted successfully.');
    }
}
