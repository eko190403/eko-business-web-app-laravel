<?php

namespace Database\Seeders;

use App\Models\Questionnaire;
use Illuminate\Database\Seeder;

class QuestionnaireSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Health Assessment Questionnaire
        Questionnaire::create([
            'title' => 'General Health Assessment',
            'description' => 'A brief questionnaire to assess your general health status',
            'is_active' => true,
            'questions' => [
                [
                    'id' => 1,
                    'question' => 'How would you rate your overall health?',
                    'type' => 'rating',
                    'points' => 5,
                ],
                [
                    'id' => 2,
                    'question' => 'Do you exercise regularly?',
                    'type' => 'multiple_choice',
                    'options' => ['Yes, daily', 'Yes, weekly', 'Occasionally', 'Rarely', 'Never'],
                    'correct_answer' => 'Yes, daily',
                    'points' => 10,
                ],
                [
                    'id' => 3,
                    'question' => 'How many hours of sleep do you get per night?',
                    'type' => 'multiple_choice',
                    'options' => ['Less than 5', '5-6 hours', '7-8 hours', 'More than 8'],
                    'correct_answer' => '7-8 hours',
                    'points' => 10,
                ],
                [
                    'id' => 4,
                    'question' => 'Describe your diet',
                    'type' => 'text',
                    'points' => 5,
                ],
                [
                    'id' => 5,
                    'question' => 'Rate your stress level',
                    'type' => 'rating',
                    'points' => 5,
                ],
            ],
        ]);

        // Customer Satisfaction Survey
        Questionnaire::create([
            'title' => 'Service Satisfaction Survey',
            'description' => 'Help us improve our services by completing this short survey',
            'is_active' => true,
            'questions' => [
                [
                    'id' => 1,
                    'question' => 'How satisfied are you with our service?',
                    'type' => 'rating',
                    'points' => 5,
                ],
                [
                    'id' => 2,
                    'question' => 'Would you recommend us to others?',
                    'type' => 'multiple_choice',
                    'options' => ['Definitely', 'Probably', 'Not sure', 'Probably not', 'Definitely not'],
                    'correct_answer' => 'Definitely',
                    'points' => 10,
                ],
                [
                    'id' => 3,
                    'question' => 'What can we improve?',
                    'type' => 'text',
                    'points' => 5,
                ],
                [
                    'id' => 4,
                    'question' => 'How easy was it to book an appointment?',
                    'type' => 'rating',
                    'points' => 5,
                ],
                [
                    'id' => 5,
                    'question' => 'How professional was our staff?',
                    'type' => 'rating',
                    'points' => 5,
                ],
            ],
        ]);

        // Skills Assessment
        Questionnaire::create([
            'title' => 'Technical Skills Assessment',
            'description' => 'Evaluate your technical knowledge and skills',
            'is_active' => true,
            'questions' => [
                [
                    'id' => 1,
                    'question' => 'What is Laravel?',
                    'type' => 'multiple_choice',
                    'options' => ['A PHP Framework', 'A JavaScript Library', 'A Database', 'An Operating System'],
                    'correct_answer' => 'A PHP Framework',
                    'points' => 10,
                ],
                [
                    'id' => 2,
                    'question' => 'Rate your PHP knowledge',
                    'type' => 'rating',
                    'points' => 5,
                ],
                [
                    'id' => 3,
                    'question' => 'Which design pattern does Laravel use?',
                    'type' => 'multiple_choice',
                    'options' => ['MVC', 'MVP', 'MVVM', 'Singleton'],
                    'correct_answer' => 'MVC',
                    'points' => 10,
                ],
                [
                    'id' => 4,
                    'question' => 'Describe your experience with databases',
                    'type' => 'text',
                    'points' => 5,
                ],
                [
                    'id' => 5,
                    'question' => 'Rate your JavaScript skills',
                    'type' => 'rating',
                    'points' => 5,
                ],
            ],
        ]);
    }
}
