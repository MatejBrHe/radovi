<x-app-layout>
    <h1 class="text-2xl font-bold mb-4">Students Applied to Your Tasks</h1>

    @foreach ($tasks as $task)
        <div class="border p-4 mb-4 rounded bg-gray-50">
            <h2 class="text-xl font-semibold mb-2">{{ $task->title }}</h2>

            @if ($task->students->count() === 0)
                <p class="text-gray-500">No students applied yet.</p>
            @else
                <table class="w-full text-left">
                    <thead>
                        <tr>
                            <th class="p-2">Student</th>
                            <th class="p-2">Priority</th>
                            <th class="p-2">Status</th>
                            <th class="p-2">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($task->students as $student)
                            <tr class="border-t">
                                <td class="p-2">{{ $student->name }}</td>
								<td class="p-2">{{ $student->pivot->priority }}</td>
                                <td class="p-2">
                                    {{ ucfirst($student->pivot->status) }}
                                </td>
                                <td class="p-2">
                                    @if ($student->pivot->status !== 'accepted')
                                        <form method="POST"
                                            action="{{ route('professor.acceptStudent', [$task->id, $student->id]) }}">
                                            @csrf
                                            <button class="bg-green-600 px-3 py-1 rounded">
                                                Accept
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-green-600 font-bold">Accepted</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    @endforeach
</x-app-layout>

