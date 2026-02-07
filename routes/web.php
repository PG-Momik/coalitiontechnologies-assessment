<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('tasks.index');
});

Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');

Route::put('/tasks/reorder', [TaskController::class, 'reorder'])->name('tasks.reorder');
Route::post('/tasks/{task}/toggle-complete', [TaskController::class, 'toggleComplete'])->name('tasks.toggle-complete');
Route::resource('tasks', TaskController::class)->only(['index', 'store', 'update', 'destroy']);
