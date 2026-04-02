<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Assignments Report</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        h1 { text-align: center; }
    </style>
</head>
<body>
    <h1>Assignments Report</h1>
    <p>Generated on {{ now()->format('Y-m-d H:i:s') }}</p>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Item</th>
                <th>Assigned To</th>
                <th>Assigned By</th>
                <th>Due Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($assignments as $assignment)
            <tr>
                <td>#{{ $assignment->id }}</td>
                <td>{{ $assignment->item->name ?? 'N/A' }}</td>
                <td>{{ $assignment->assigned_to }}</td>
                <td>{{ $assignment->assigned_by }}</td>
                <td>{{ $assignment->due_date ? $assignment->due_date->format('Y-m-d') : '-' }}</td>
                <td>{{ $assignment->status }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6">No assignments found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>