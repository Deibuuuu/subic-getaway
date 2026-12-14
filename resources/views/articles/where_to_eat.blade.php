@extends('layouts.app')

@section('title', 'Where to Eat in Subic | Subic Getaway')

@section('content')
  <h1 class="main-title">Where to Eat When You're in Subic</h1>
  <img
    src="{{ asset('image/places/freshly-baked-pizza.jpg') }}"
    alt="A mouthwatering freshly baked artisanal pizza hot out of the brick oven at a popular Subic pizzeria"
  />

  <p>
    Subic Bay's dining scene is as rich and multifaceted as its history. Owing to
    its heritage as a bustling international freeport and coastal haven, the local
    culinary landscape combines authentic international recipes, coastal Filipino
    comfort food, and cozy third-wave coffee concepts that foodies eagerly travel miles
    to savor.
  </p>

  <p>
    Whether you crave a crisp, woodfired pizza along the beach boardwalk, a generous
    freshly caught seafood platter overlooking the marina, or a tranquil corner to enjoy
    pour-over coffee and buttery croissants, Subic caters to every palate and occasion.
    Here is your insider's guide to the region's standout culinary destinations.
  </p>

  <section>
    <h2 class="secondary-title">Culinary Hotspots &amp; Flavor Profiles</h2>

    <article>
      <h3>Waterfront Al Fresco Grills &amp; Pizzerias</h3>
      <p>
        Head down to Waterfront Road for open-air restaurants that serve hand-stretched
        artisan pizzas, char-grilled meats, and chilled craft beers. Dining with the
        sound of gentle waves and sea breeze elevates every bite into a relaxed vacation
        ritual.
      </p>
    </article>

    <article>
      <h3>Artisanal Bakeries and Third-Wave Specialty Cafes</h3>
      <p>
        For morning brunch or late afternoon breaks, explore tucked-away cafes like
        Analogicus Cafe, known for single-origin Philippine beans, skilled latte art,
        and flaky French viennoiserie baked fresh every sunrise.
      </p>
    </article>
  </section>

  <section class="rooms-section">
    <h2 class="secondary-title">Featured Culinary Experiences</h2>

    <article class="room-card">
      <div class="room-media">
        <img src="{{ asset('image/places/freshly-baked-pizza.jpg') }}" alt="Woodfired Brick-Oven Pizza Experience" />
      </div>
      <div class="room-details">
        <h3>Artisan Woodfired Pizza Tasting (Php 850)</h3>
        <p class="room-capacity">Serves 2 - 3 Guests</p>
        <ul class="room-features">
          <li>Choice of two handcrafted 12-inch pizzas baked in authentic woodfired brick ovens.</li>
          <li>Includes bottomless house-brewed iced tea and garlic herb dough knots.</li>
          <li>Available at waterfront pizzerias and casual dine-in beachfront venues.</li>
        </ul>
      </div>
    </article>

    <article class="room-card">
      <div class="room-media">
        <img src="{{ asset('image/restaurants/outdoor-restaurant-terrace.jpg') }}" alt="Seaside Sunset Dinner Experience" />
      </div>
      <div class="room-details">
        <h3>Waterfront Sunset Dinner Set (Php 1,950)</h3>
        <p class="room-capacity">3-Course Dinner for Two</p>
        <ul class="room-features">
          <li>Includes coastal seafood appetizer, grilled surf-and-turf main course, and dessert.</li>
          <li>Reserved prime waterfront terrace table during golden hour.</li>
          <li>Two complimentary glasses of house red or white wine included.</li>
        </ul>
      </div>
    </article>
  </section>
@endsection
