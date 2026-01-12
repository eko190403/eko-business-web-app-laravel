@extends('layouts.app')

@section('title', $questionnaire->title)

@section('content')
<div class="max-w-3xl mx-auto">
    <h1 class="text-3xl font-bold mb-2">{{ $questionnaire->title }}</h1>
    <p class="text-gray-600 mb-6">{{ $questionnaire->description }}</p>

    @if($existingAnswer)
    <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-6">
        You have already submitted this questionnaire. 
        <a href="{{ route('questionnaires.result', $existingAnswer) }}" class="underline">View your result</a>
    </div>
    @endif
    
    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('questionnaires.submit', $questionnaire) }}">
            @csrf
            
            <div class="space-y-6">
                @foreach($questionnaire->questions as $index => $question)
                <div class="border-b pb-6">
                    <label class="block text-gray-800 font-medium mb-3">
                        {{ $index + 1 }}. {{ $question['question'] }}
                    </label>
                    
                    @if($question['type'] === 'text')
                    <textarea name="answers[{{ $question['id'] }}]" rows="3" required
                        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        {{ $existingAnswer ? 'disabled' : '' }}>{{ $existingAnswer ? ($existingAnswer->answers[$question['id']] ?? '') : '' }}</textarea>
                    
                    @elseif($question['type'] === 'multiple_choice')
                    <div class="space-y-2">
                        @foreach($question['options'] ?? [] as $option)
                        <label class="flex items-center">
                            <input type="radio" name="answers[{{ $question['id'] }}]" value="{{ $option }}" required
                                {{ $existingAnswer ? 'disabled' : '' }}
                                {{ $existingAnswer && isset($existingAnswer->answers[$question['id']]) && $existingAnswer->answers[$question['id']] === $option ? 'checked' : '' }}
                                class="mr-2">
                            <span>{{ $option }}</span>
                        </label>
                        @endforeach
                    </div>
                    
                    @elseif($question['type'] === 'rating')
                    <div class="flex gap-4">
                        @for($i = 1; $i <= 5; $i++)
                        <label class="flex items-center">
                            <input type="radio" name="answers[{{ $question['id'] }}]" value="{{ $i }}" required
                                {{ $existingAnswer ? 'disabled' : '' }}
                                {{ $existingAnswer && isset($existingAnswer->answers[$question['id']]) && $existingAnswer->answers[$question['id']] == $i ? 'checked' : '' }}
                                class="mr-1">
                            <span>{{ $i }}</span>
                        </label>
                        @endfor
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
            
            @if(!$existingAnswer)
            <div class="mt-6 flex gap-4">
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600">
                    Submit Answers
                </button>
                <a href="{{ route('questionnaires.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400">
                    Cancel
                </a>
            </div>
            @endif
        </form>
    </div>
</div>
@endsection
