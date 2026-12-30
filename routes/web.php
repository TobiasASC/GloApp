<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\WordFavoriteController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::view('/topics', 'topics.index')->name('topics.index');
Route::view('/world', 'world.index')->name('world.index');
Route::view('/profile', 'profile.index')->name('profile.index');

Route::post('/words/{word}/favorite', WordFavoriteController::class)
    ->middleware('auth')
    ->name('words.favorite');
