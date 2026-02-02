<?php

use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Department;
use App\Livewire\Admin\Employee;
use App\Livewire\Admin\Task;
use App\Livewire\Auth\Login;
use Illuminate\Support\Facades\Route;

Route::livewire('/', Login::class);

Route::group(['prefix' => 'admin', 'middleware' => ['auth:sanctum']], function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/employee', Employee::class)->name('employee');
    Route::get('/task', Task::class)->name('task');
    Route::get('/department', Department::class)->name('department');
});
