<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My App</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <!-- Navigation Bar -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-900">
                <a href="{{ route('welcome') }}">My App</a>
            </h1>
            <div class="space-x-6">
                <a href="{{ route('welcome') }}" class="text-gray-600 hover:text-gray-900 font-medium transition">Home</a>
                <a href="{{ route('posts.index') }}" class="text-gray-600 hover:text-gray-900 font-medium transition">Posts</a>
                <a href="{{ route('categories.index') }}" class="text-gray-600 hover:text-gray-900 font-medium transition">Categories</a>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <div class="max-w-7xl mx-auto px-6 mt-6">
        @if (session('success'))
            <div class="mb-4 bg-green-50 border-l-4 border-green-500 p-4 rounded">
                <p class="text-green-700">{{ session('success') }}</p>
            </div>
        @endif

        @if (session('danger'))
            <div class="mb-4 bg-red-50 border-l-4 border-red-500 p-4 rounded">
                <p class="text-red-700">{{ session('danger') }}</p>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 py-8 px-6 mt-12">
        <div class="max-w-6xl mx-auto text-center">
            <p>&copy; 2025 My App. All rights reserved. Built with Laravel and Tailwind CSS.</p>
        </div>
    </footer>
</body>
</html>
