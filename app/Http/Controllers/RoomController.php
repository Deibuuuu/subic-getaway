<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(Hotel $hotel): View
    {
        $rooms = $hotel->rooms()->orderBy('id')->get();
        $trashedRooms = $hotel->rooms()->onlyTrashed()->orderByDesc('deleted_at')->get();

        return view('admin.rooms.index', compact('hotel', 'rooms', 'trashedRooms'));
    }

    public function create(Hotel $hotel): View
    {
        return view('admin.rooms.create', compact('hotel'));
    }

    public function store(Request $request, Hotel $hotel): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('rooms', 'public');
        }

        $hotel->rooms()->create([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'description' => $validated['description'],
            'image_path' => $imagePath,
        ]);

        return redirect()
            ->route('admin.hotels.rooms.index', $hotel)
            ->with('admin_success', 'Room created successfully.');
    }

    public function edit(Hotel $hotel, Room $room): View
    {
        abort_unless($room->hotel_id === $hotel->id, 404);

        return view('admin.rooms.edit', compact('hotel', 'room'));
    }

    public function update(Request $request, Hotel $hotel, Room $room): RedirectResponse
    {
        abort_unless($room->hotel_id === $hotel->id, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $imagePath = $room->image_path;
        if ($request->hasFile('image')) {
            if ($room->image_path && Storage::disk('public')->exists($room->image_path)) {
                Storage::disk('public')->delete($room->image_path);
            }

            $imagePath = $request->file('image')->store('rooms', 'public');
        }

        $room->update([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'description' => $validated['description'],
            'image_path' => $imagePath,
        ]);

        return redirect()
            ->route('admin.hotels.rooms.index', $hotel)
            ->with('admin_success', 'Room updated successfully.');
    }

    public function destroy(Hotel $hotel, Room $room): RedirectResponse
    {
        abort_unless($room->hotel_id === $hotel->id, 404);

        $room->delete();

        return redirect()
            ->route('admin.hotels.rooms.index', $hotel)
            ->with('admin_success', 'Room moved to trash (soft deleted).');
    }

    public function restore(Hotel $hotel, Room $room): RedirectResponse
    {
        abort_unless($room->hotel_id === $hotel->id, 404);

        $room->restore();

        return redirect()
            ->route('admin.hotels.rooms.index', $hotel)
            ->with('admin_success', 'Room restored successfully.');
    }

    public function forceDestroy(Hotel $hotel, Room $room): RedirectResponse
    {
        abort_unless($room->hotel_id === $hotel->id, 404);

        if ($room->image_path && Storage::disk('public')->exists($room->image_path)) {
            Storage::disk('public')->delete($room->image_path);
        }

        $room->forceDelete();

        return redirect()
            ->route('admin.hotels.rooms.index', $hotel)
            ->with('admin_success', 'Room permanently deleted.');
    }
}