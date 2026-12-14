<?php

use Illuminate\Support\Facades\Route;
use Laravel\Mcp\Server\Attributes\Name;

// Static pages 
Route::view('/', 'pages.home')->name('home');
Route::view('/about-us', 'pages.about')->name('about');
Route::view('/attractions', 'pages.attractions')->name('attractions');
Route::view('/news-events', 'pages.news-events')->name('news-events');
Route::view('/contact-us', 'pages.contact')->name('contact');

// Read-More article pages
Route::view('/articles/must_see_places', 'articles.must_see_places')->name('articles.must_see_places');
Route::view('/articles/where_to_eat', 'articles.where_to_eat')->name('articles.where_to_eat');
Route::view('/articles/bay_view_bites', 'articles.bay_view_bites')->name('articles.bay_view_bites');
Route::view('/articles/analogicus_cafe', 'articles.analogicus_cafe')->name('articles.analogicus_cafe');
Route::view('/articles/paradise_amusements', 'articles.paradise_amusements')->name('articles.paradise_amusements');
Route::view('/articles/subic_safari', 'articles.subic_safari')->name('articles.subic_safari');
Route::view('/articles/historic_cathedral', 'articles.historic_cathedral')->name('articles.historic_cathedral');
Route::view('/articles/el_paso_pottery', 'articles.el_paso_pottery')->name('articles.el_paso_pottery');
Route::view('/articles/cosplay_event', 'articles.cosplay_event')->name('articles.cosplay_event');
Route::view('/articles/testimonials', 'articles.testimonials')->name('articles.testimonials');
