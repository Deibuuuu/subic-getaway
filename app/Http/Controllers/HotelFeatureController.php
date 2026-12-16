<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\HotelFeature;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HotelFeatureController extends Controller
{
    public function index(Hotel $hotel): View
    {
        $features = $hotel->features()->orderBy('id')->get();

        return view('admin.features.index', compact('hotel', 'features'));
    }

    public function create(Hotel $hotel): View
    {
        return view('admin.features.create', compact('hotel'));
    }

    public function store(Request $request, Hotel $hotel): RedirectResponse
    {
        $validated = $this->validateFeature($request);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('hotel_features', 'public')
            : null;

        $hotel->features()->create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'image_path' => $imagePath,
        ]);

        return redirect()
            ->route('admin.hotels.features.index', $hotel)
            ->with('admin_success', 'Feature & amenity created successfully.');
    }

    public function edit(Hotel $hotel, HotelFeature $feature): View
    {
        abort_unless($feature->hotel_id === $hotel->id, 404);

        return view('admin.features.edit', compact('hotel', 'feature'));
    }

    public function update(Request $request, Hotel $hotel, HotelFeature $feature): RedirectResponse
    {
        abort_unless($feature->hotel_id === $hotel->id, 404);

        $validated = $this->validateFeature($request);
        $imagePath = $feature->image_path;

        if ($request->boolean('remove_image') && ! $request->hasFile('image')) {
            $this->deleteStoredImage($feature->image_path);
            $imagePath = null;
        }

        if ($request->hasFile('image')) {
            $this->deleteStoredImage($feature->image_path);
            $imagePath = $request->file('image')->store('hotel_features', 'public');
        }

        $feature->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'image_path' => $imagePath,
        ]);

        return redirect()
            ->route('admin.hotels.features.index', $hotel)
            ->with('admin_success', 'Feature & amenity updated successfully.');
    }

    public function destroy(Hotel $hotel, HotelFeature $feature): RedirectResponse
    {
        abort_unless($feature->hotel_id === $hotel->id, 404);

        $this->deleteStoredImage($feature->image_path);
        $feature->delete();

        return redirect()
            ->route('admin.hotels.features.index', $hotel)
            ->with('admin_success', 'Feature & amenity deleted successfully.');
    }

    /**
     * Validate incoming feature & amenity form fields.
     *
     * @return array<string, mixed>
     */
    private function validateFeature(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
        ]);
    }

    private function deleteStoredImage(?string $imagePath): void
    {
        if ($imagePath && Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
        }
    }
}
