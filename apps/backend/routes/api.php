<?php

use App\Http\Controllers\UrlController;
use Illuminate\Support\Facades\Route;

Route::post('/urls', [UrlController::class, 'store'])
    ->middleware('throttle:10,1,shorten');
