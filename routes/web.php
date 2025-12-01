<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\TaskController;

// Halaman utama
Route::get('/', [TodoController::class, 'index'])->name('home');

// Resource route untuk operasi CRUD pada todo lists
Route::resource('lists', TodoController::class);

// Task routes dengan prefix dan name
Route::prefix('tasks')->name('tasks.')->group(function () {

    // Menampilkan semua task
    Route::get('/all', [TaskController::class, 'all'])->name('all');

    // Menambahkan task ke list tertentu
    Route::post('/lists/{listId}/tasks', [TaskController::class, 'store'])->name('store');

    // Mengupdate task (route model binding)
    Route::put('/{task}', [TaskController::class, 'update'])->name('update');

    // Menghapus task
    Route::delete('/{task}', [TaskController::class, 'destroy'])->name('destroy');

    // Menandai task selesai
    Route::put('/{task}/done', [TaskController::class, 'done'])->name('done');

});

// ======================
// Optional debug routes
// ======================
// Hanya untuk testing, bisa dihapus di production
/*
Route::get('/tasks', function () {
    return App\Models\Task::with('list')->get();
});

Route::delete('/tasks/name/{name}', function ($name) {
    App\Models\Task::where('name', $name)->delete();
});
*/
