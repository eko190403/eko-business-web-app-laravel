@extends('layouts.app')

@section('title', 'Questionnaire Result')

@section('content')
<div class="max-w-3xl mx-auto">
    <a href="{{ route('questionnaires.index') }}" class="text-blue-500 hover:text-blue-700 mb-4 inline-block">← Back to Questionnaires</a>
    
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h1 class="text-3xl font-bold mb-2">{{ $answer->questionnaire->title }}</h1>
        <p class="text-gray-600 mb-4">{{ $answer->questionnaire->description }}</p>
        
        <div class="bg-blue-50 rounded-lg p-6 mb-6">
            <div class="text-center">
                <p class="text-gray-600 mb-2">Your Score</p>
                <p class="text-5xl font-bold text-blue-600">{{ $answer->score }}</p>
                <p class="text-gray-600 mt-2">Submitted {{ $answer->created_at->diffForHumans() }}</p>
            </div>
        </div>

        <div class="space-y-6">
            <h2 class="text-xl font-bold">Your Answers</h2>
            
            @foreach($answer->questionnaire->questions as $index => $question)
            <div class="border-l-4 border-blue-500 pl-4 py-2">
                <p class="font-medium mb-2">{{ $index + 1 }}. {{ $question['question'] }}</p>
                <p class="text-gray-700">
                    <strong>Your Answer:</strong> {{ $answer->answers[$question['id']] ?? 'No answer' }}
                </p>
                @if(isset($question['correct_answer']))
                <p class="text-gray-600 text-sm mt-1">
                    <strong>Correct Answer:</strong> {{ $question['correct_answer'] }}
                </p>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
