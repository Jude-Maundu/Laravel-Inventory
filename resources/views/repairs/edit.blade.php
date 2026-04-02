@extends('layouts.app')

@section('page-title', 'Edit Repair')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow border border-gray-200">
    <h3 class="text-lg font-semibold mb-4">Edit Repair</h3>
    <form action="{{ route('repairs.update', $repair) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Item</label>
            <select name="item_id" required class="mt-1 block w-full border border-gray-300 rounded px-3 py-2">
                <option value="">Select an item...</option>
                @foreach($items as $item)
                    <option value="{{ $item->id }}" {{ $repair->item_id == $item->id ? 'selected' : '' }}>{{ $item->name }} ({{ $item->status }})</option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Repair Type</label>
            <select name="repair_type" required class="mt-1 block w-full border border-gray-300 rounded px-3 py-2">
                <option value="Scheduled" {{ $repair->repair_type == 'Scheduled' ? 'selected' : '' }}>Scheduled</option>
                <option value="Emergency" {{ $repair->repair_type == 'Emergency' ? 'selected' : '' }}>Emergency</option>
            </select>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Status</label>
            <select name="status" required class="mt-1 block w-full border border-gray-300 rounded px-3 py-2">
                <option value="Pending" {{ $repair->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="In Progress" {{ $repair->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                <option value="Completed" {{ $repair->status == 'Completed' ? 'selected' : '' }}>Completed</option>
            </select>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Description</label>
            <textarea name="description" rows="3" required class="mt-1 block w-full border border-gray-300 rounded px-3 py-2">{{ $repair->description }}</textarea>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Estimated Cost</label>
            <input type="number" step="0.01" name="estimated_cost" value="{{ $repair->estimated_cost }}" class="mt-1 block w-full border border-gray-300 rounded px-3 py-2">
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Technician Name</label>
            <input type="text" name="technician_name" value="{{ $repair->technician_name }}" class="mt-1 block w-full border border-gray-300 rounded px-3 py-2">
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Notes</label>
            <textarea name="notes" rows="3" class="mt-1 block w-full border border-gray-300 rounded px-3 py-2">{{ $repair->notes }}</textarea>
        </div>
        <div class="flex justify-between">
            <a href="{{ route('repairs.show', $repair) }}" class="text-gray-600 hover:underline">Cancel</a>
            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Update Repair</button>
        </div>
    </form>
</div>
@endsection
