<x-app-layout>

    {{-- Header --}}
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Admin Dashboard
                </h2>
                <p class="text-sm text-gray-500">
                    Vue d'ensemble — {{ now()->format('d/m/Y') }}
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.assignments.create') }}"
                   class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-sm">
                    + Assigner un test
                </a>
                <a href="{{ route('admin.tests.create') }}"
                   class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition text-sm">
                    + Nouveau test
                </a>
            </div>
        </div>
    </x-slot>

    {{-- Content --}}
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @php
                $candidateCount = $candidates->count();
                $pendingTests = max($total_assignments - $completed_tests, 0);
                $completionRate = $total_assignments > 0
                    ? round(($completed_tests / $total_assignments) * 100)
                    : 0;
            @endphp

            {{-- Stats --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                <div class="bg-white rounded-xl shadow-sm border p-6">
                    <p class="text-sm text-gray-500">Total Candidats</p>
                    <p class="text-3xl font-semibold text-gray-900 mt-2">
                        {{ $candidateCount }}
                    </p>
                    <p class="text-xs text-gray-500 mt-1">Inscrits</p>
                </div>

                <div class="bg-white rounded-xl shadow-sm border p-6">
                    <p class="text-sm text-gray-500">Total Tests</p>
                    <p class="text-3xl font-semibold text-gray-900 mt-2">
                        {{ $total_tests }}
                    </p>
                    <p class="text-xs text-gray-500 mt-1">Créés</p>
                </div>

                <div class="bg-white rounded-xl shadow-sm border p-6">
                    <p class="text-sm text-gray-500">Assignations</p>
                    <p class="text-3xl font-semibold text-gray-900 mt-2">
                        {{ $total_assignments }}
                    </p>
                    <p class="text-xs text-gray-500 mt-1">Total</p>
                </div>

                <div class="bg-white rounded-xl shadow-sm border p-6">
                    <p class="text-sm text-gray-500">Tests Terminés</p>
                    <p class="text-3xl font-semibold text-gray-900 mt-2">
                        {{ $completed_tests }}
                    </p>
                    <p class="text-xs text-gray-500 mt-1">{{ $completionRate }}% de complétion</p>
                </div>

            </div>

            {{-- Progress + Actions --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <div class="bg-white rounded-xl shadow-sm border p-6 lg:col-span-2">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        Progression des tests
                    </h3>
                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between text-xs text-gray-600 mb-2">
                                <span>Complétés</span>
                                <span>{{ $completionRate }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-600 h-2 rounded-full"
                                     style="width: {{ $completionRate }}%"></div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between text-sm text-gray-600">
                            <span>En cours / en attente</span>
                            <span class="font-medium text-gray-900">{{ $pendingTests }}</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        Quick Actions
                    </h3>
                    <div class="flex flex-col gap-3">
                        <a href="{{ route('admin.categories.index') }}"
                           class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700 transition text-sm">
                            Gérer les catégories
                        </a>

                        <a href="{{ route('admin.tests.index') }}"
                           class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700 transition text-sm">
                            Gérer les tests
                        </a>

                        <a href="{{ route('admin.assignments.create') }}"
                           class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-sm">
                            Assigner un test
                        </a>
                    </div>
                </div>
            </div>

            {{-- Info --}}
            {{-- <div class="bg-white rounded-xl shadow-sm border p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-2">
                    Activity
                </h3>
                <p class="text-sm text-gray-500">
                    Les dernières activités et statistiques détaillées seront affichées ici.
                </p>
            </div> --}}

        </div>
    </div>

</x-app-layout>
