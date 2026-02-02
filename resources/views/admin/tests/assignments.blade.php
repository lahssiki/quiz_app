<x-app-layout>
    <div class="max-w-6xl mx-auto p-6 space-y-6">

        <!-- ================= HEADER ================= -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    {{ $test->name }}
                </h1>
                <p class="text-sm text-gray-500">
                    Liste des candidats assignés au test
                </p>
            </div>

            <form method="POST"
                  action="{{ route('admin.tests.send-links', $test) }}"
                  onsubmit="return confirm('Envoyer le lien du test aux candidats ?')">
                @csrf

                <button
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition"
                >
                    📧 Envoyer le lien du test
                </button>
            </form>
        </div>

        <!-- ================= TABLE ================= -->
        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">

            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b">
                    <tr class="text-left text-gray-600 font-medium">
                        <th class="px-6 py-3">Candidat</th>
                        <th class="px-6 py-3">Email</th>
                        <th class="px-6 py-3">Statut</th>
                        <th class="px-6 py-3">Score</th>
                        <th class="px-6 py-3">Lien envoyé</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                @forelse($assignments as $a)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-medium text-gray-900">
                            {{ $a->candidate->prenom }} {{ $a->candidate->nom }}
                        </td>

                        <td class="px-6 py-4 text-gray-600">
                            {{ $a->candidate->email }}
                        </td>

                        <td class="px-6 py-4">
                            @if($a->status === 'pending')
                                <span class="px-3 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">
                                    En attente
                                </span>
                            @elseif($a->status === 'started')
                                <span class="px-3 py-1 text-xs rounded-full bg-blue-100 text-blue-700">
                                    En cours
                                </span>
                            @elseif($a->status === 'finished')
                                <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700">
                                    Terminé
                                </span>
                            @else
                                <span class="px-3 py-1 text-xs rounded-full bg-gray-100 text-gray-600">
                                    {{ $a->status }}
                                </span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            @if($a->status === 'finished')
                                <span class="font-semibold
                                    @if($a->score >= 70) text-green-600
                                    @elseif($a->score >= 50) text-orange-500
                                    @else text-red-600
                                    @endif
                                ">
                                    {{ number_format($a->score, 2) }}%
                                </span>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            @if($a->reminder_sent)
                                <span class="inline-flex items-center gap-1 text-green-600 font-medium">
                                    ✅ Oui
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 text-red-500 font-medium">
                                    ❌ Non
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                            Aucun candidat assigné à ce test.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>

        </div>

    </div>
</x-app-layout>
