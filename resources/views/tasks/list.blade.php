<x-app-layout>
    <h1 class="text-2xl font-bold mb-4">Available Tasks</h1>

    @foreach ($tasks as $task)
        <div class="border p-4 mb-3 rounded">
            <h2 class="font-semibold text-lg">{{ $task->title }}</h2>
            <p>{{ $task->description }}</p>

            <p class="text-sm text-gray-600">
                Professor: {{ $task->professor->name }}
            </p>

            @if(Auth::user()->role === 'student')
                <form method="POST" action="{{ route('tasks.apply', $task) }}">
                    @csrf
                    <button class="mt-2 bg-blue-600 px-3 py-1 rounded">
                        Apply
                    </button>
                </form>
            @endif
        </div>
    @endforeach
</x-app-layout>

