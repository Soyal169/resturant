<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ isset($item) ? 'Edit Menu Item' : 'Create Menu Item' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ isset($item) ? route('admin.items.update', $item) : route('admin.items.store') }}" method="POST">
                    @csrf
                    @if(isset($item)) @method('PUT') @endif

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Category</label>
                        <select name="menu_category_id" class="w-full border-gray-300 rounded-md shadow-sm" required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ (old('menu_category_id', $item->menu_category_id ?? '') == $category->id) ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Item Name</label>
                        <input type="text" name="name" value="{{ old('name', $item->name ?? '') }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                        <textarea name="description" class="w-full border-gray-300 rounded-md shadow-sm border p-2" rows="3">{{ old('description', $item->description ?? '') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Price ($)</label>
                        <input type="number" step="0.01" name="price" value="{{ old('price', $item->price ?? '') }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div class="flex gap-4 mb-4">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_recommended" value="1" {{ old('is_recommended', $item->is_recommended ?? 0) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 shadow-sm">
                            <span class="ml-2 text-sm text-gray-600">Recommended</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $item->is_active ?? 1) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 shadow-sm">
                            <span class="ml-2 text-sm text-gray-600">Active</span>
                        </label>
                    </div>

                    <div class="flex justify-end gap-2 text-sm">
                        <a href="{{ route('admin.items.index') }}" class="px-4 py-2 text-gray-600">Cancel</a>
                        <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-md hover:bg-blue-600 font-bold">Save Item</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
