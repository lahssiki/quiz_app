<x-app-layout>
<div class="max-w-4xl mx-auto py-10">

    <h1 class="text-2xl font-bold mb-6">
        Questions — {{ $category->name }}
    </h1>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- Add Question --}}
    <form method="POST" action="{{ route('admin.questions.store', $category) }}" class="bg-white p-6 rounded-xl shadow mb-8 space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium">Question</label>
            <textarea name="question_text" class="w-full rounded border-gray-300" required></textarea>
        </div>

        <div class="space-y-2">
            <label class="block text-sm font-medium">Réponses</label>

            @for($i = 0; $i < 4; $i++)
                <div class="flex items-center gap-2">
                    <input type="radio" name="correct" value="{{ $i }}" required>
                    <input type="text" name="answers[]" class="w-full rounded border-gray-300" placeholder="Réponse {{ $i+1 }}" required>
                </div>
            @endfor
        </div>

        <button class="px-5 py-2 bg-indigo-600 text-white rounded">
            ➕ Ajouter Question
        </button>
    </form>

    {{-- List Questions --}}
    <div class="space-y-4">
        @foreach($category->question as $q)
            <div class="bg-gray-50 p-4 rounded border">
                <p class="font-semibold">{{ $loop->iteration }}. {{ $q->question_text }}</p>
                <ul class="mt-2 space-y-1">
                    @foreach($q->answers as $a)
                        <li class="text-sm {{ $a->is_correct ? 'text-green-600 font-medium' : '' }}">
                            {{ $a->answer_text }}
                            @if($a->is_correct) ✅ @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>

</div>
</x-app-layout>
