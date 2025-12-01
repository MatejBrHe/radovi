<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\User;

class ProfessorTaskController extends Controller
{
    public function showApplicants()
    {
        $professor = auth()->user();

        // Get only the tasks that belong to the professor
        $tasks = Task::with(['students'])
            ->where('professor_id', $professor->id)
            ->get();

        return view('professor.applicants', compact('tasks'));
    }

    public function acceptStudent(Task $task, User $student)
    {
        // Ensure professor owns this task
        if ($task->professor_id !== auth()->id()) {
            abort(403);
        }

		// Check priority
		$pivot = $task->students()->where('users.id', $student->id)->first()->pivot;

    	if ($pivot->priority != 1) {
        	return back()->with('error', 'You can only accept students with priority 1.');
    	}

		// Reject ALL students for this task
    	foreach ($task->students as $s) {
        	$task->students()->updateExistingPivot($s->id, [
            	'status' => 'rejected'
        	]);
    	}

        // Accept accepted student
        $task->students()->updateExistingPivot($student->id, [
            'status' => 'accepted'
        ]);

        return back()->with('success', 'Student accepted!');
    }
}
