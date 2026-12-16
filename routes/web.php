<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\HotelFeatureController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

// Static pages
Route::view('/', 'pages.home')->name('home');
Route::view('/about-us', 'pages.about')->name('about');
Route::view('/attractions', 'pages.attractions')->name('attractions');
Route::view('/news-events', 'pages.news-events')->name('news-events');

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

// Dynamic
Route::get('/hotels-restaurants', [HotelController::class, 'hotelsRestaurants'])
    ->name('hotels-restaurants');
Route::get('/hotels', [HotelController::class, 'index'])
    ->name('hotels.index');
Route::get('/hotels/{hotel}', [HotelController::class, 'show'])
    ->name('hotels.show');

// Dynamic Bookings (Public)
Route::get('/contact-us', [BookingController::class, 'create'])
    ->name('contact');
Route::post('/bookings', [BookingController::class, 'store'])
    ->name('bookings.store');

// Admin Login
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/admin/login', [AuthController::class, 'login'])
        ->name('admin.login.attempt');
});

// Admin Portal (authenticated)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Hotel CRUD
    Route::get('/hotels', [AdminController::class, 'hotels'])->name('hotels.index');
    Route::get('/hotels/create', [AdminController::class, 'createHotel'])->name('hotels.create');
    Route::post('/hotels', [AdminController::class, 'storeHotel'])->name('hotels.store');
    Route::get('/hotels/{hotel}/edit', [AdminController::class, 'editHotel'])->name('hotels.edit');
    Route::put('/hotels/{hotel}', [AdminController::class, 'updateHotel'])->name('hotels.update');
    Route::delete('/hotels/{hotel}', [AdminController::class, 'destroyHotel'])->name('hotels.destroy');

    // Hotel Rooms CRUD
    Route::get('/hotels/{hotel}/rooms', [RoomController::class, 'index'])->name('hotels.rooms.index');
    Route::get('/hotels/{hotel}/rooms/create', [RoomController::class, 'create'])->name('hotels.rooms.create');
    Route::post('/hotels/{hotel}/rooms', [RoomController::class, 'store'])->name('hotels.rooms.store');
    Route::get('/hotels/{hotel}/rooms/{room}/edit', [RoomController::class, 'edit'])->name('hotels.rooms.edit');
    Route::put('/hotels/{hotel}/rooms/{room}', [RoomController::class, 'update'])->name('hotels.rooms.update');
    Route::delete('/hotels/{hotel}/rooms/{room}', [RoomController::class, 'destroy'])->name('hotels.rooms.destroy');
    Route::patch('/hotels/{hotel}/rooms/{room}/restore', [RoomController::class, 'restore'])
        ->withTrashed()
        ->name('hotels.rooms.restore');
    Route::delete('/hotels/{hotel}/rooms/{room}/force', [RoomController::class, 'forceDestroy'])
        ->withTrashed()
        ->name('hotels.rooms.force-destroy');

    // Hotel Features & Amenities CRUD
    Route::get('/hotels/{hotel}/features', [HotelFeatureController::class, 'index'])->name('hotels.features.index');
    Route::get('/hotels/{hotel}/features/create', [HotelFeatureController::class, 'create'])->name('hotels.features.create');
    Route::post('/hotels/{hotel}/features', [HotelFeatureController::class, 'store'])->name('hotels.features.store');
    Route::get('/hotels/{hotel}/features/{feature}/edit', [HotelFeatureController::class, 'edit'])->name('hotels.features.edit');
    Route::put('/hotels/{hotel}/features/{feature}', [HotelFeatureController::class, 'update'])->name('hotels.features.update');
    Route::delete('/hotels/{hotel}/features/{feature}', [HotelFeatureController::class, 'destroy'])->name('hotels.features.destroy');

    // Bookings
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings.index');
    Route::delete('/bookings/{booking}', [AdminController::class, 'destroyBooking'])->name('bookings.destroy');
});
