<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionnaireAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'questionnaire_id',
        'user_id',
        'answers',
        'score',
    ];

    protected $casts = [
        'answers' => 'array',
    ];

    /**
     * Get the questionnaire
     */
    public function questionnaire()
    {
        return $this->belongsTo(Questionnaire::class);
    }

    /**
     * Get the user who submitted the answers
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
