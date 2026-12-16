<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Booking;
use App\Models\Guest;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function create(): View
    {
        $activities = Activity::orderBy('name')->get();
        $rooms = Room::with('hotel')->orderBy('name')->get();

        return view('pages.contact', compact('activities', 'rooms'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'city' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'telephone' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255'],
            'preferred_contact' => [
                'required',
                Rule::in(['Email Address', 'Telephone']),
            ],
            'room_id' => ['nullable', 'exists:rooms,id'],
            'desired_destination' => ['required', 'string', 'max:200'],
            'date_of_arrival' => ['required', 'date'],
            'date_of_return' => ['required', 'date', 'after_or_equal:date_of_arrival'],
            'adults_count' => ['required', 'integer', 'min:1', 'max:50'],
            'children_count' => ['nullable', 'integer', 'min:0', 'max:50'],
            'activities' => ['nullable', 'array'],
            'activities.*' => ['integer', 'exists:activities,id'],
            'other_activities' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $booking = DB::transaction(function () use ($validated) {
            $guest = Guest::updateOrCreate(
                ['email' => $validated['email']],
                [
                    'full_name' => $validated['full_name'],
                    'city' => $validated['city'] ?? null,
                    'province' => $validated['province'] ?? null,
                    'telephone' => $validated['telephone'] ?? null,
                    'preferred_contact' => $validated['preferred_contact'],
                ]
            );

            $notes = $validated['notes'] ?? null;
            if (! empty($validated['other_activities'])) {
                $otherLine = 'Other activities: ' . $validated['other_activities'];
                $notes = $notes ? ($otherLine . "\n" . $notes) : $otherLine;
            }

            $booking = Booking::create([
                'guest_id' => $guest->id,
                'room_id' => $validated['room_id'] ?? null,
                'desired_destination' => $validated['desired_destination'],
                'date_of_arrival' => $validated['date_of_arrival'],
                'date_of_return' => $validated['date_of_return'],
                'adults_count' => $validated['adults_count'],
                'children_count' => $validated['children_count'] ?? 0,
                'notes' => $notes,
            ]);

            if (! empty($validated['activities'])) {
                $booking->activities()->sync($validated['activities']);
            }

            return $booking;
        });

        return back()->with(
            'booking_success',
            "Booking request #{$booking->id} for {$booking->desired_destination} has been submitted!"
        );
    }
}
