@extends('layouts.app')

@section('title', 'Bay View Bites | Subic Getaway')

@section('content')
  <h1 class="main-title">Bay View Bites</h1>
  <img
    src="{{ asset('image/restaurants/outdoor-restaurant-terrace.jpg') }}"
    alt="A scenic outdoor restaurant terrace overlooking the tranquil waters of Subic Bay"
  />

  <p>
    Bay View Bites is Subic Bay's premier waterfront dining destination,
    celebrated for its relaxed coastal atmosphere, panoramic sunset
    views, and an enticing fusion of international comfort favorites and
    fresh coastal cuisine. Nestled directly beside the marina, our open-air
    terrace provides the ultimate al fresco setting where refreshing sea
    breezes accompany every meal.
  </p>

  <p>
    From vibrant midday lunches with family and friends to candlelit
    seaside dinners under the stars, Bay View Bites delivers a culinary
    journey crafted from sustainably caught local seafood, premium meats,
    and farm-to-table vegetables. Complete with an extensive wine cellar
    and signature tropical cocktails, every visit is a memorable feast.
  </p>

  <section>
    <h2 class="secondary-title">Features and Amenities</h2>

    <article>
      <h3>Al Fresco Sunset Dining Terrace</h3>
      <p>
        Dine along our expansive waterfront deck with unobstructed sightlines
        of Subic's golden hour. Whether enjoying an afternoon cooler or an
        evening dinner under warm string lights, our seating arrangements
        accommodate both intimate couples and lively celebratory gatherings
        with equal warmth and hospitality.
      </p>
    </article>

    <article>
      <h3>Live Acoustic Nights and Craft Bar</h3>
      <p>
        On weekend evenings, unwind to smooth acoustic performances by
        talented local artists while sampling our curated craft beers,
        bespoke coastal mojitos, and imported spirits mixed to perfection
        by our resident bartenders.
      </p>
    </article>
  </section>

  <section class="rooms-section">
    <h2 class="secondary-title">Chef's Specialties</h2>

    <article class="room-card">
      <div class="room-media">
        <img
          src="{{ asset('image/restaurants/bay-view-seafood-platter.jpg') }}"
          alt="Freshly grilled coastal seafood platter with tiger prawns and savory seasonings"
        />
      </div>

      <div class="room-details">
        <h3>Grand Coastal Seafood Platter (Php 1,850)</h3>
        <p class="room-capacity">Ideal for Sharing (2 - 3 Persons)</p>
        <ul class="room-features">
          <li>Char-grilled jumbo tiger prawns, calamari rings, and blue crabs seasoned with lemon herb garlic butter.</li>
          <li>Served alongside charred corn on the cob, garlic butter rice, and house-made tangy tartar and chili-lime dips.</li>
          <li>Freshly harvested from local waters each morning to ensure the highest standard of maritime flavor.</li>
        </ul>
      </div>
    </article>

    <article class="room-card">
      <div class="room-media">
        <img
          src="{{ asset('image/restaurants/bay-view-artisan-pizza.jpg') }}"
          alt="Freshly baked artisan pizza with golden melted cheese, herbs, and crispy crust"
        />
      </div>

      <div class="room-details">
        <h3>Woodfired Artisan Pizza (Php 720)</h3>
        <p class="room-capacity">8 Slices / Good for 2 - 3 Persons</p>
        <ul class="room-features">
          <li>Slow-fermented Neapolitan dough baked at high heat in a traditional wood-fired brick oven for a crisp, bubbly crust.</li>
          <li>Layered with rich San Marzano tomato sauce, fresh buffalo mozzarella, sweet basil leaves, and cold-pressed extra virgin olive oil.</li>
          <li>Available in classic Margherita, Quattro Formaggi, and Spicy Calabrian Pepperoni variations.</li>
        </ul>
      </div>
    </article>
  </section>
@endsection

@section('default_destination', 'Bay View Bites')
