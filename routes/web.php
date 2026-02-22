<?php

use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TodoController::class, 'index'])->name('home');
Route::resource('todos', TodoController::class)->except(['index', 'show']);
Route::get('/todos', [TodoController::class, 'index'])->name('todos.index');
Route::patch('todos/{todo}/toggle', [TodoController::class, 'toggle'])->name('todos.toggle');
