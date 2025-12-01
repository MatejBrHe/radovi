<x-app-layout>
    <h1 class="text-2xl font-bold mb-4">My Applied Tasks</h1>

    @if ($tasks->isEmpty())
        <p>You have not applied for any tasks yet.</p>
    @else
        <table class="w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="p-2 border">Priority</th>
                    <th class="p-2 border">Task</th>
                    <th class="p-2 border">Professor</th>
                    <th class="p-2 border">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tasks as $task)
                    <tr class="border-t">
                        <td class="p-2 border">{{ $task->pivot->priority }}</td>
                        <td class="p-2 border">{{ $task->title }}</td>
                        <td class="p-2 border">{{ $task->professor->name }}</td>
                        <td class="p-2 border">{{ ucfirst($task->pivot->status) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</x-app-layout>

