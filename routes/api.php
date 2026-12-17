<?php

use App\Http\Controllers\Api\DemoController;
use App\Http\Controllers\Api\PostController;
use Illuminate\Support\Facades\Route;

// Every URL here starts with /api

Route::controller(PostController::class)->prefix('posts')->group(function () {
    Route::get('/', 'index');
    Route::get('/search', 'search');
    Route::get('/{id}', 'show')->whereNumber('id');
    Route::post('/', 'store');
});

Route::controller(DemoController::class)->group(function () {
    Route::get('/ping', 'ping');
    Route::get('/me', 'me')->middleware('auth');
    Route::get('/admin', 'admin');
    Route::get('/crash', 'crash');
});
