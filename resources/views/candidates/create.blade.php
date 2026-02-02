<x-layouts.guest>

    <div class="min-h-screen flex flex-col justify-center px-4">

        <!-- Header -->
        <div class="text-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-800">
                Inscription au test
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Veuillez compléter les informations ci-dessous
            </p>
        </div>

        @if(session('success'))
            <div class="max-w-2xl mx-auto p-4 mb-4 bg-green-50 text-green-700 rounded-lg border border-green-200">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form Card -->
        <form
            action="{{ route('candidate.store') }}"
            method="POST"
            class="bg-white w-full max-w-2xl mx-auto p-8 rounded-xl shadow-sm border space-y-6"
        >
            @csrf

            <!-- Nom + Prénom -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                    <input
                        type="text"
                        name="nom"
                        class="w-full border-gray-300 rounded-lg px-4 py-2.5 focus:ring-blue-500 focus:border-blue-500"
                        required
                    >
                    @error('nom') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Prénom</label>
                    <input
                        type="text"
                        name="prenom"
                        class="w-full border-gray-300 rounded-lg px-4 py-2.5 focus:ring-blue-500 focus:border-blue-500"
                        required
                    >
                    @error('prenom') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input
                    type="email"
                    name="email"
                    class="w-full border-gray-300 rounded-lg px-4 py-2.5 focus:ring-blue-500 focus:border-blue-500"
                    required
                >
                @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Téléphone -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                <input
                    type="text"
                    name="telephone"
                    class="w-full border-gray-300 rounded-lg px-4 py-2.5 focus:ring-blue-500 focus:border-blue-500"
                    required
                >
                @error('telephone') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Catégorie -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie</label>
                <select
                    name="category_id"
                    class="w-full border-gray-300 rounded-lg px-4 py-2.5 focus:ring-blue-500 focus:border-blue-500"
                    required
                >
                    <option value="">Choisir une catégorie</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Submit -->
            <button
                type="submit"
                class="w-full py-3 bg-gray-900 text-white rounded-lg font-medium hover:bg-gray-800 transition"
            >
                Valider l’inscription
            </button>
        </form>

        <!-- Footer -->
        <p class="mt-6 text-center text-sm text-gray-500">
            Un lien de test vous sera envoyé par email
        </p>

    </div>

</x-layouts.guest>
