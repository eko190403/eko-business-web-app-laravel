@extends('layouts.app')

@section('title', 'Questionnaires')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold">Questionnaires</h1>
        @if(auth()->user()->isAdmin())
        <a href="{{ route('questionnaires.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">
            Create Questionnaire
        </a>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($questionnaires as $questionnaire)
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-start mb-3">
                <h3 class="font-bold text-lg">{{ $questionnaire->title }}</h3>
                @if(auth()->user()->isAdmin())
                <span class="px-2 py-1 text-xs rounded {{ $questionnaire->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                    {{ $questionnaire->is_active ? 'Active' : 'Inactive' }}
                </span>
                @endif
            </div>
            <p class="text-gray-600 text-sm mb-4">{{ Str::limit($questionnaire->description, 100) }}</p>
            <p class="text-xs text-gray-500 mb-4">{{ count($questionnaire->questions) }} questions</p>
            
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('questionnaires.show', $questionnaire) }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 text-sm">
                    View/Take
                </a>
                
                @if(auth()->user()->isAdmin() || auth()->user()->isStaff())
                <a href="{{ route('questionnaires.results', $questionnaire) }}" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 text-sm">
                    Results
                </a>
                @endif
                
                @if(auth()->user()->isAdmin())
                <form method="POST" action="{{ route('questionnaires.toggleActive', $questionnaire) }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 text-sm">
                        Toggle
                    </button>
                </form>
                
                <form method="POST" action="{{ route('questionnaires.destroy', $questionnaire) }}" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 text-sm"
                        onclick="return confirm('Are you sure?')">
                        Delete
                    </button>
                </form>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    @if($questionnaires->count() === 0)
    <div class="bg-white rounded-lg shadow p-6 text-center text-gray-500">
        No questionnaires available yet.
    </div>
    @endif

    <div>
        {{ $questionnaires->links() }}
    </div>
</div>
@endsection
