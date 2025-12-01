<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentTaskController extends Controller
{
    public function index()
    {
        $student = auth()->user();

        // Get applied tasks ordered by priority
        $tasks = $student->appliedTasks()
            ->orderByPivot('priority')
            ->get();

        return view('student.tasks', compact('tasks'));
    }
}
