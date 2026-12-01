<div class="booking-card">
    <div class="booking-header">
    <h2>REQUEST BOOKING</h2>
    </div>
    <form action="#" method="POST" class="booking-form">
    <div class="form-field">
        <label for="book-name">Your Name</label>
        <input
        type="text"
        id="book-name"
        placeholder="Juan dela Cruz"
        name="full_name"
        required
        />
    </div>

    <div class="form-field">
        <label for="book-destination">Destination</label>
        <input
        type="text"
        id="book-destination"
        placeholder="Subic Bay, Zambales"
        name="destination"
        required
        />
    </div>

    <div class="form-field">
        <label for="book-arrival">Date of Arrival</label>
        <input
        type="date"
        id="book-arrival"
        name="arrival_date"
        required
        />
    </div>

    <div class="form-field">
        <label for="book-departure">Date of Departure</label>
        <input
        type="date"
        id="book-departure"
        name="departure_date"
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
        name="contact_number"
        required
        />
    </div>

    <div class="form-field">
        <label for="book-email">Email Address</label>
        <input
        type="email"
        id="book-email"
        placeholder="name@example.com"
        name="email_address"
        required
        />
    </div>

    <div class="form-field">
        <label for="book-pref-contact">Preferred Contact</label>
        <select id="book-pref-contact" name="preferred_contact" required>
        <option value="" disabled selected hidden>
            Preferred Contact
        </option>
        <option value="email">Email</option>
        <option value="phone">Phone</option>
        </select>
    </div>

    <button type="submit" class="submit-btn">SUBMIT</button>
    </form>
</div>

<!-- ad banners -->
<div class="ad-container">
    <div class="ad-box">
    <img
        src={{ asset("image/advertisement/sale-discounts.jpg") }}
        alt="Sale advertisement"
    />
    </div>
    <div class="ad-box">
    <img
        src={{ asset("image/advertisement/open-house-sign.jpg") }}
        alt="Open house advertisement"
    />
    </div>
    <div class="ad-box">
    <img
        src={{ asset("image/advertisement/bailer-shells.jpg") }}
        alt="Bailer shells advertisement"
    />
    </div>
</div>