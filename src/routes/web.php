<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FavouriteController;
use App\Models\User;
use GuzzleHttp\Middleware;
use Illuminate\Support\Facades\Route;




Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'processRegister'])->name('register.process')->middleware('guest');

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/home',[UserController::class,'index'])->name('home')->middleware('auth');

Route::get('/question',[UserController::class,'questionForm'])->name('questions.create')->middleware('auth');
Route::post('/question/process',[UserController::class,'questionProcess'])->name('question.process')->middleware('auth');
Route::get('/question/view/{id}',[UserController::class,'viewQuestion'])->name('question.view')->middleware('auth');
Route::delete('/question/delete/{id}',[UserController::class,'deleteQuestion'])->name('question.delete')->middleware('auth');
Route::post('/question/{question}/answer/add',[UserController::class,'addAnswer'])->name('answer.process')->middleware('auth');
Route::post('/question/{question}/favorite/',[FavouriteController::class,'setFavourite'])->name('questions.favorite')->middleware('auth');
Route::get('/favorites',[FavouriteController::class,'index'])->name('favorites.index')->middleware('auth');