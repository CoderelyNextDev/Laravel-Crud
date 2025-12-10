@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('categories.index') }}" class="text-blue-600 hover:text-blue-800 font-semibold mb-4 inline-block">← Back to Categories</a>
            <h1 class="text-3xl font-bold text-gray-900">{{ $category->name }}</h1>
            <p class="mt-2 text-gray-600">Category Details</p>
        </div>

        <!-- Category Card -->
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            <!-- Color Header -->
            <div class="h-32" style="background: linear-gradient(135deg, {{ $category->color }}, {{ $category->color }}80);"></div>

            <!-- Content -->
            <div class="px-8 py-6">
                <!-- Color Display -->
                <div class="flex items-center gap-4 mb-6 -mt-20 relative">
                    <div class="w-24 h-24 rounded-lg border-4 border-white shadow-lg" style="background-color: {{ $category->color }};"></div>
                    <div>
                        <p class="text-gray-600 text-sm">Color Code</p>
                        <p class="text-xl font-semibold text-gray-900">{{ $category->color }}</p>
                    </div>
                </div>

                <!-- Details -->
                <div class="space-y-4 mb-8">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold mb-1">Name</p>
                        <p class="text-lg text-gray-900">{{ $category->name }}</p>
                    </div>

                    <div>
                        <p class="text-gray-600 text-sm font-semibold mb-1">Slug</p>
                        <p class="text-lg text-gray-900 font-mono">{{ $category->slug }}</p>
                    </div>

                    @if($category->description)
                        <div>
                            <p class="text-gray-600 text-sm font-semibold mb-1">Description</p>
                            <p class="text-gray-900">{{ $category->description }}</p>
                        </div>
                    @endif

                    <div class="grid grid-cols-2 gap-4 pt-4 border-t border-gray-200">
                        <div>
                            <p class="text-gray-600 text-sm font-semibold mb-1">Created</p>
                            <p class="text-gray-900">{{ $category->created_at->format('M d, Y H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm font-semibold mb-1">Last Updated</p>
                            <p class="text-gray-900">{{ $category->updated_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex gap-4">
                    <a 
                        href="{{ route('categories.edit', $category) }}"
                        class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded-lg transition duration-300 text-center"
                    >
                        Edit Category
                    </a>
                    <form action="{{ route('categories.destroy', $category) }}" method="POST" class="flex-1" onsubmit="return confirm('Are you sure you want to delete this category?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-lg transition duration-300">
                            Delete Category
                        </button>
                    </form>
                    <a 
                        href="{{ route('categories.index') }}"
                        class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-lg transition duration-300 text-center"
                    >
                        Back
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
