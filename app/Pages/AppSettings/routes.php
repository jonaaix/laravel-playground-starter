<?php

use App\Pages\AppSettings\AppSettingsController;
use Illuminate\Support\Facades\Route;

Route::put('settings', [AppSettingsController::class, 'update'])->name('update');
