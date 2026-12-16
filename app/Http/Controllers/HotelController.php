<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\View\View;

class HotelController extends Controller
{
    public function hotelsRestaurants(): View
    {
        $hotels = Hotel::orderBy('id')->get();

        return view('pages.hotels-restaurants', compact('hotels'));
    }

    public function index(): View
    {
        $hotels = Hotel::orderBy('id')->get();

        return view('hotels.index', compact('hotels'));
    }

    public function show(Hotel $hotel): View
    {
        $hotel->load(['features', 'rooms']);

        return view('hotels.show', compact('hotel'));
    }
}
