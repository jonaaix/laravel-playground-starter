<?php

use App\Pages\Account\AccountController;
use Illuminate\Support\Facades\Route;

Route::delete('sessions', [AccountController::class, 'destroyOtherSessions'])->name('sessions.destroy');
