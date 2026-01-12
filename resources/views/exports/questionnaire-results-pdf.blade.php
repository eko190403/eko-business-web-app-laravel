<!DOCTYPE html>
<html>
<head>
    <title>Questionnaire Results Report</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h1 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .score { font-weight: bold; color: #0066cc; }
    </style>
</head>
<body>
    <h1>Questionnaire Results</h1>
    @if($answers->count() > 0)
    <h2>{{ $answers->first()->questionnaire->title }}</h2>
    <p>Generated on {{ date('F d, Y') }}</p>
    
    <table>
        <thead>
            <tr>
                <th>User</th>
                <th>Email</th>
                <th>Score</th>
                <th>Submitted</th>
            </tr>
        </thead>
        <tbody>
            @foreach($answers as $answer)
            <tr>
                <td>{{ $answer->user->name }}</td>
                <td>{{ $answer->user->email }}</td>
                <td class="score">{{ $answer->score }}</td>
                <td>{{ $answer->created_at->format('M d, Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</body>
</html>
