@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('categories.index') }}" class="text-blue-600 hover:text-blue-800 font-semibold mb-4 inline-block">← Back to Categories</a>
            <h1 class="text-3xl font-bold text-gray-900">Edit Category</h1>
            <p class="mt-2 text-gray-600">Update category details</p>
        </div>

        <!-- Form -->
        <div class="bg-white shadow-lg rounded-lg p-8">
            <form action="{{ route('categories.update', $category) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Name Field -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-900 mb-2">Category Name *</label>
                    <input 
                        type="text" 
                        name="name" 
                        id="name"
                        value="{{ old('name', $category->name) }}"
                        placeholder="Enter category name"
                        class="w-full px-4 py-2 border @error('name') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                    >
                    @error('name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Color Field -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="color" class="block text-sm font-semibold text-gray-900 mb-2">Color *</label>
                        <input 
                            type="color" 
                            name="color" 
                            id="color"
                            value="{{ old('color', $category->color) }}"
                            class="w-full h-12 border border-gray-300 rounded-lg cursor-pointer"
                            onchange="document.getElementById('colorHex').value = this.value"
                        >
                    </div>
                    <div>
                        <label for="colorHex" class="block text-sm font-semibold text-gray-900 mb-2">Hex Code</label>
                        <input 
                            type="text" 
                            name="colorHex" 
                            id="colorHex"
                            value="{{ old('color', $category->color) }}"
                            placeholder="#6B7280"
                            class="w-full px-4 py-2 border @error('color') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                            onchange="document.getElementById('color').value = this.value; document.getElementById('color').dispatchEvent(new Event('change'))"
                        >
                        @error('color')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Description Field -->
                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-900 mb-2">Description</label>
                    <textarea 
                        name="description" 
                        id="description"
                        rows="5"
                        placeholder="Enter category description (optional)"
                        class="w-full px-4 py-2 border @error('description') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition resize-none"
                    >{{ old('description', $category->description) }}</textarea>
                    @error('description')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="flex gap-4 pt-6">
                    <button 
                        type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition duration-300"
                    >
                        Update Category
                    </button>
                    <a 
                        href="{{ route('categories.index') }}"
                        class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-lg transition duration-300 text-center"
                    >
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('colorHex').addEventListener('input', function() {
        if (/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/.test(this.value)) {
            document.getElementById('color').value = this.value;
        }
    });
</script>
@endsection
