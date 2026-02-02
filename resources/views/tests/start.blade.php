<x-guest-layout>
<div class="min-h-screen flex items-center justify-center bg-gray-100 px-4">
    <div class="w-full max-w-4xl bg-white rounded-xl shadow p-8">

        {{-- HEADER --}}
        <div class="flex justify-between items-center mb-6 border-b pb-4">
            <h1 class="text-xl font-bold text-gray-800">
                {{ $assignment->test->name }}
            </h1>

            <div class="text-red-600 font-semibold text-lg">
                ⏱ <span id="timer"></span>
            </div>
        </div>

        {{-- QUESTIONS AREA --}}
        <form id="test-form" method="POST" action="{{ route('test.submit', $assignment->token) }}">
            @csrf

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <h3 class="text-red-800 font-semibold mb-2">❌ Erreur</h3>
                    <ul class="text-red-700 text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div id="questions-area" class="space-y-8">

@php
    $category = $assignment->test->category;
@endphp

@if ($category)
    <div class="border-b pb-4">
        <h2 class="text-lg font-semibold text-gray-700 mb-4">
            {{ $category->name }}
        </h2>

        @foreach ($category->question as $question)

            <div class="mb-6 p-4 border rounded-lg">
                <p class="font-medium text-gray-800 mb-3">
                    {{ $loop->iteration }}.
                    {{ $question->question_text }}
                </p>

                <div class="space-y-2">
                    @foreach ($question->answers as $answer)
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input
                                type="radio"
                                name="answers[{{ $question->id }}]"
                                value="{{ $answer->id }}"
                                class="text-indigo-600 focus:ring-indigo-500"
                            >
                            <span class="text-gray-700">
                                {{ $answer->answer_text }}
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>

        @endforeach
    </div>
@else
    <div class="border-b pb-4">
        <p class="text-gray-600">Aucune catégorie trouvée pour ce test.</p>
    </div>
@endif

</div>


            {{-- ACTIONS --}}
            <div class="flex justify-end mt-8">
                <button type="submit"
                    class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                    Terminer le test
                </button>
            </div>
        </form>

    </div>
</div>

<script>
    let seconds = parseInt({{ $remainingSeconds }}, 10);
    const timerEl = document.getElementById('timer');
    const form    = document.getElementById('test-form');

    function updateTimer() {
        let min = Math.floor(seconds / 60);
        let sec = seconds % 60;

        timerEl.innerText =
            String(min).padStart(2, '0') + ':' +
            String(sec).padStart(2, '0');
    }

    function startTimer() {
        updateTimer();

        const interval = setInterval(() => {
            seconds--;

            updateTimer();

            if (seconds <= 0) {
                clearInterval(interval);
                form.submit(); // ✅ auto finish
            }
        }, 1000);
    }

    startTimer();
</script>
</x-guest-layout>
