<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Repairs Report</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        h1 { text-align: center; }
        .summary { margin-bottom: 20px; }
    </style>
</head>
<body>
    <h1>Repairs Report</h1>
    <p>Generated on {{ now()->format('Y-m-d H:i:s') }}</p>
    <div class="summary">
        <p>Total Repairs: {{ $repairs->count() }}</p>
        <p>Estimated Cost: ${{ number_format($totalEstimated, 2) }}</p>
        <p>Actual Cost: ${{ number_format($totalActual, 2) }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Item</th>
                <th>Type</th>
                <th>Status</th>
                <th>Est. Cost</th>
                <th>Actual Cost</th>
            </tr>
        </thead>
        <tbody>
            @forelse($repairs as $repair)
            <tr>
                <td>#{{ $repair->id }}</td>
                <td>{{ $repair->item->name ?? 'N/A' }}</td>
                <td>{{ $repair->repair_type ?? '-' }}</td>
                <td>{{ $repair->status }}</td>
                <td>${{ number_format($repair->estimated_cost ?? 0, 2) }}</td>
                <td>${{ number_format($repair->actual_cost ?? 0, 2) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6">No repairs found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>