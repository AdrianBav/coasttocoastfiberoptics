<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/about-us', 'about')->name('about');
Route::view('/contact-us', 'contact')->name('contact');
Route::post('/contact-us', ContactController::class)->middleware('throttle:5,1')->name('contact.send');

Route::fallback(fn () => view('home'))->name('home.fallback');
