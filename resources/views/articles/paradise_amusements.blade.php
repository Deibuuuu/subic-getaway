@extends('layouts.app')

@section('title', 'Paradise Amusements Park | Subic Getaway')

@section('content')
  <h1 class="main-title">Paradise Amusements Park</h1>
  <img
    src="{{ asset('image/places/ferris-wheel.jpg') }}"
    alt="An iconic illuminated Ferris wheel set against a clear blue sky at Paradise Amusements Park"
  />

  <p>
    Paradise Amusements Park is the ultimate seaside thrill center of
    Subic Bay, offering visitors of all ages an unforgettable carnival
    experience right by the ocean. Towering above the scenic shoreline,
    our world-famous Giant Ferris Wheel provides sweeping 360-degree views
    of Subic Bay, lush coastal ridges, and vibrant sunset horizons.
  </p>

  <p>
    Beyond our signature ferris wheel, Paradise Amusements features
    thrilling roller coasters, classic bumper cars, family carousel rides,
    and interactive arcade zones. Whether visiting with enthusiastic kids,
    enjoying a nostalgic date, or celebrating with friends, the park
    delivers joy, laughter, and safe thrills well into the evening.
  </p>

  <section>
    <h2 class="secondary-title">Park Highlights &amp; Entertainment</h2>

    <article>
      <h3>The Grand Coastal Observation Wheel</h3>
      <p>
        Step inside our fully enclosed, air-conditioned gondolas that
        gently rise over 150 feet into the air. Each 20-minute journey
        delivers breathtaking aerial panoramas of the bay, making it the
        park's premier attraction for photography lovers and families
        seeking memorable skyline memories.
      </p>
    </article>

    <article>
      <h3>Carnival Promenade &amp; Arcade Zone</h3>
      <p>
        Stroll along our lively boardwalk featuring classic midway skill
        games, giant plush prize booths, and gourmet carnival snacks
        including kettle corn, churros, and refreshing tropical fruit
        shakes.
      </p>
    </article>
  </section>

  <section class="rooms-section">
    <h2 class="secondary-title">Park Passes &amp; Experiences</h2>

    <article class="room-card">
      <div class="room-media">
        <img src="{{ asset('image/places/ferris-wheel.jpg') }}" alt="Paradise Amusements Park All-Day Ride Pass" />
      </div>
      <div class="room-details">
        <h3>All-Day Unlimited Ride Pass (Php 650)</h3>
        <p class="room-capacity">Per Person / General Admission</p>
        <ul class="room-features">
          <li>Unlimited access to all carnival rides including the Grand Ferris Wheel, Coaster, and Carousel.</li>
          <li>Complimentary park entry, souvenir wristband, and priority queue on weekdays.</li>
          <li>Special discounts at select boardwalk dining stalls and retail shops.</li>
        </ul>
      </div>
    </article>

    <article class="room-card">
      <div class="room-media">
        <img src="{{ asset('image/places/sunset-beach-outrigger-boat.jpg') }}" alt="Sunset Observation Wheel VIP Experience" />
      </div>
      <div class="room-details">
        <h3>VIP Sunset Gondola Experience (Php 1,400)</h3>
        <p class="room-capacity">Private Gondola / Up to 4 Persons</p>
        <ul class="room-features">
          <li>Private reserved luxury cabin during the prime 5:30 PM golden hour sunset window.</li>
          <li>Chilled non-alcoholic sparkling fruit cocktails and artisan pastry bites included.</li>
          <li>Extended two-cycle rotation for the ultimate panoramic photo opportunities.</li>
        </ul>
      </div>
    </article>
  </section>
@endsection

@section('default_destination', 'Paradise Amusements Park')
