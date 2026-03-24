<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TimeLogController;
use App\Http\Controllers\UserController;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', function () {
    $projects = Project::all();
    $task = Task::all();
    return view('dashboard', compact('projects', 'task'));
})->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/logout', function () {
    return view('auth.login');
});
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // Projects
    Route::resource('projects', ProjectController::class)->except(['destroy']);
    // Route::get('projects/create/{client}', [ProjectController::class, 'create'])->name('projects.create');
    // Custom routes for project actions
    Route::post('projects/{project}/assign-member', [ProjectController::class, 'assignMember'])->name('projects.assign-member');

    Route::patch('projects/{project}/archive', [ProjectController::class, 'archive'])->name('projects.archive');

    Route::patch('projects/{project}/complete', [ProjectController::class, 'markAsComplete'])->name('projects.complete');

    Route::delete('projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
    // Clients
    Route::resource('clients', ClientController::class);
    // Route::get('client/index', [ClientController::class, 'index'])->name('clients.index');
    // Route::get('client/create', [ClientController::class, 'create'])->name('clients.create');
    // Route::post('client/store', [ClientController::class, 'store'])->name('clients.store');
    // Route::get('client/{client}/edit', [ClientController::class, 'edit'])->name('clients.edit');
    // Route::put('client/{client}/update', [ClientController::class, 'update'])->name('clients.update');
    // Route::get('client/{client}/show', [ClientController::class, 'show'])->name('clients.show');
    // Route::delete('clients/{client}', [ClientController::class, 'destroy'])->name('clients.destroy');
    // Tasks
    Route::resource('tasks', TaskController::class)->except(['create','store']);
    Route::get('projects/{project}/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
    Route::post('projects/{project}/tasks', [TaskController::class, 'store'])->name('tasks.store');
    // Route::get('task/index', [TaskController::class, 'index'])->name('tasks.index');
    // Route::get('task/create/{project}', [TaskController::class, 'create'])->name('tasks.create');
    // Route::post('projects/{project}/tasks', [TaskController::class, 'store'])->name('tasks.store');
    // Route::get('task/{task}/detail', [TaskController::class, 'show'])->name('tasks.show');
    // Route::get('task/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    // Route::put('task/{task}/update', [TaskController::class, 'update'])->name('tasks.update');
    // Route::delete('task/{task}/destroy', [TaskController::class, 'destroy'])->name('tasks.destroy');
    Route::patch('/task/{task}/complete', [TaskController::class, 'taskCompleted'])->name('tasks.complete');
    Route::post('tasks/{task}/timelogs', [TimeLogController::class, 'store'])->name('timelogs.store');

    // Timelogs
    Route::resource('timelogs',TimeLogController::class);
    // Route::get('timelog/create/{task}', [TimeLogController::class, 'create'])->name('timelogs.create');
    // Route::post('timelog/store', [TimeLogController::class, 'store'])->name('timelogs.store');
    // Route::get('timelog/{timelog}/edit', [TimeLogController::class, 'edit'])->name('timelogs.edit');
    // Route::put('timelog/{timelog}/update', [TimeLogController::class, 'update'])->name('timelogs.update');
    // Route::delete('timelog/{timelog}/destroy', [TimeLogController::class, 'destroy'])->name('timelogs.destroy');
    // users
    Route::resource('users',UserController::class);
    // Route::get('user/index', [UserController::class, 'index'])->name('users.index');
    // Route::get('user/create', [UserController::class, 'create'])->name('users.create');
    // Route::post('user/store', [UserController::class, 'store'])->name('users.store');
    // Route::get('user/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    // Route::put('user/{user}/update', [UserController::class, 'update'])->name('users.update');
    // Route::delete('user/{user}/destroy', [UserController::class, 'destroy'])->name('users.destroy');
});

require __DIR__ . '/auth.php';
