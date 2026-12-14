@extends('layouts.app')

@section('title', 'Home | Subic Getaway')

@section('hero')
    <div class="carousel-bg">
        <img
            src="{{ asset('image/hotels/beach-resort-swimming-pool.jpg') }}"
            alt="Beach resort swimming pool"
            class="bg-img"
        />
    </div>

    <div class="hero-container">
        <div class="info-area">
            <p class="subtitle">PHILIPPINES</p>
            <h1 class="title">WELCOME TO<br />SUBIC</h1>
            <p class="description">
            Experience beautiful pool resorts, stunning mountain landscapes, and
            unforgettable sunsets on the shoreline.
            </p>
        </div>

        <div class="slider-area">
            <ul class="cards-wrapper">
            <li class="card">
                <img
                src="{{ asset('image/places/mountain-view-landscape.jpg') }}"
                alt="Mountain Landscape"
                class="card-img"
                />
                <div class="card-content">
                <p class="card-subtitle">Top view</p>
                <h2 class="card-title">MOUNTAIN<br />LANDSCAPE</h2>
                </div>
            </li>
            <li class="card">
                <img
                src="{{ asset('image/places/sunset-beach-outrigger-boat.jpg') }}"
                alt="Sunset Beach"
                class="card-img"
                />
                <div class="card-content">
                <p class="card-subtitle">Shoreline</p>
                <h2 class="card-title">SUNSET<br />BEACH</h2>
                </div>
            </li>
            <li class="card">
                <img
                src="{{ asset('image/hotels/copacabana-palace-hotel.jpg') }}"
                alt="Hotel Copacabana"
                class="card-img"
                />
                <div class="card-content">
                <p class="card-subtitle">Places</p>
                <h2 class="card-title">HOTEL</h2>
                </div>
            </li>
            </ul>

            <div class="controls">
            <div class="arrows">
                <button type="button" aria-label="Previous Slide" class="arrow-btn">
                <img
                    src="{{ asset('image/icons/arrow-left.svg') }}"
                    alt="Previous Slide"
                    aria-hidden="true"
                />
                </button>
                <button type="button" aria-label="Next Slide" class="arrow-btn">
                <img
                    src="{{ asset('image/icons/arrow-right.svg') }}"
                    alt="Next Slide"
                    aria-hidden="true"
                />
                </button>
            </div>
            </div>
        </div>
    </div>
@endsection

@section('content')
  <section>
    <article class="spotlight-post">
      <h2 class="spotlight-title">Must-See Places in Subic</h2>
      <div class="spotlight-grid">
        <div class="spotlight-left">
          <div class="spotlight-media">
            <img
              src="{{ asset('image/places/historic-cathedral-architecture.jpg') }}"
              alt="An Old Cathedral in Subic"
            />
          </div>
          <a
            href="{"
            class="spotlight-btn"
            aria-label="Read more about attractions"
          >
            <span class="circle" aria-hidden="true">
              <svg class="icon arrow" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M5 12h14M12 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </span>
            <span class="button-text">Read More</span>
          </a>
        </div>
        <div class="spotlight-body">
          <p>
            Discover the breathtaking natural beauty and rich cultural
            landmarks that make Subic Bay a premier travel getaway in
            Central Luzon. From historic Spanish colonial architecture and
            majestic coastal lighthouses to thrilling eco-safaris and
            seaside amusement parks, an unforgettable journey awaits every
            traveler.
          </p>
          <p>
            Whether seeking peaceful coastal retreats, scenic mountain
            viewpoints, or immersive wildlife encounters, Subic Bay offers
            a diverse tapestry of attractions suitable for weekend family
            vacations, couples' escapes, and solo adventurers alike.
          </p>
        </div>
      </div>
    </article>

    <article class="spotlight-post">
      <h2 class="spotlight-title">Where to Eat When You're in Subic</h2>
      <div class="spotlight-grid">
        <div class="spotlight-left">
          <div class="spotlight-media">
            <img
              src="{{ asset('image/places/freshly-baked-pizza.jpg') }}"
              alt="Pizza Parlour in Subic"
            />
          </div>
          <a
            href=""
            class="spotlight-btn"
            aria-label="Read more about hotels and restaurants"
          >
            <span class="circle" aria-hidden="true">
              <svg class="icon arrow" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M5 12h14M12 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </span>
            <span class="button-text">Read More</span>
          </a>
        </div>
        <div class="spotlight-body">
          <p>
            Indulge your palate in Subic Bay's thriving culinary scene,
            where fresh ocean harvests meet diverse international
            gastronomy. Experience waterfront dining along scenic
            promenades, savor crisp artisan woodfired pizzas, and feast on
            succulent seafood platters accompanied by cool sea breezes.
          </p>
          <p>
            From hidden specialty third-wave cafes serving freshly baked
            French croissants to authentic regional dining spots, explore
            our hand-picked selection of top dining destinations
            guaranteed to satisfy every craving.
          </p>
        </div>
      </div>
    </article>

    <a href="" class="full-width-btn"
      ><span>Read More Articles...</span></a
    >
  </section>

  <section class="testimonials-section">
    <h2 class="testimonials-heading">WHAT PEOPLE SAY ABOUT US</h2>

    <div class="testimonials-grid">
      <article class="testimonial-card">
        <div class="card-header">
          <div class="quote-icon" aria-hidden="true">
            <img src="{{ asset('image/icons/quote.svg') }}" alt="Icon of Quote" />
          </div>
        </div>

        <blockquote class="testimonial-text">
          "Subic is so beautiful and Subic Getaway has been so helpful."
        </blockquote>

        <footer class="testimonial-footer">
          <div class="author-info">
            <cite class="author-name">Maritess Shen</cite>
            <span class="author-meta">32 &bull; California, USA</span>
          </div>
        </footer>
      </article>

      <article class="testimonial-card">
        <div class="card-header">
          <div class="quote-icon" aria-hidden="true">
            <img src="{{ asset('image/icons/quote.svg') }}" alt="Icon of Quote" />
          </div>
        </div>

        <blockquote class="testimonial-text">
          "Subic Getaway removed all the stress of organizing our vacation
          so that we could focus on just enjoying ourselves."
        </blockquote>

        <footer class="testimonial-footer">
          <div class="author-info">
            <cite class="author-name">Karen Smith</cite>
            <span class="author-meta">22 &bull; New York, USA</span>
          </div>
        </footer>
      </article>
    </div>

    <a href="" class="full-width-btn"
      ><span>Read More Testimonials...</span></a
    >
  </section>
@endsection

@section('sidebar')
  <div class="booking-card">
            <div class="booking-header">
              <h2>REQUEST BOOKING</h2>
              <span class="header-tagline">Plan Your Tropical Escape</span>
            </div>
            <form action="#" method="POST" class="booking-form">
              @csrf
              <div class="form-field">
                <label for="sidebar-name">Your Name</label>
                <input
                  type="text"
                  id="sidebar-name"
                  placeholder="Juan dela Cruz"
                  name="guest_name"
                  value="{{ old('guest_name') }}"
                  required
                />
              </div>

              <div class="form-field">
                <label for="sidebar-destination">Destination / Hotel</label>
                <input
                  type="text"
                  id="sidebar-destination"
                  placeholder="Subic Bay, Zambales"
                  name="desired_destination"
                  value="{{ old('desired_destination', trim($__env->yieldContent('default_destination'))) }}"
                  required
                />
              </div>

              <div class="form-field">
                <label for="sidebar-arrival">Date of Arrival</label>
                <input
                  type="date"
                  id="sidebar-arrival"
                  name="date_of_arrival"
                  value="{{ old('date_of_arrival') }}"
                  required
                />
              </div>

              <div class="form-field">
                <label for="sidebar-departure">Date of Departure</label>
                <input
                  type="date"
                  id="sidebar-departure"
                  name="date_of_return"
                  value="{{ old('date_of_return') }}"
                  required
                />
              </div>

              <div class="person-group">
                <span class="group-label">No of Persons:</span>
                <div class="inline-inputs">
                  <div class="form-field">
                    <label for="sidebar-adults">Adults</label>
                    <input
                      type="number"
                      id="sidebar-adults"
                      placeholder="Adults"
                      min="1"
                      name="adults_count"
                      value="{{ old('adults_count', 1) }}"
                      required
                    />
                  </div>
                  <div class="form-field">
                    <label for="sidebar-children">Children</label>
                    <input
                      type="number"
                      id="sidebar-children"
                      placeholder="Children"
                      min="0"
                      name="children_count"
                      value="{{ old('children_count', 0) }}"
                    />
                  </div>
                </div>
              </div>

              <div class="form-field">
                <label for="sidebar-contact">Contact Number</label>
                <input
                  type="tel"
                  id="sidebar-contact"
                  placeholder="(+63) 911 234 5678"
                  name="telephone"
                  value="{{ old('telephone') }}"
                  required
                />
              </div>

              <div class="form-field">
                <label for="sidebar-email">Email Address</label>
                <input
                  type="email"
                  id="sidebar-email"
                  placeholder="name@example.com"
                  name="email"
                  value="{{ old('email') }}"
                  required
                />
              </div>

              <div class="form-field">
                <label for="sidebar-pref-contact">Preferred Contact</label>
                <select id="sidebar-pref-contact" name="preferred_contact" required>
                  <option value="Email Address" {{ old('preferred_contact', 'Email Address') === 'Email Address' ? 'selected' : '' }}>Email Address</option>
                  <option value="Phone Call" {{ old('preferred_contact') === 'Phone Call' ? 'selected' : '' }}>Phone Call</option>
                </select>
              </div>

              <button type="submit" class="submit-btn">Request Booking</button>
            </form>
          </div>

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
@endsection
