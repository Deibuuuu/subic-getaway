<div class="booking-card">
  <div class="booking-header">
    <h2>REQUEST BOOKING</h2>
  </div>
  <form action="{{ route('bookings.store') }}" method="POST" class="booking-form">
    @csrf
    <div class="form-field">
      <label for="book-name">Your Name</label>
      <input
        type="text"
        id="book-name"
        placeholder="Juan dela Cruz"
        name="full_name"
        value="{{ old('full_name') }}"
        required
      />
    </div>

    <div class="form-field">
      <label for="book-destination">Destination</label>
      <input
        type="text"
        id="book-destination"
        placeholder="Subic Bay, Zambales"
        name="desired_destination"
        value="{{ old('desired_destination', trim($__env->yieldContent('default_destination'))) }}"
        required
      />
    </div>

    <div class="form-field">
      <label for="book-arrival">Date of Arrival</label>
      <input
        type="date"
        id="book-arrival"
        name="date_of_arrival"
        value="{{ old('date_of_arrival') }}"
        required
      />
    </div>

    <div class="form-field">
      <label for="book-departure">Date of Departure</label>
      <input
        type="date"
        id="book-departure"
        name="date_of_return"
        value="{{ old('date_of_return') }}"
        required
      />
    </div>

    <div class="person-group">
      <span class="group-label">No of Persons:</span>
      <div class="inline-inputs">
        <div class="form-field">
          <label for="book-adults">Adults</label>
          <input
            type="number"
            id="book-adults"
            placeholder="Adults"
            min="1"
            name="adults_count"
            value="{{ old('adults_count', 1) }}"
            required
          />
        </div>
        <div class="form-field">
          <label for="book-children">Children</label>
          <input
            type="number"
            id="book-children"
            placeholder="Children"
            min="0"
            name="children_count"
            value="{{ old('children_count', 0) }}"
          />
        </div>
      </div>
    </div>

    <div class="form-field">
      <label for="book-contact">Contact Number</label>
      <input
        type="tel"
        id="book-contact"
        placeholder="(+63) 911 234 5678"
        name="telephone"
        value="{{ old('telephone') }}"
        required
      />
    </div>

    <div class="form-field">
      <label for="book-email">Email Address</label>
      <input
        type="email"
        id="book-email"
        placeholder="name@example.com"
        name="email"
        value="{{ old('email') }}"
        required
      />
    </div>

    <div class="form-field">
      <label for="book-pref-contact">Preferred Contact</label>
      <select id="book-pref-contact" name="preferred_contact" required>
        <option value="Email Address" {{ old('preferred_contact', 'Email Address') === 'Email Address' ? 'selected' : '' }}>Email Address</option>
        <option value="Telephone" {{ old('preferred_contact') === 'Telephone' ? 'selected' : '' }}>Telephone</option>
      </select>
    </div>

    <button type="submit" class="submit-btn">SUBMIT</button>
  </form>
</div>

<!-- ad banners -->
<div class="ad-container">
  <div class="ad-box">
    <img
      src="{{ asset('image/advertisement/sale-discounts.jpg') }}"
      alt="Sale advertisement"
    />
  </div>
  <div class="ad-box">
    <img
      src="{{ asset('image/advertisement/open-house-sign.jpg') }}"
      alt="Open house advertisement"
    />
  </div>
  <div class="ad-box">
    <img
      src="{{ asset('image/advertisement/bailer-shells.jpg') }}"
      alt="Bailer shells advertisement"
    />
  </div>
</div>
