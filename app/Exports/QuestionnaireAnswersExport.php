<?php

namespace App\Exports;

use App\Models\QuestionnaireAnswer;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class QuestionnaireAnswersExport implements FromCollection, WithHeadings, WithMapping
{
    protected $questionnaireId;

    public function __construct($questionnaireId)
    {
        $this->questionnaireId = $questionnaireId;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return QuestionnaireAnswer::with(['questionnaire', 'user'])
            ->where('questionnaire_id', $this->questionnaireId)
            ->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID',
            'Questionnaire',
            'User Name',
            'User Email',
            'Score',
            'Submitted At',
        ];
    }

    /**
     * @param QuestionnaireAnswer $answer
     * @return array
     */
    public function map($answer): array
    {
        return [
            $answer->id,
            $answer->questionnaire->title,
            $answer->user->name,
            $answer->user->email,
            $answer->score,
            $answer->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
