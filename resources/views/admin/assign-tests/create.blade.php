<x-app-layout>
    <div class="max-w-5xl mx-auto py-10 px-4 space-y-6">

        <!-- ===== HEADER ===== -->
        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Assigner un test
            </h1>
            <p class="text-sm text-gray-500">
                Choisissez un test, une date et les candidats concernés
            </p>
        </div>

        <!-- ===== SUCCESS ===== -->
        @if (session('success'))
            <div class="p-4 rounded-lg bg-green-50 border border-green-200 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <!-- ===== FORM CARD ===== -->
        <div class="bg-white rounded-xl shadow-sm border">
            <form method="POST"
                  action="{{ route('admin.assignments.store') }}"
                  class="p-6 space-y-6">
                @csrf

                <!-- ===== TEST ===== -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Test à assigner
                    </label>
                    <select name="test_id"
                        id="test-select"
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">— Choisir un test —</option>
                        @foreach ($tests as $test)
                            <option value="{{ $test->id }}">
                                {{ $test->name }} • {{ $test->questions_count }} questions
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- ===== DATE ===== -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Date & heure du test
                    </label>
                    <input type="datetime-local"
                        name="scheduled_at"
                        required
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <!-- ===== CANDIDATES ===== -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-sm font-medium text-gray-700">
                            Candidats
                        </label>
                        <span class="text-xs text-gray-500">
                            {{ count($candidates) }} disponibles
                        </span>
                    </div>

                    <div id="candidate-note" class="hidden mb-3 text-xs text-gray-500">
                        Les candidats qui ont déjà terminé ce test sont masqués.
                    </div>

                    <div id="candidates-list" class="border rounded-lg divide-y max-h-64 overflow-y-auto">
                        @foreach ($candidates as $candidate)
                            @php
                                $finishedTests = $candidateFinishedTests[$candidate->id] ?? collect();
                            @endphp
                            <label
                                class="candidate-row flex items-center gap-3 px-4 py-3 hover:bg-gray-50 cursor-pointer"
                                data-finished-tests="{{ $finishedTests->implode(',') }}">
                                <input type="checkbox"
                                       name="candidates[]"
                                       value="{{ $candidate->id }}"
                                       class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">

                                <div>
                                    <p class="text-sm font-medium text-gray-800">
                                        {{ $candidate->prenom }} {{ $candidate->nom }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        {{ $candidate->email }}
                                    </p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- ===== ACTION ===== -->
                <div class="flex justify-end pt-4 border-t">
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-6 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                        🔐 Générer tokens & assigner
                    </button>
                </div>

            </form>
        </div>

    </div>
</x-app-layout>

<script>
    const testSelect = document.getElementById('test-select');
    const candidateRows = Array.from(document.querySelectorAll('.candidate-row'));
    const candidateNote = document.getElementById('candidate-note');

    function filterCandidates() {
        const selectedTestId = testSelect.value;
        let hiddenCount = 0;

        candidateRows.forEach(row => {
            const finishedTests = row.dataset.finishedTests
                ? row.dataset.finishedTests.split(',').filter(Boolean)
                : [];

            const shouldHide = selectedTestId && finishedTests.includes(selectedTestId);

            row.classList.toggle('hidden', shouldHide);
            if (shouldHide) {
                const checkbox = row.querySelector('input[type="checkbox"]');
                if (checkbox) checkbox.checked = false;
                hiddenCount++;
            }
        });

        candidateNote.classList.toggle('hidden', !selectedTestId || hiddenCount === 0);
    }

    testSelect.addEventListener('change', filterCandidates);
    filterCandidates();
</script>
