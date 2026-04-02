@extends('layouts.app')

@section('page-title', 'Reports')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h1 class="text-2xl font-bold text-gray-800">Reports Dashboard</h1>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    @foreach($itemsByStatus as $status => $count)
    <div class="bg-white p-6 rounded-lg shadow border border-gray-200">
        <div class="text-sm text-gray-500">{{ $status }}</div>
        <div class="text-3xl font-bold text-gray-900">{{ $count }}</div>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <a href="{{ route('reports.inventory') }}" class="bg-white p-6 rounded-lg shadow border border-gray-200 hover:border-red-500 transition-colors">
        <div class="flex items-center">
            <div class="bg-blue-100 p-3 rounded-lg mr-4">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
            </div>
            <div>
                <h3 class="font-semibold text-lg">Inventory Report</h3>
                <p class="text-gray-500 text-sm">View all items and their status</p>
            </div>
        </div>
    </a>

    <a href="{{ route('reports.assignments') }}" class="bg-white p-6 rounded-lg shadow border border-gray-200 hover:border-red-500 transition-colors">
        <div class="flex items-center">
            <div class="bg-green-100 p-3 rounded-lg mr-4">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
            </div>
            <div>
                <h3 class="font-semibold text-lg">Assignments Report</h3>
                <p class="text-gray-500 text-sm">Track all assignments and returns</p>
            </div>
        </div>
    </a>

    <a href="{{ route('reports.repairs') }}" class="bg-white p-6 rounded-lg shadow border border-gray-200 hover:border-red-500 transition-colors">
        <div class="flex items-center">
            <div class="bg-yellow-100 p-3 rounded-lg mr-4">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
            </div>
            <div>
                <h3 class="font-semibold text-lg">Repairs Report</h3>
                <p class="text-gray-500 text-sm">View repair history and costs</p>
            </div>
        </div>
    </a>

    <a href="{{ route('reports.activity') }}" class="bg-white p-6 rounded-lg shadow border border-gray-200 hover:border-red-500 transition-colors">
        <div class="flex items-center">
            <div class="bg-purple-100 p-3 rounded-lg mr-4">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <h3 class="font-semibold text-lg">Activity Log</h3>
                <p class="text-gray-500 text-sm">Recent system activities</p>
            </div>
        </div>
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
        <h3 class="text-lg font-semibold mb-4 text-red-600">Damaged Items</h3>
        @if($damagedItems->isEmpty())
            <p class="text-gray-500">None</p>
        @else
            <ul class="space-y-2">
                @foreach($damagedItems as $item)
                <li class="flex justify-between items-center">
                    <span>{{ $item->name }}</span>
                    <span class="status-badge status-damaged">Damaged</span>
                </li>
                @endforeach
            </ul>
        @endif
    </div>

    <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
        <h3 class="text-lg font-semibold mb-4 text-yellow-600">Under Repair</h3>
        @if($underRepairItems->isEmpty())
            <p class="text-gray-500">None</p>
        @else
            <ul class="space-y-2">
                @foreach($underRepairItems as $item)
                <li class="flex justify-between items-center">
                    <span>{{ $item->name }}</span>
                    <span class="status-badge status-underrepair">Under Repair</span>
                </li>
                @endforeach
            </ul>
        @endif
    </div>

    <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
        <h3 class="text-lg font-semibold mb-4 text-blue-600">Assigned Items</h3>
        @if($assignedItems->isEmpty())
            <p class="text-gray-500">None</p>
        @else
            <ul class="space-y-2">
                @foreach($assignedItems as $item)
                <li class="flex justify-between items-center">
                    <span>{{ $item->name }}</span>
                    <span class="text-sm text-gray-600">{{ $item->assigned_to }}</span>
                </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
@endsection
