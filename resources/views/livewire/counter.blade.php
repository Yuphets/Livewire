<div>
    {{-- A good traveler has no fixed plans and is not intent upon arriving. --}}
    <div class="flex items-center justify-center space-x-4 mt-10">
        <button
            class="p-4 bg-gray-400 hover:bg-gray-500 text-white font-bold rounded"
            wire:click="increment"
        >
            +
        </button>

        <p class="text-teal-500 text-4xl font-bold">
            {{ $count }}
        </p>

        <button
            class="p-4 bg-gray-400 hover:bg-gray-500 text-white font-bold rounded disabled:opacity-50"
            wire:click="decrement"
            @if($count === 0) disabled @endif
        >
            -
        </button>
    </div>

</div>
