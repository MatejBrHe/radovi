<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserRoleController;
use App\Http\Controllers\TaskController;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\SetLocale;
use App\Http\Controllers\TaskApplicationController;
use App\Http\Controllers\ProfessorTaskController;
use App\Http\Controllers\StudentTaskController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', RoleMiddleware::class . ':admin'])->group(function () {
    Route::get('/admin/users', [UserRoleController::class, 'index'])->name('admin.users');
    Route::patch('/admin/users/{user}', [UserRoleController::class, 'update'])->name('admin.users.update');
});

Route::get('lang/{locale}', function ($locale) {
    if (in_array($locale, ['hr', 'en'])) {
        session(['locale' => $locale]);
    }
    return back();
})->name('lang.switch');

Route::middleware(['auth', SetLocale::class])->group(function () {
    Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/listTasks', [TaskController::class, 'listTasks'])->name('tasks.list');
    Route::post('/tasks/{task}/apply', [TaskApplicationController::class, 'apply'])->name('tasks.apply');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/professor/tasks/applicants', [ProfessorTaskController::class, 'showApplicants'])->name('professor.applicants');
    Route::post('/professor/tasks/{task}/accept/{student}', [ProfessorTaskController::class, 'acceptStudent'])->name('professor.acceptStudent');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/my-tasks', [StudentTaskController::class, 'index'])
        ->name('student.tasks');
});

require __DIR__.'/auth.php';
