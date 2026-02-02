<x-app-layout>
    <x-slot name="header">Edit Category</x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block font-medium">Name</label>
                    <input type="text" name="name" class="w-full border px-3 py-2 rounded" value="{{ $category->name }}" required>
                    @error('name') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label>
                        <input type="checkbox" name="is_active" {{ $category->is_active ? 'checked' : '' }}> Active
                    </label>
                </div>

                <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded">Update</button>
            </form>
        </div>
    </div>
</x-app-layout>
