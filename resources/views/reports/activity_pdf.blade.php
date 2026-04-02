<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Activity Log Report</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        h1 { text-align: center; }
    </style>
</head>
<body>
    <h1>Activity Log Report</h1>
    <p>Generated on {{ now()->format('Y-m-d H:i:s') }}</p>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Item</th>
                <th>Action</th>
                <th>Description</th>
                <th>User</th>
            </tr>
        </thead>
        <tbody>
            @forelse($activities as $activity)
            <tr>
                <td>{{ $activity->created_at->format('Y-m-d H:i') }}</td>
                <td>{{ $activity->item->name ?? 'N/A' }}</td>
                <td>{{ $activity->action }}</td>
                <td>{{ $activity->description ?? '-' }}</td>
                <td>{{ $activity->user_id }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5">No activities found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>