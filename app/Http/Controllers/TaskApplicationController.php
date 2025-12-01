<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskApplicationController extends Controller
{
    public function apply(Task $task)
    {
        $user = auth()->user();

        if ($user->role !== 'student') {
            abort(403);
        }

		$count = $user->appliedTasks()->count();

    	if ($count >= 5) {
        	return back()->with('error', 'You cannot apply to more than 5 tasks.');
    	}

		$priority = $count + 1;

		$user->appliedTasks()->syncWithoutDetaching([
        	$task->id => [
            	'priority' => $priority,
            	'status' => 'pending'
        	]
    	]);

    	return back()->with('success', 'Applied successfully with priority ' . $priority);
    }
}
