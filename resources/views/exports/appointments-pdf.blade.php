<!DOCTYPE html>
<html>
<head>
    <title>Appointments Report</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h1 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .status-approved { color: green; }
        .status-pending { color: orange; }
        .status-canceled { color: red; }
    </style>
</head>
<body>
    <h1>Appointments Report</h1>
    <p>Generated on {{ date('F d, Y') }}</p>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Staff</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($appointments as $appointment)
            <tr>
                <td>{{ $appointment->id }}</td>
                <td>{{ $appointment->user->name }}</td>
                <td>{{ $appointment->staff->name ?? 'N/A' }}</td>
                <td>{{ $appointment->date->format('M d, Y') }}</td>
                <td>{{ $appointment->time }}</td>
                <td class="status-{{ $appointment->status }}">{{ ucfirst($appointment->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
