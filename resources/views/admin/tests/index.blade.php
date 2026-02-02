<x-app-layout>
    <div class="p-6">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-xl font-semibold text-gray-800">
                Tests
            </h1>

            <a href="{{ route('admin.tests.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700">
                + Nouveau Test
            </a>
        </div>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left">Nom</th>
                        <th class="px-4 py-3 text-left">Catégorie</th>
                        <th class="px-4 py-3 text-center">Questions</th>
                        <th class="px-4 py-3 text-center">Durée</th>
                        <th class="px-4 py-3 text-center">Actions</th>
                        <th class="px-4 py-3 text-center">Assignations</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tests as $test)
                        <tr class="border-t">
                            <td class="px-4 py-3">{{ $test->name }}</td>
                            <td class="px-4 py-3">{{ $test->category->name }}</td>
                            <td class="px-4 py-3 text-center">{{ $test->questions_count }}</td>
                            <td class="px-4 py-3 text-center">{{ $test->duration_minutes }} min</td>
                            <td class="px-4 py-3 text-center">
                                <a href="{{ route('admin.tests.edit', $test) }}"
                                   class="text-blue-600 hover:underline text-sm">
                                    Modifier
                                </a>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <a href="{{ route('admin.tests.assignments', $test) }}"
                                   class="text-indigo-600 hover:underline text-sm">
                                    Voir les assignations
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                Aucun test trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</x-app-layout>
