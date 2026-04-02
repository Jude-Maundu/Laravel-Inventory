<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
            text-align: center;
        }
        .status-available { background-color: #7f8c8d; color: white; }
        .status-assigned { background-color: #3b82f6; color: white; }
        .status-inuse { background-color: #1d4ed8; color: white; }
        .status-inspection { background-color: #f59e0b; color: white; }
        .status-underinspection { background-color: #f59e0b; color: white; }
        .status-cleaning { background-color: #60a5fa; color: black; }
        .status-cleaned { background-color: #3b82f6; color: white; }
        .status-underrepair { background-color: #fbbf24; color: black; }
        .status-repaired { background-color: #10b981; color: white; }
        .status-damaged { background-color: #ef4444; color: white; }
        .status-irreparable { background-color: #991b1b; color: white; }
    </style>
</head>
<body class="bg-white text-gray-900">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="fixed inset-y-0 left-0 w-64 bg-gray-100 border-r border-gray-200 z-30">
            <div class="p-6">
                <h1 class="text-xl font-bold text-red-600">Inventory System</h1>
            </div>
            <nav class="mt-6">
                <a href="{{ route('dashboard.index') }}"
                   class="block px-6 py-3 {{ request()->routeIs('dashboard.*') ? 'bg-red-500 text-white' : 'text-gray-700 hover:bg-gray-200' }}">
                    Dashboard
                </a>
                <a href="{{ route('inventory.index') }}"
                   class="block px-6 py-3 {{ request()->routeIs('inventory.*') ? 'bg-red-500 text-white' : 'text-gray-700 hover:bg-gray-200' }}">
                    Inventory
                </a>
                <a href="{{ route('assignments.index') }}"
                   class="block px-6 py-3 {{ request()->routeIs('assignments.*') ? 'bg-red-500 text-white' : 'text-gray-700 hover:bg-gray-200' }}">
                    Assignments
                </a>
                <a href="{{ route('repairs.index') }}"
                   class="block px-6 py-3 {{ request()->routeIs('repairs.*') ? 'bg-red-500 text-white' : 'text-gray-700 hover:bg-gray-200' }}">
                    Repairs
                </a>
                <a href="{{ route('checklist.index') }}"
                   class="block px-6 py-3 {{ request()->routeIs('checklist.*') ? 'bg-red-500 text-white' : 'text-gray-700 hover:bg-gray-200' }}">
                    Checklist
                </a>
                <a href="{{ route('reports.index') }}"
                   class="block px-6 py-3 {{ request()->routeIs('reports.*') ? 'bg-red-500 text-white' : 'text-gray-700 hover:bg-gray-200' }}">
                    Reports
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col md:ml-64">
            <!-- Top Bar -->
            <header class="bg-white border-b border-gray-200 px-6 py-4 flex justify-between items-center">
                <h2 class="text-lg font-semibold">@yield('page-title', 'Dashboard')</h2>
                <div class="flex items-center space-x-6">
                    <div class="relative">
                        <label class="text-sm font-medium text-gray-700">Role:</label>
                        <select onchange="switchRole(this.value)" class="ml-2 border border-gray-300 rounded px-2 py-1 text-sm">
                            <option value="Admin" {{ session('current_user_role') == 'Admin' ? 'selected' : '' }}>Admin</option>
                            <option value="Manager" {{ session('current_user_role') == 'Manager' ? 'selected' : '' }}>Manager</option>
                            <option value="Staff" {{ session('current_user_role') == 'Staff' ? 'selected' : '' }}>Staff</option>
                            <option value="Offloader" {{ session('current_user_role') == 'Offloader' ? 'selected' : '' }}>Offloader</option>
                        </select>
                    </div>
                    <div class="border-l border-gray-200 pl-6 flex items-center space-x-4">
                        <div class="text-sm text-gray-600">
                            <p class="font-medium text-gray-900">{{ auth()->user()->name ?? 'User' }}</p>
                            <p class="text-xs text-gray-500">{{ auth()->user()->email ?? '-' }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-700 transition">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-6">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function switchRole(role) {
            window.location.href = "{{ url('/switch-role') }}/" + role;
        }
    </script>
</body>
</html>