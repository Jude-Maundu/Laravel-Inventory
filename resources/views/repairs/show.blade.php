@extends('layouts.app')

@section('page-title', 'Repair Details')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
            <div>
                <h3 class="text-2xl font-bold text-gray-900">Repair #{{ $repair->id }}</h3>
                <p class="text-gray-500">Item: {{ $repair->item ? $repair->item->name : 'N/A' }}</p>
            </div>
            <div class="mt-4 md:mt-0 flex items-center gap-2">
                <span class="status-badge status-{{ strtolower(str_replace(' ', '', $repair->repair_type)) }} text-lg px-4 py-2">
                    {{ $repair->repair_type }}
                </span>
                <span class="status-badge status-{{ strtolower(str_replace(' ', '', $repair->status)) }} text-lg px-4 py-2">
                    {{ $repair->status }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <h4 class="text-sm font-medium text-gray-500">Technician Name</h4>
                <p class="text-gray-900">{{ $repair->technician_name ?? 'N/A' }}</p>
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-500">Estimated Cost</h4>
                <p class="text-gray-900">{{ $repair->estimated_cost ? '$' . number_format($repair->estimated_cost, 2) : 'N/A' }}</p>
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-500">Created At</h4>
                <p class="text-gray-900">{{ $repair->created_at ? $repair->created_at->format('Y-m-d H:i') : 'N/A' }}</p>
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-500">Updated At</h4>
                <p class="text-gray-900">{{ $repair->updated_at ? $repair->updated_at->format('Y-m-d H:i') : 'N/A' }}</p>
            </div>
        </div>

        <div class="mb-6">
            <h4 class="text-sm font-medium text-gray-500">Description</h4>
            <p class="text-gray-900 whitespace-pre-wrap">{{ $repair->description }}</p>
        </div>

        @if($repair->notes)
        <div class="mb-6">
            <h4 class="text-sm font-medium text-gray-500">Notes</h4>
            <p class="text-gray-900 whitespace-pre-wrap">{{ $repair->notes }}</p>
        </div>
        @endif

        <div class="flex flex-wrap gap-3 mt-6">
            <a href="{{ route('repairs.edit', $repair) }}" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Edit</a>
            <a href="{{ route('repairs.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Back to List</a>
        </div>
    </div>
</div>
@endsection
