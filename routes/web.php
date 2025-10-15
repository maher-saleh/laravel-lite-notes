<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\TrashController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotebookController;

Route::get('/', function () {
    return view('welcome');
})->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Route::get('notes', [NoteController::class, 'index'])->name('notes.index');
Route::resource('notes', NoteController::class)->middleware('auth');
Route::resource('notebooks', NotebookController::class)->middleware('auth');

// Route::get('/trash', [TrashController::class, 'index'])->middleware('auth')->name('trash.index');
// Route::get('/trash/{note}',[TrashController::class, 'show'])->withTrashed()->middleware('auth')->name('trash.show');
// Route::put('/trash/{note}', [TrashController::class, 'update'])->withTrashed()->middleware('auth')->name('trash.update');
// Route::delete('/trash/{note}', [TrashController::class, 'destroy'])->withTrashed()->middleware('auth')->name('trash.destroy');

Route::prefix('/trash')->name('trash.')->middleware('auth')->group(function() {
    Route::get('/', [TrashController::class, 'index'])->name('index');
    Route::get('/{note}', [TrashController::class, 'show'])->withTrashed()->name('show');
    Route::put('/{note}', [TrashController::class, 'update'])->withTrashed()->name('update');
    Route::delete('/', [TrashController::class, 'destroy'])->withTrashed()->name('destroy');
});