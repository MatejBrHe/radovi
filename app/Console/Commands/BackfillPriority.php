<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class BackfillPriority extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:backfill';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Backfill priority for existing student_task entries';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $students = \App\Models\User::where('role', 'student')->get();

		foreach ($students as $student) {
    		$tasks = $student->appliedTasks()->orderByPivot('created_at')->get();
    		$priority = 1;
    		foreach ($tasks as $task) {
        		$student->appliedTasks()->updateExistingPivot($task->id, ['priority' => $priority]);
        		$priority++;
    		}
		}
    }
}
