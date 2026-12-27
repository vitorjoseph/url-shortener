<?php

use App\Http\Controllers\UrlController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/{shortCode}', [UrlController::class, 'redirect'])
    ->middleware('throttle:60,1,redirect');
