<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('movies', MovieController::class);
    });