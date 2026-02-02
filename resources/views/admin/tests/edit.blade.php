<x-app-layout>
    <div class="p-6 max-w-3xl">

        <h1 class="text-xl font-semibold text-gray-800 mb-6">
            Modifier le Test
        </h1>

        <form method="POST"
              action="{{ route('admin.tests.update', $test) }}"
              class="bg-white p-6 rounded-lg shadow space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium mb-1">Nom du test</label>
                <input type="text" name="name"
                       value="{{ $test->name }}"
                       class="w-full border rounded-md px-3 py-2"
                       required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Catégorie</label>
                <select name="category_id"
                        class="w-full border rounded-md px-3 py-2"
                        required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected($category->id === $test->category_id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">
                        Durée (minutes)
                    </label>
                    <input type="number" name="duration_minutes"
                           value="{{ $test->duration_minutes }}"
                           class="w-full border rounded-md px-3 py-2"
                           required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">
                        Nombre de questions
                    </label>
                    <input type="number" name="questions_count"
                           value="{{ $test->questions_count }}"
                           class="w-full border rounded-md px-3 py-2"
                           required>
                </div>
            </div>
            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.tests.index') }}"
                   class="px-4 py-2 text-sm border rounded-md">
                    Annuler
                </a>

                <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm">
                    Mettre à jour
                </button>
            </div>
        </form>

    </div>
</x-app-layout>
