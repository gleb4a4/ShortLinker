<?php

use App\Http\Controllers\Api\ShortenedUrlController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('shorten-form');
});
Route::get('/stats/{code}', function (string $code) {
    return view('stats', ['code' => $code]);
});
Route::get('/s/{code}', [ShortenedUrlController::class, 'show']);
