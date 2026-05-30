<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [TaskController::class, 'index']);

// ✅ Create Task
Route::post('/tasks', [TaskController::class, 'store']);

// ✅ Toggle Task Status (Pending <-> Completed)
Route::put('/tasks/toggle/{id}', [TaskController::class, 'toggle']);

// ✅ Delete Task
Route::delete('/tasks/delete/{id}', [TaskController::class, 'destroy']);