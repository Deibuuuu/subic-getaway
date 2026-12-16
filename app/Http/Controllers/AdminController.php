<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Hotel;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use PHPUnit\TestRunner\TestResult\TestRunnerTriggeredPhpunitDeprecationSubscriber;
use Redirect;

class AdminController extends Controller
{
    public function index(): View
    {
        $totalHotels = Hotel::count();
        $totalRooms = Room::count();
        $totalBookings = Booking::count();
        $recentBookings = Booking::with('guest')->latest()->take(5)->get();

        return view('admin.index', compact(
            'totalHotels',
            'totalRooms',
            'totalBookings',
            'recentBookings'
        ));
    }

    public function hotels(): View
    {
        $hotels = Hotel::withCount('rooms')->orderBy('id')->get();

        return view('admin.hotels.index', compact('hotels'));
    }

    public function createHotel(): View
    {
        return view('admin.hotels.create');
    }

    public function storeHotel(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048']
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('hotels', 'public');
        }

        Hotel::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'image_path' => $imagePath
        ]);

        return redirect()
            ->route('admin.hotels.index')
            ->with('admin_success', 'Hotel created successfully');
    }

    public function editHotel(Hotel $hotel): View
    {
        return view('admin.hotels.edit', compact('hotel'));
    }

    public function updateHotel(Request $request, Hotel $hotel): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        $imagePath = $hotel->image_path;
        if ($request->hasFile('image')) {
            if ($hotel->image_path && Storage::disk('public')->exists($hotel->image_path)) {
                Storage::disk('public')->delete($hotel->image_path);
            }
            $imagePath = $request->file('image')->store('hotels', 'public');
        }
        $hotel->update([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'image_path' => $imagePath,
        ]);
        return redirect()
            ->route('admin.hotels.index')
            ->with('admin_success', 'Hotel updated successfully.');
    }

    public function destroyHotel(Hotel $hotel): RedirectResponse
    {
        if($hotel->image_path && Storage::disk('public')->exists($hotel->image_path)){
            Storage::disk('public')->delete($hotel->image_path);
        }

        $hotel->delete();

        return redirect()
            ->route('admin.hotels.index')
            ->with('admin_success', 'Hotel deleted successfully.');
    }

    public function bookings(): View
    {
        $bookings = Booking::with(['guest', 'room.hotel', 'activities'])->latest()->get();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function destroyBooking(Booking $booking): RedirectResponse
    {
        $booking->delete();

        return redirect()
            ->route('admin.bookings.index')
            ->with('admin_success', 'Booking deleted.');
    }
}
