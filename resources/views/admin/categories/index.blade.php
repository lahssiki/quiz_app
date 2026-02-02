<x-app-layout>
    <div class="p-6">
    <div class="flex justify-between items-center mb-6">
            <h1 class="text-xl font-semibold text-gray-800">
                Categories
            </h1>
            <a href="{{ route('admin.categories.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700">
                + Nouvelle Catégorie
            </a>
    </div>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mt-4 p-2 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            <div class="bg-white rounded-lg shadow overflow-hidden mt-5">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr class="bg-gray-200">
                        <th class="px-4 py-3 text-center">ID</th>
                        <th class="px-4 py-3 text-center">Name</th>
                        <th class="px-4 py-3 text-center">Active</th>
                        <th class="px-4 py-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                        <tr>
                            <td class="border px-4 py-2 text-center">{{ $category->id }}</td>
                            <td class="border px-4 py-2 text-center">{{ $category->name }}</td>
                            <td class="border px-4 py-2 text-center">{{ $category->is_active ? 'Yes' : 'No' }}</td>
                            <td class="border px-4 py-2 text-center">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="text-blue-500 mr-2">Edit</a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
        </div>
    </div>
    </div>
</x-app-layout>
