<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Questionnaire extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'questions',
        'is_active',
    ];

    protected $casts = [
        'questions' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Get the answers for this questionnaire
     */
    public function answers()
    {
        return $this->hasMany(QuestionnaireAnswer::class);
    }

    /**
     * Scope to get active questionnaires
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Calculate score based on answers
     * This is a simple scoring logic - can be customized
     */
    public function calculateScore(array $answers)
    {
        $score = 0;
        $questions = $this->questions;

        foreach ($answers as $questionId => $answer) {
            $question = collect($questions)->firstWhere('id', $questionId);
            
            if ($question && isset($question['correct_answer'])) {
                if ($answer == $question['correct_answer']) {
                    $score += $question['points'] ?? 1;
                }
            }
        }

        return $score;
    }
}
