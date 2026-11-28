<?php

use App\Http\Controllers\GrandmasterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('grandmasters.index');
});

// Всё приложение доступно только вошедшим пользователям
Route::middleware('auth')->group(function () {
    // После входа/регистрации Breeze перенаправляет на dashboard — ведём на «Мои гроссмейстеры»
    Route::get('/dashboard', function () {
        return redirect()->route('users.show', auth()->user());
    })->name('dashboard');

    // Пользователи и их гроссмейстеры: /users/{username}
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');

    // Восстановление и удаление без возврата — только администратор (Gates в middleware маршрута)
    Route::patch('/grandmasters/{grandmaster}/restore', [GrandmasterController::class, 'restore'])
        ->withTrashed()
        ->middleware('can:restore-grandmaster,grandmaster')
        ->name('grandmasters.restore');

    Route::delete('/grandmasters/{grandmaster}/force', [GrandmasterController::class, 'forceDelete'])
        ->withTrashed()
        ->middleware('can:force-delete-grandmaster,grandmaster')
        ->name('grandmasters.force-delete');

    Route::resource('grandmasters', GrandmasterController::class);

    // Профиль (Laravel Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
