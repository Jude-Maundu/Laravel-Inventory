@extends('layouts.app')

@section('page-title', 'Repairs')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h1 class="text-2xl font-bold text-gray-800">Repairs Management</h1>
    <a href="{{ route('repairs.create') }}" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
        New Repair
    </a>
</div>

<div class="bg-white rounded-lg shadow border border-gray-200 overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Item</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Repair Type</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estimated Cost</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Technician</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($repairs as $repair)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="font-medium text-gray-900">{{ $repair->item->name }}</div>
                    <div class="text-xs text-gray-500">#{{ $repair->item->id }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                    <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded">{{ $repair->repair_type }}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-3 py-1 rounded-full text-sm font-medium
                        @if($repair->status == 'Completed') bg-green-100 text-green-800
                        @elseif($repair->status == 'In Progress') bg-yellow-100 text-yellow-800
                        @elseif($repair->status == 'Cancelled') bg-red-100 text-red-800
                        @else bg-gray-100 text-gray-800
                        @endif
                    ">
                        {{ $repair->status }}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                    @if($repair->estimated_cost)
                        ${{ number_format($repair->estimated_cost, 2) }}
                    @else
                        <span class="text-gray-400">-</span>
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                    {{ $repair->technician_name ?? '-' }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                    <a href="{{ route('repairs.edit', $repair) }}" class="text-blue-600 hover:text-blue-900 font-medium">
                        Edit
                    </a>
                    <form action="{{ route('repairs.destroy', $repair) }}" method="POST" class="inline" onsubmit="return confirm('Delete this repair record?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900 font-medium">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                    <div class="text-gray-400 mb-2">
                        <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <p>No repairs found.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($repairs->hasPages())
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $repairs->links() }}
    </div>
    @endif
</div>
@endsection