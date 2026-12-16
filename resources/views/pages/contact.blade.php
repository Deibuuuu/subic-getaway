@extends('layouts.app')

@section('title', 'Subic Getaway | Contact Us')

@section('content')
  <section>
    <h1 class="main-title">Contact Us</h1>
    <p>
      Planning on that perfect getaway? Allow us to help you with it and
      save yourself a lot of time and effort usually associated with
      planning a trip. Just fill in the form below.
    </p>

    <form action="{{ route('bookings.store') }}" method="POST" class="contact-form">
      @csrf
      <div class="form-group">
        <label for="full-name">Your Name</label>
        <input
          type="text"
          id="full-name"
          name="full_name"
          placeholder="Your Name"
          value="{{ old('full_name') }}"
          required
        />
      </div>

      <div class="form-group grid-2-col">
        <div>
          <label for="city">City</label>
          <input
            type="text"
            id="city"
            name="city"
            placeholder="Your City"
            value="{{ old('city') }}"
            required
          />
        </div>

        <div>
          <label for="province">Province</label>
          <input
            type="text"
            id="province"
            name="province"
            placeholder="Province"
            value="{{ old('province') }}"
          />
        </div>
      </div>

      <div class="form-group grid-2-col">
        <div>
          <label for="destination">Desired Destination</label>
          <input
            type="text"
            id="destination"
            name="desired_destination"
            placeholder="Desired Destination"
            value="{{ old('desired_destination') }}"
            required
          />
        </div>

        <div>
          <label for="room-id">Preferred Room (Optional)</label>
          <select id="room-id" name="room_id">
            <option value="">Any / Not Sure Yet</option>
            @foreach ($rooms as $room)
              <option value="{{ $room->id }}" {{ (string) old('room_id') === (string) $room->id ? 'selected' : '' }}>
                {{ $room->hotel?->name }} &mdash; {{ $room->name }} (Php {{ number_format((float) $room->price, 2) }})
              </option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="form-group grid-2-col">
        <div>
          <label for="arrival-date">Date of Arrival</label>
          <input
            type="date"
            id="arrival-date"
            name="date_of_arrival"
            value="{{ old('date_of_arrival') }}"
            required
          />
        </div>
        <div>
          <label for="departure-date">Date of Return</label>
          <input
            type="date"
            id="departure-date"
            name="date_of_return"
            value="{{ old('date_of_return') }}"
            required
          />
        </div>
      </div>

      <div class="form-group">
        <fieldset class="form-fieldset">
          <legend>Number of Persons</legend>
          <div class="grid-2-col">
            <div>
              <label for="adults-count">Adult</label>
              <input
                type="number"
                placeholder="Adult"
                id="adults-count"
                name="adults_count"
                min="1"
                value="{{ old('adults_count', 1) }}"
                required
              />
            </div>
            <div>
              <label for="children-count">Children</label>
              <input
                type="number"
                placeholder="Children"
                id="children-count"
                name="children_count"
                min="0"
                value="{{ old('children_count', 0) }}"
              />
            </div>
          </div>
        </fieldset>
      </div>

      <div class="form-group">
        <label for="activities">Preferred Activities</label>
        <select id="activities" name="activities[]" multiple size="4">
          @foreach ($activities as $activity)
            <option value="{{ $activity->id }}" {{ in_array((string) $activity->id, array_map('strval', old('activities', []))) ? 'selected' : '' }}>
              {{ $activity->name }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="form-group">
        <label for="others">Others</label>
        <input type="text" id="others" name="other_activities" value="{{ old('other_activities') }}" />
      </div>

      <div class="form-group grid-2-col">
        <div>
          <label for="contact-number">Telephone</label>
          <input
            type="tel"
            id="contact-number"
            name="telephone"
            placeholder="Telephone"
            value="{{ old('telephone') }}"
            required
          />
        </div>
        <div>
          <label for="email-address">Email Address</label>
          <input
            type="email"
            id="email-address"
            name="email"
            placeholder="Email Address"
            value="{{ old('email') }}"
            required
          />
        </div>
      </div>

      <div class="form-group">
        <label for="contact-method">Preferred Form of Contact</label>
        <select id="contact-method" name="preferred_contact" required>
          <option value="Email Address" {{ old('preferred_contact', 'Email Address') === 'Email Address' ? 'selected' : '' }}>Email Address</option>
          <option value="Telephone" {{ old('preferred_contact') === 'Telephone' ? 'selected' : '' }}>Telephone</option>
        </select>
      </div>

      <div class="form-group">
        <label for="message">Notes / Message</label>
        <textarea
          id="message"
          name="notes"
          placeholder="Additional notes, instructions, or requests (optional)"
          rows="6"
        >{{ old('notes') }}</textarea>
      </div>

      <button type="submit" class="submit-btn">SUBMIT</button>
    </form>
  </section>
@endsection

@section('sidebar')
  <div class="ad-container">
    <div class="ad-box">
      <img
        src="{{ asset('image/advertisement/sale-discounts.jpg') }}"
        alt="A smiling young woman looking upward with open palms against a white background as red square SALE signs float down around her"
      />
    </div>
    <div class="ad-box">
      <img
        src="{{ asset('image/advertisement/open-house-sign.jpg') }}"
        alt="A blue A-frame real estate sidewalk sign for Marketplace Sotheby's International Realty with white text pointing toward an open house and listing a phone number"
      />
    </div>
    <div class="ad-box">
      <img
        src="{{ asset('image/advertisement/bailer-shells.jpg') }}"
        alt="Bailer Shells, Product of Australia"
      />
    </div>
  </div>
@endsection
