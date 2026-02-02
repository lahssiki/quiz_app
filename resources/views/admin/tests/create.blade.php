<x-app-layout>
    <div class="max-w-4xl mx-auto py-10 px-4">

        {{-- Page title --}}
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-800">
                ➕ Créer un Test
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Créez un nouveau test et configurez ses paramètres
            </p>
        </div>

        {{-- Form card --}}
        <form method="POST"
              action="{{ route('admin.tests.store') }}"
              class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 space-y-6">
            @csrf

            {{-- Nom du test --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Nom du test
                </label>
                <input
                    type="text"
                    name="name"
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    placeholder="Ex : Test Laravel Débutant"
                    required
                >
            </div>

            {{-- Catégorie --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Catégorie
                </label>
                <select
                    name="category_id"
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    required
                >
                    <option value="">— Choisir une catégorie —</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Durée + Questions --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Durée (minutes)
                    </label>
                    <input
                        type="number"
                        name="duration_minutes"
                        min="1"
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="Ex : 30"
                        required
                    >
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Nombre de questions
                    </label>
                    <input
                        type="number"
                        name="questions_count"
                        min="1"
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="Ex : 20"
                        required
                    >
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex justify-end gap-3 pt-4 border-t">
                <a href="{{ route('admin.tests.index') }}"
                   class="px-5 py-2 text-sm rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">
                    Annuler
                </a>

                <button type="submit"
                        class="px-6 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                    Enregistrer le test
                </button>
            </div>

        </form>
    </div>
</x-app-layout>
