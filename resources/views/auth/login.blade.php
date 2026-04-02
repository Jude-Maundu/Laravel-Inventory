@extends("layouts.auth")

@section("title", "Login")

@section("content")
<div class="w-full max-w-md">
    <div class="bg-white rounded-lg shadow-2xl border border-red-100 p-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-red-600">Inventory System</h1>
            <p class="text-gray-600 mt-2 text-sm">Inventory Management System</p>
        </div>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route("login") }}">
            @csrf
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                <input type="email" name="email" value="{{ old("email") }}" required autofocus
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition">
            </div>
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                <input type="password" name="password" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition">
            </div>
            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="remember" class="rounded border-gray-300">
                    <span class="ml-2 text-sm text-gray-600">Remember me</span>
                </label>
            </div>
            <button type="submit" class="w-full bg-red-600 text-white py-2 rounded-lg hover:bg-red-700 font-medium transition">
                Sign In
            </button>
        </form>

        <div class="mt-8 pt-8 border-t border-gray-200 text-center text-xs text-gray-600">
            <p class="font-semibold text-gray-700 mb-3">Demo Credentials:</p>
            <div class="bg-gray-50 rounded p-3 space-y-2 text-left">
                <p><strong>Admin:</strong> admin@example.com / password</p>
                <p><strong>Manager:</strong> manager@example.com / password</p>
            </div>
        </div>
    </div>
</div>
@endsection
