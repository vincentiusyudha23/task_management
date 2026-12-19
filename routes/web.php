<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::controller(App\Http\Controllers\AuthController::class)->group(function () {
    Route::get('/', 'login')->name('login');
    Route::post('/login', 'login_request')->name('login.store');
    Route::get('/register', 'register')->name('register');
    Route::post('/register', 'register_request')->name('register.store');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/projects', [UserController::class, 'project'])->name('projects');
    Route::get('/projects_get', [UserController::class, 'get_projects'])->name('projects.get');
    Route::post('/projects_post', [UserController::class, 'projects_store'])->name('projects.store');
    Route::put('/projects/{project}', [UserController::class, 'projects_update'])->name('projects.update');

    Route::get('/tasks', [UserController::class, 'task'])->name('tasks');
    Route::get('/tasks_get', [UserController::class, 'tasks_get'])->name('tasks.get');
    Route::post('/tasks_post', [UserController::class, 'tasks_store'])->name('tasks.store');
});
