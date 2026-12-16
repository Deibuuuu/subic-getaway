@extends('layouts.app')

@section('title', 'Subic Getaway | Hotels & Restaurants')

@section('content')
  <section>
    <h1 class="main-title">Hotels &amp; Restaurants in Subic</h1>

    @forelse ($hotels as $hotel)
      <article class="spotlight-post">
        <div class="spotlight-grid">
          <div class="spotlight-left">
            <div class="spotlight-media">
              <img src="{{ $hotel->image_url }}" alt="{{ $hotel->name }}" />
            </div>

            <a
              href="{{ route('hotels.show', $hotel) }}"
              class="spotlight-btn"
              aria-label="Read more {{ $hotel->name }}"
            >
              <span class="circle" aria-hidden="true">
                <svg
                  class="icon arrow"
                  viewBox="0 0 24 24"
                  width="24"
                  height="24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                >
                  <path
                    d="M5 12h14M12 5l7 7-7 7"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  />
                </svg>
              </span>
              <span class="button-text">Read More</span>
            </a>
          </div>
          <div class="spotlight-body">
            <h2 class="spotlight-title">{{ $hotel->name }}</h2>
            <p>{{ $hotel->description }}</p>
          </div>
        </div>
      </article>
    @empty
      <p>No hotels available right now.</p>
    @endforelse

    <article class="spotlight-post">
      <div class="spotlight-grid">
        <div class="spotlight-left">
          <div class="spotlight-media">
            <img
              src="{{ asset('image/restaurants/outdoor-restaurant-terrace.jpg') }}"
              alt="A beautiful al fresco ambience of Bay View Bites"
            />
          </div>

          <a
            href="{{ route('articles.bay_view_bites') }}"
            class="spotlight-btn"
            aria-label="Read more Bay View Bites"
          >
            <span class="circle" aria-hidden="true">
              <svg
                class="icon arrow"
                viewBox="0 0 24 24"
                width="24"
                height="24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
              >
                <path
                  d="M5 12h14M12 5l7 7-7 7"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                />
              </svg>
            </span>
            <span class="button-text">Read More</span>
          </a>
        </div>
        <div class="spotlight-body">
          <h2 class="spotlight-title">Bay View Bites</h2>
          <p>
            Perched right on the water's edge, Bay View Bites is Subic's
            premier alfresco waterfront dining destination. Combining
            panoramic harbor vistas with a relaxed seaside vibe, diners
            can listen to the gentle lap of ocean waves while savoring our
            signature seafood platters caught fresh daily by local
            Zambales fishermen.
          </p>
          <p>
            From crisp woodfired sourdough artisan pizzas and sizzling
            garlic prawns to hand-crafted tropical fruit mocktails, every
            dish celebrates vibrant coastal flavors. Bay View Bites is the
            quintessential spot for sunset dinners, lively weekend family
            gatherings, and romantic starlit evenings by the bay.
          </p>
        </div>
      </div>
    </article>

    <article class="spotlight-post">
      <div class="spotlight-grid">
        <div class="spotlight-left">
          <div class="spotlight-media">
            <img
              src="{{ asset('image/restaurants/analogicus-cafe.jpg') }}"
              alt="A beautiful al fresco ambience of Analogicus Cafe"
            />
          </div>

          <a
            href="{{ route('articles.analogicus_cafe') }}"
            class="spotlight-btn"
            aria-label="Read more Analogicus Cafe"
          >
            <span class="circle" aria-hidden="true">
              <svg
                class="icon arrow"
                viewBox="0 0 24 24"
                width="24"
                height="24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
              >
                <path
                  d="M5 12h14M12 5l7 7-7 7"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                />
              </svg>
            </span>
            <span class="button-text">Read More</span>
          </a>
        </div>
        <div class="spotlight-body">
          <h2 class="spotlight-title">Analogicus Cafe</h2>
          <p>
            Analogicus Cafe is a haven for specialty coffee enthusiasts
            and remote professionals seeking tranquility in Subic Bay.
            Renowned for its third-wave brewing standards, the cafe serves
            ethically sourced single-origin pour-overs, velvety espresso
            lattes, and artisanal herbal infusions prepared with
            meticulous craftsmanship.
          </p>
          <p>
            Complement your favorite brew with fresh golden French butter
            croissants, homemade sourdough sandwiches, and delicate fruit
            tarts baked daily in-house. Featuring warm timber furnishings,
            natural greenery, and high-speed Wi-Fi, it provides the ideal
            ambient backdrop for quiet reading, study sessions, or
            catching up with friends.
          </p>
        </div>
      </div>
    </article>
  </section>
@endsection

@section('sidebar')
  @include('layouts.sidebar')
@endsection