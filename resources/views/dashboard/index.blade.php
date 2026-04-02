@extends('layouts.app')

@section('page-title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
    <div class="bg-white p-6 rounded-lg shadow border border-gray-200">
        <div class="text-sm text-gray-500">Total Items</div>
        <div class="text-3xl font-bold text-gray-900">{{ $totalItems }}</div>
    </div>
    <div class="bg-white p-6 rounded-lg shadow border border-gray-200">
        <div class="text-sm text-gray-500">Available</div>
        <div class="text-3xl font-bold text-gray-600">{{ $available }}</div>
    </div>
    <div class="bg-white p-6 rounded-lg shadow border border-gray-200">
        <div class="text-sm text-gray-500">Damaged</div>
        <div class="text-3xl font-bold text-red-600">{{ $damaged }}</div>
    </div>
    <div class="bg-white p-6 rounded-lg shadow border border-gray-200">
        <div class="text-sm text-gray-500">Under Repair</div>
        <div class="text-3xl font-bold text-yellow-600">{{ $underRepair }}</div>
    </div>
    <div class="bg-white p-6 rounded-lg shadow border border-gray-200">
        <div class="text-sm text-gray-500">Assigned</div>
        <div class="text-3xl font-bold text-blue-600">{{ $assigned }}</div>
    </div>
</div>

<div class="bg-white rounded-lg shadow border border-gray-200 p-6">
    <h3 class="text-lg font-semibold mb-4">Recently Updated Items</h3>
    @if($recentItems->isEmpty())
        <p class="text-gray-500">No items found.</p>
    @else
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Location</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Last Updated</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($recentItems as $item)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ route('inventory.show', $item) }}" class="text-blue-600 hover:underline">{{ $item->name }}</a>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="status-badge status-{{ strtolower(str_replace(' ', '', $item->status)) }}">
                            {{ $item->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-gray-700">{{ $item->location }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-gray-500 text-sm">
                        {{ $item->last_updated_at ? $item->last_updated_at->diffForHumans() : 'N/A' }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection