<?php

use App\Http\Controllers\testController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/about', function () {
    $name = 'mouad';
    return view('test')->with('name', $name);
});

Route::get('contact', testController::class . '@index')->name('test');