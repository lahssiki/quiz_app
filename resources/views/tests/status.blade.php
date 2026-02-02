<x-guest-layout>
    <div class="max-w-lg mx-auto bg-white p-8 rounded-lg shadow text-center">

        <h1 class="text-2xl font-bold mb-4
            @if($type === 'error') text-red-600
            @elseif($type === 'warning') text-orange-500
            @else text-indigo-600
            @endif
        ">
            {{ $title }}
        </h1>

        <p class="text-gray-700 mb-6">
            {{ $message }}
        </p>

        <a href="{{ url('/') }}"
           class="inline-block px-5 py-2 bg-gray-800 text-white rounded hover:bg-gray-700">
            Back
        </a>

    </div>
</x-guest-layout>
