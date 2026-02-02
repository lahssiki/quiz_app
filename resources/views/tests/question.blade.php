<x-guest-layout>
<div class="min-h-screen flex items-center justify-center bg-gray-100 px-4">
    <div class="w-full max-w-2xl bg-white rounded-xl shadow p-8">

        {{-- HEADER --}}
        <div class="flex justify-between items-center mb-8 border-b pb-4">
            <div>
                <h1 class="text-lg font-bold text-gray-800">
                    {{ $assignment->test->name }}
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Question {{ $index }} / {{ $totalQuestions }}
                </p>
            </div>

            <div class="text-right">
                <div class="text-2xl font-bold text-red-600">
                    ⏱ <span id="timer"></span>
                </div>
                <div class="text-xs text-gray-500 mt-1">Temps restant</div>
            </div>
        </div>

        {{-- PROGRESS BAR --}}
        <div class="mb-8">
            <div class="flex justify-between text-xs text-gray-600 mb-2">
                <span>Progression</span>
                <span>{{ round(($index / $totalQuestions) * 100) }}%</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-indigo-600 h-2 rounded-full transition-all duration-300"
                     style="width: {{ ($index / $totalQuestions) * 100 }}%"></div>
            </div>
        </div>

        {{-- CATEGORY TITLE --}}
        <div class="mb-6 p-3 bg-indigo-50 rounded-lg border-l-4 border-indigo-600">
            <p class="text-sm text-indigo-900">
                📚 {{ $category->name }}
            </p>
        </div>

        {{-- QUESTION --}}
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-gray-800 mb-6">
                {{ $question->question_text }}
            </h2>

            {{-- ANSWERS FORM --}}
            <form id="answer-form" method="POST" action="{{ route('test.question.submit', [$assignment->id, $index]) }}">
                @csrf

                <div class="space-y-3">
                    @foreach($question->answers as $answer)
                        <label class="flex items-center gap-4 p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:bg-indigo-50 hover:border-indigo-300 transition"
                               onclick="document.getElementById('answer-{{ $answer->id }}').click()">
                            <input 
                                id="answer-{{ $answer->id }}"
                                type="radio"
                                name="answer"
                                value="{{ $answer->id }}"
                                class="w-5 h-5 text-indigo-600 focus:ring-2 focus:ring-indigo-500"
                                required
                            >
                            <span class="flex-1 text-gray-700">
                                {{ $answer->answer_text }}
                            </span>
                        </label>
                    @endforeach
                </div>

                {{-- ERROR MESSAGE --}}
                @error('answer')
                    <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded text-red-700 text-sm">
                        {{ $message }}
                    </div>
                @enderror

                {{-- BUTTONS --}}
                <div class="flex justify-between items-center mt-10 pt-8 border-t">
                    @if($index > 1)
                        <a href="{{ route('test.question', [$assignment->id, $index - 1]) }}"
                           class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
                            ← Retour
                        </a>
                    @else
                        <div></div>
                    @endif

                    @if($index < $totalQuestions)
                        <button type="submit"
                                class="px-8 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium">
                            Suivant →
                        </button>
                    @else
                        <button type="submit"
                                class="px-8 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-medium"
                                onclick="return confirm('Êtes-vous sûr de vouloir terminer le test?')">
                            ✓ Terminer
                        </button>
                    @endif
                </div>
            </form>
        </div>

    </div>
</div>

<script>
    let seconds = parseInt({{ $remainingSeconds }}, 10);
    const timerEl = document.getElementById('timer');
    const form = document.getElementById('answer-form');

    function updateTimer() {
        let min = Math.floor(seconds / 60);
        let sec = seconds % 60;

        timerEl.innerText =
            String(min).padStart(2, '0') + ':' +
            String(sec).padStart(2, '0');
        
        if (seconds <= 60) {
            timerEl.parentElement.classList.add('animate-pulse');
        }
    }

    function startTimer() {
        updateTimer();

        const interval = setInterval(() => {
            seconds--;
            updateTimer();

            if (seconds <= 0) {
                clearInterval(interval);
                form.submit(); // Auto-submit on timeout
            }
        }, 1000);
    }

    startTimer();
</script>
</x-guest-layout>
