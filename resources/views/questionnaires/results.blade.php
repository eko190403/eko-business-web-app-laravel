@extends('layouts.app')

@section('title', 'Questionnaire Results')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <a href="{{ route('questionnaires.index') }}" class="text-blue-500 hover:text-blue-700">← Back to Questionnaires</a>
            <h1 class="text-3xl font-bold mt-2">Results: {{ $questionnaire->title }}</h1>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('exports.questionnaire.pdf', $questionnaire) }}" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">
                Export PDF
            </a>
            <a href="{{ route('exports.questionnaire.excel', $questionnaire) }}" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">
                Export Excel
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        @if($answers->count() > 0)
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Score</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Submitted</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($answers as $answer)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div>
                            <p class="font-medium">{{ $answer->user->name }}</p>
                            <p class="text-sm text-gray-500">{{ $answer->user->email }}</p>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-2xl font-bold text-blue-600">{{ $answer->score }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                        {{ $answer->created_at->format('M d, Y H:i') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ route('questionnaires.result', $answer) }}" class="text-blue-500 hover:text-blue-700">View Details</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="px-6 py-4">
            {{ $answers->links() }}
        </div>
        @else
        <div class="p-6 text-center text-gray-500">
            No responses yet.
        </div>
        @endif
    </div>
</div>
@endsection
