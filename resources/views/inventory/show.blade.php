@extends('layouts.app')

@section('page-title', 'Item Details')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow border border-gray-200 p-6 mb-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
            <div>
                <h3 class="text-2xl font-bold text-gray-900">{{ $item->name }}</h3>
                <p class="text-gray-500">#{{ $item->id }} • {{ $item->category }}</p>
            </div>
            <div class="mt-4 md:mt-0">
                <span class="status-badge status-{{ strtolower(str_replace(' ', '', $item->status)) }} text-lg px-4 py-2">
                    {{ $item->status }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <h4 class="text-sm font-medium text-gray-500">Location</h4>
                <p class="text-gray-900">{{ $item->location }}</p>
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-500">Assigned To</h4>
                <p class="text-gray-900">{{ $item->assigned_to ?? 'Not assigned' }}</p>
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-500">Last Updated By</h4>
                <p class="text-gray-900">{{ $item->last_updated_by }}</p>
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-500">Last Updated At</h4>
                <p class="text-gray-900">{{ $item->last_updated_at ? $item->last_updated_at->format('Y-m-d H:i') : 'N/A' }}</p>
            </div>
        </div>

        @if($item->notes)
        <div class="mb-6">
            <h4 class="text-sm font-medium text-gray-500">Notes</h4>
            <p class="text-gray-900 whitespace-pre-wrap">{{ $item->notes }}</p>
        </div>
        @endif

        <div class="flex flex-wrap gap-3 mt-6">
            <a href="{{ route('inventory.edit', $item) }}" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Edit Item</a>

            <form action="{{ route('inventory.changeStatus', $item) }}" method="POST" class="inline">
                @csrf
                @method('POST')
                <select name="status" required class="border border-gray-300 rounded px-3 py-2" onchange="this.form.submit()">
                    <option value="">Change Status</option>
                    @foreach(['Available','Assigned','In Use','Under Inspection','Cleaning','Cleaned','Under Repair','Repaired','Damaged','Irreparable'] as $status)
                        @if($status != $item->status)
                            <option value="{{ $status }}">{{ $status }}</option>
                        @endif
                    @endforeach
                </select>
            </form>

            @if($item->assigned_to)
            <form action="{{ route('inventory.return', $item) }}" method="POST" class="inline" onsubmit="return confirm('Return this item to available?')">
                @csrf
                @method('POST')
                <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Return Item</button>
            </form>
            @else
            <form action="{{ route('inventory.assign', $item) }}" method="POST" class="inline" id="assign-form-{{ $item->id }}">
                @csrf
                @method('POST')
                <input type="text" name="assigned_to" placeholder="Assign to..." required class="border border-gray-300 rounded px-3 py-2">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Assign</button>
            </form>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
        <h3 class="text-lg font-semibold mb-4">Activity Log</h3>
        @if($activityLogs->isEmpty())
            <p class="text-gray-500">No activity recorded yet.</p>
        @else
            <ul class="divide-y divide-gray-200">
                @foreach($activityLogs as $log)
                <li class="py-3">
                    <div class="flex justify-between">
                        <span class="font-medium text-gray-900">{{ $log->action }}</span>
                        <span class="text-gray-500 text-sm">
                            {{ $log->created_at->format('Y-m-d H:i') }} by {{ $log->user_id }}
                        </span>
                    </div>
                    @if($log->description)
                        <p class="text-gray-600 text-sm mt-1">{{ $log->description }}</p>
                    @endif
                </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
@endsection