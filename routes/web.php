<?php

use Illuminate\Support\Facades\Route;
use Laravel\Mcp\Server\Attributes\Name;

// Static pages 
Route::view('/', 'pages.home')->name('home');
Route::view('/about-us', 'pages.about')->name('about');
Route::view('/attractions', 'pages.attractions')->name('attractions');
Route::view('/news-events', 'pages.news-events')->name('news-events');
Route::view('/contact-us', 'pages.contact')->name('contact');



