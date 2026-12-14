@extends('layouts.app')

@section('title', 'Analogicus Cafe | Subic Getaway')

@section('content')
  <h1 class="main-title">Analogicus Cafe</h1>
  <img
    src="{{ asset('image/restaurants/analogicus-cafe.jpg') }}"
    alt="The charming rustic ambience and outdoor terrace seating of Analogicus Cafe"
  />

  <p>
    Analogicus Cafe is a cozy community sanctuary tucked amidst the lush
    greenery and refreshing sea breeze of Subic Bay. Dedicated to the craft
    of third-wave coffee, warm hospitality, and slow-living comfort, our
    cafe invites guests to step away from the everyday rush, enjoy a cup of
    mindfully brewed specialty coffee, and savor decadent house-baked treats.
  </p>

  <p>
    Featuring warm wooden accents, abundant natural light, and quiet garden
    corners, Analogicus Cafe is equally suited for productive remote work
    sessions, leisurely afternoon reading, or casual reunions over brunch.
    Every batch of coffee beans is ethically sourced from top highland
    growers and roasted to bring out its distinctive character.
  </p>

  <section>
    <h2 class="secondary-title">Features and Amenities</h2>

    <article>
      <h3>Specialty Espresso and Pour-Over Brew Bar</h3>
      <p>
        Experience the artistry of coffee with our single-origin pour-overs,
        cold drip extractions, and precision-pulled espresso beverages.
        Our skilled baristas take pride in guiding guests through tasting
        notes ranging from bright citrus highlights to rich chocolatey
        undertones.
      </p>
    </article>

    <article>
      <h3>Garden Terrace and Quiet Work Lounge</h3>
      <p>
        Enjoy high-speed fiber internet, convenient power outlets, and
        ergonomic seating in our air-conditioned study lounge, or sit out
        under the canopy of our garden terrace for a breezy, pet-friendly
        outdoor experience.
      </p>
    </article>
  </section>

  <section class="rooms-section">
    <h2 class="secondary-title">Cafe Offerings &amp; Specialties</h2>

    <article class="room-card">
      <div class="room-media">
        <img
          src="{{ asset('image/restaurants/analogicus-specialty-coffee.jpg') }}"
          alt="A warm cup of handcrafted cappuccino with delicate leaf latte art"
        />
      </div>

      <div class="room-details">
        <h3>Signature Handcrafted Latte &amp; Brew (Php 195)</h3>
        <p class="room-capacity">Single Serving / Hot or Iced</p>
        <ul class="room-features">
          <li>Double shot of locally roasted Arabica beans paired with silky, steamed textured whole or oat milk and bespoke latte art.</li>
          <li>Subtle tasting profile with notes of toasted hazelnut, caramel, and dark cocoa.</li>
          <li>Customizable sweetness with natural honey or house-made Madagascar vanilla bean syrup.</li>
        </ul>
      </div>
    </article>

    <article class="room-card">
      <div class="room-media">
        <img
          src="{{ asset('image/restaurants/analogicus-croissant-pastry.jpg') }}"
          alt="Flaky golden French butter croissants and freshly baked artisan cafe pastries"
        />
      </div>

      <div class="room-details">
        <h3>Artisan French Butter Croissant (Php 165)</h3>
        <p class="room-capacity">Fresh Daily Bake</p>
        <ul class="room-features">
          <li>Classic layered French pastry made with imported cultured butter, baked fresh each morning until golden and crisp.</li>
          <li>Airy, honeycomb interior with a melt-in-your-mouth richness that pairs flawlessly with any espresso beverage.</li>
          <li>Served warm with fruit preserves, whipped honey butter, or savory cheddar and prosciutto fillings upon request.</li>
        </ul>
      </div>
    </article>
  </section>
@endsection

@section('default_destination', 'Analogicus Cafe')
