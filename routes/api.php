<?php

use App\Http\Controllers\Api\PostController;
use Illuminate\Support\Facades\Route;

// Every URL here starts with /api

Route::get('/posts', [PostController::class, 'index']);
Route::get('/posts/search', [PostController::class, 'search']);
Route::get('/posts/{id}', [PostController::class, 'show'])->whereNumber('id');
Route::post('/posts', [PostController::class, 'store']);

// The response()->success() macro works without the trait.
Route::get('/ping', fn () => response()->success(['time' => now()->toDateTimeString()], 'pong'));

// Errors thrown by Laravel itself, all returned in the same format.
Route::get('/me', fn () => auth()->user())->middleware('auth');
Route::get('/admin', fn () => abort(403, 'Admins only.'));
Route::get('/crash', fn () => throw new RuntimeException('Something broke inside the server.'));
