<?php

use App\Http\Controllers\BanglaConverterController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\PhoneController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

// sanvalabs/bangla-converter
Route::get('/bangla', BanglaConverterController::class)->name('bangla');

// sanvalabs/bd-phone-validator
Route::controller(PhoneController::class)->group(function () {
    Route::get('/phone', 'show')->name('phone.show');
    Route::post('/phone', 'check')->name('phone.check');
});

// sanvalabs/eloquent-slug
Route::controller(PostController::class)->prefix('slug')->name('posts.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->name('store');
    Route::delete('/', 'destroyAll')->name('destroy-all');
    Route::get('/{slug}', 'show')->name('show');
    Route::put('/{slug}', 'update')->name('update');
});

// sanvalabs/api-response (the endpoints themselves are in routes/api.php)
Route::view('/api-demo', 'api')->name('api-demo');

// sanvalabs/bd-locations (the dropdown routes come from the package)
Route::controller(LocationController::class)->prefix('locations')->name('locations.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/upazilas/{upazila}', 'upazila')->whereNumber('upazila')->name('upazila');
});

// sanvalabs/eloquent-image
Route::controller(PhotoController::class)->prefix('image')->name('photos.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->name('store');
    Route::post('/{photo}', 'update')->name('update');
    Route::delete('/{photo}/image', 'destroyImage')->name('destroy-image');
    Route::delete('/{photo}', 'destroy')->name('destroy');
});
