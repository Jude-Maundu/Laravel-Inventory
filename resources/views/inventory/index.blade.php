@extends('layouts.app')

@section('page-title', 'Inventory')

@section('content')
<div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between">
    <div class="flex-1">
        <form action="{{ route('inventory.index') }}" method="GET" class="flex flex-wrap gap-2 items-center">
            <input type="text" name="search" placeholder="Search items..." value="{{ request('search') }}"
                   class="border border-gray-300 rounded px-3 py-2 w-full md:w-auto">
            <select name="status" class="border border-gray-300 rounded px-3 py-2">
                <option value="">All Statuses</option>
                @foreach($statuses as $status)
                    <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>{{ $status }}</option>
                @endforeach
            </select>
            <select name="location" class="border border-gray-300 rounded px-3 py-2">
                <option value="">All Locations</option>
                @foreach($locations as $loc)
                    <option value="{{ $loc }}" {{ request('location') == $loc ? 'selected' : '' }}>{{ $loc }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Filter</button>
        </form>
    </div>
    <div class="mt-4 md:mt-0">
        <a href="{{ route('inventory.create') }}" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Add Item</a>
    </div>
</div>

<div class="bg-white rounded-lg shadow border border-gray-200 overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Location</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Assigned To</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($items as $item)
            <tr class="hover:bg-gray-50 cursor-pointer" onclick="window.location='{{ route('inventory.show', $item) }}'">
                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ $item->name }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-500 text-sm">#{{ $item->id }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="status-badge status-{{ strtolower(str_replace(' ', '', $item->status)) }}">
                        {{ $item->status }}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-700">{{ $item->location }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                    {{ $item->assigned_to ?? '-' }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    <a href="{{ route('inventory.edit', $item) }}" class="text-red-500 hover:underline mr-3">Edit</a>
                    <form action="{{ route('inventory.destroy', $item) }}" method="POST" class="inline" onclick="event.stopPropagation(); return confirm('Delete this item?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:underline">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-4 text-center text-gray-500">No items found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $items->appends(request()->query())->links() }}
</div>
@endsection