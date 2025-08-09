<div>
    <input type="text" class="p-2 rounded-md bg-gray-800 text-teal-200" placeholder="Add a new todo" wire:model="todo">
    <button class="p-2 bg-teal-600 rounded-md text-white" wire:click="addTodo">Add Todo</button>
    <ol class="flex flex-col gap-2">
        @foreach ($todos as $todo)
            <li class="p-2 text-teal-200 font-medium"> {{ $todo }}</li>
        @endforeach
    </ol>
</div>
