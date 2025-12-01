<?php

namespace App\Http\Controllers;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'study_type' => 'required|in:strucni,preddiplomski,diplomski',
        ]);

        $validated['professor_id'] = auth()->id();

        Task::create($validated);

        return redirect()->route('tasks.create')->with('success', __('Task saved!'));
    }

	public function listTasks()
	{
    	$tasks = Task::with('professor')->latest()->get();
    	return view('tasks.list', compact('tasks'));
	}
}
