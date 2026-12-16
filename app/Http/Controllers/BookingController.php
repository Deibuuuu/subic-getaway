<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Booking;
use App\Models\Guest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Static preferred activities offered on the contact form.
     *
     * @var array<int, string>
     */
    private const PREFERRED_ACTIVITIES = [
        'Swimming',
        'Surfing',
        'Kayaking',
        'Diving',
        'Zoobic Safari',
        'Ocean Adventure',
        'Inflatable Island',
    ];

    public function create(): View
    {
        return view('pages.contact');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:150'],
            'telephone' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255'],
            'preferred_contact' => [
                'required',
                Rule::in(['Email Address', 'Telephone']),
            ],
            'desired_destination' => ['required', 'string', 'max:200'],
            'date_of_arrival' => ['required', 'date'],
            'date_of_return' => ['required', 'date', 'after_or_equal:date_of_arrival'],
            'adults_count' => ['required', 'integer', 'min:1', 'max:50'],
            'children_count' => ['nullable', 'integer', 'min:0', 'max:50'],
            'activities' => ['nullable', 'array'],
            'activities.*' => ['string', Rule::in(self::PREFERRED_ACTIVITIES)],
            'other_activities' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $booking = DB::transaction(function () use ($validated): Booking {
            $guest = Guest::updateOrCreate(
                ['email' => $validated['email']],
                [
                    'full_name' => $validated['full_name'],
                    'location' => $validated['location'] ?? null,
                    'telephone' => $validated['telephone'] ?? null,
                    'preferred_contact' => $validated['preferred_contact'],
                ]
            );

            $notes = $validated['notes'] ?? null;
            if (! empty($validated['other_activities'])) {
                $otherLine = 'Other activities: '.$validated['other_activities'];
                $notes = $notes ? ($otherLine."\n".$notes) : $otherLine;
            }

            $booking = Booking::create([
                'guest_id' => $guest->id,
                'desired_destination' => $validated['desired_destination'],
                'date_of_arrival' => $validated['date_of_arrival'],
                'date_of_return' => $validated['date_of_return'],
                'adults_count' => $validated['adults_count'],
                'children_count' => $validated['children_count'] ?? 0,
                'notes' => $notes,
            ]);

            if (! empty($validated['activities'])) {
                $activityIds = collect($validated['activities'])
                    ->unique()
                    ->map(fn (string $name): int => Activity::firstOrCreate(['name' => $name])->id)
                    ->all();

                $booking->activities()->sync($activityIds);
            }

            return $booking;
        });

        return back()->with(
            'booking_success',
            "Booking request #{$booking->id} for {$booking->desired_destination} has been submitted!"
        );
    }
}
