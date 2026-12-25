<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TurtleController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TurtleController::class, 'index'])->name('turtles.index');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return redirect()->route('turtles.index');
    })->name('dashboard');
    
    Route::get('/users', [TurtleController::class, 'users'])
        ->name('users.index');

    Route::get('/users/{user}', [TurtleController::class, 'userTurtles'])
        ->name('users.turtles');

    Route::get('/turtles/create', [TurtleController::class, 'create'])
        ->name('turtles.create');

    Route::post('/turtles', [TurtleController::class, 'store'])
        ->name('turtles.store');

    Route::get('/turtles/{turtle}', [TurtleController::class, 'show'])
        ->name('turtles.show');

    Route::get('/turtles/{turtle}/edit', [TurtleController::class, 'edit'])
        ->name('turtles.edit');

    Route::put('/turtles/{turtle}', [TurtleController::class, 'update'])
        ->name('turtles.update');

    Route::delete('/turtles/{turtle}', [TurtleController::class, 'destroy'])
        ->name('turtles.destroy');

    Route::middleware('can:admin')->group(function () {
        Route::get('/admin/trashed', [TurtleController::class, 'trashed'])
            ->name('turtles.trashed');

        Route::patch('/admin/trashed/{id}/restore', [TurtleController::class, 'restore'])
            ->name('turtles.restore');

        Route::delete('/admin/trashed/{id}/force', [TurtleController::class, 'forceDelete'])
            ->name('turtles.forceDelete');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';

// добавлено 5 файлов для лабораторной №4
