<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Todo List') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between mb-4">
                        <h3 class="text-lg font-bold">Todos</h3>
                        <a href="{{ route('todos.create') }}" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Add New Todo</a>
                    </div>
                    
                    @if(session('status'))
                        <div class="mb-4 text-green-600">
                            {{ session('status') }}
                        </div>
                    @endif

                    <ul class="space-y-4">
                        @forelse($todos as $todo)
                            <li class="flex items-center justify-between border-b pb-2">
                                <div class="flex items-center">
                                     <form action="{{ route('todos.update', $todo) }}" method="POST" class="mr-2">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="title" value="{{ $todo->title }}">
                                        <input type="hidden" name="is_completed" value="{{ $todo->is_completed ? 0 : 1 }}">
                                        <input type="checkbox" onchange="this.form.submit()" {{ $todo->is_completed ? 'checked' : '' }} class="form-checkbox h-5 w-5 text-blue-600 rounded">
                                     </form>
                                    <div class="flex flex-col">
                                        <span class="{{ $todo->is_completed ? 'line-through text-gray-500' : '' }}">
                                            {{ $todo->title }}
                                        </span>
                                        @if($todo->start_time || $todo->end_time)
                                            <span class="text-xs text-gray-500">
                                                @if($todo->start_time)
                                                    Start: {{ $todo->start_time->format('M d, Y H:i') }}
                                                @endif
                                                @if($todo->end_time)
                                                    @if($todo->start_time) | @endif
                                                    End: {{ $todo->end_time->format('M d, Y H:i') }}
                                                @endif
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex space-x-2">
                                    <a href="{{ route('todos.edit', $todo) }}" class="text-yellow-500 hover:text-yellow-600">Edit</a>
                                    <form action="{{ route('todos.destroy', $todo) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-600">Delete</button>
                                    </form>
                                </div>
                            </li>
                        @empty
                            <p class="text-gray-500">No todos yet.</p>
                        @endforelse
                    </ul>
                    
                    <div class="mt-4">
                        {{ $todos->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
