<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Todo Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold mb-4">{{ $todo->title }}</h3>
                    <p class="text-gray-700 mb-4">{{ $todo->description }}</p>
                    <p class="mb-4">Status: 
                        <span class="{{ $todo->is_completed ? 'text-green-600' : 'text-yellow-600' }}">
                            {{ $todo->is_completed ? 'Completed' : 'Pending' }}
                        </span>
                    </p>
                    @if($todo->start_time)
                        <p class="mb-2 text-gray-600">Start Time: {{ $todo->start_time->format('F d, Y h:i A') }}</p>
                    @endif
                    @if($todo->end_time)
                        <p class="mb-4 text-gray-600">End Time: {{ $todo->end_time->format('F d, Y h:i A') }}</p>
                    @endif
                    <a href="{{ route('todos.index') }}" class="text-blue-500 hover:text-blue-600">Back to List</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
