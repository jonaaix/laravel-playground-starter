<?php

use App\Pages\Users\UsersController;
use Illuminate\Support\Facades\Route;

Route::get('data', [UsersController::class, 'data'])->name('data');
Route::post('users', [UsersController::class, 'store'])->name('store');
Route::put('users/{user}', [UsersController::class, 'update'])->name('update');
Route::delete('users/{user}', [UsersController::class, 'destroy'])->name('destroy');
Route::patch('preferences', [UsersController::class, 'updatePreference'])->name('preferences');
Route::post('profiles', [UsersController::class, 'storeViewProfile'])->name('profiles.store');
Route::patch('profiles/{profile}', [UsersController::class, 'updateViewProfile'])->name('profiles.update');
Route::delete('profiles/{profile}', [UsersController::class, 'destroyViewProfile'])->name('profiles.destroy');
