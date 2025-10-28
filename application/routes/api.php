<?php

use App\Http\Controllers\Api\ShortenedUrlController;

Route::middleware('throttle:15,1')->group(function () {
    Route::post('/shorten/create', [ShortenedUrlController::class, 'store']);
    Route::get('/stats/{code}', [ShortenedUrlController::class, 'stats'])->name('stats');
});
