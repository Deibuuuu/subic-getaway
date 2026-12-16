<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Subic Getaway')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="{{ asset('css/global.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/hero_section.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/homepage.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/about_us.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/hotel_restaurants.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/attractions.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/news_events.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/contact_us.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/read_more.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/alerts_and_hotel_details.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}" />
  </head>
  <body>
    <header class="site-header">
      <div class="logo">
        <a href="{{ route('home') }}"
          ><img
            src="{{ asset('image/branding/subic-getaway-logo.svg') }}"
            alt="A mountain with a sun behind it and the text 'Subic Getaway' logo"
        /></a>
      </div>

      <nav class="nav-main">
        <ul>
          <li><a href="{{ route('about') }}">About Us</a></li>
          <li><a href="{{ route('hotels-restaurants') }}">Hotels &amp; Restaurants</a></li>
          <li><a href="{{ route('attractions') }}">Attractions</a></li>
          <li><a href="{{ route('news-events') }}">News &amp; Events</a></li>
          <li><a href="{{ route('contact') }}">Contact Us</a></li>
        </ul>
      </nav>
    </header>

    <section
      class="hero-carousel"
      aria-roledescription="carousel"
      aria-label="Featured Image Slider"
    >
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
      @show
    </section>
  

    <div class="content-wrapper">
        <main id="main-content" class="main-content @yield('main_class')">
            @session('booking_success')
            <div class="alert-banner alert-success" role="status">
                <strong>Booking Submitted:</strong> {{ session('booking_success') }}
            </div>
            @endsession

            @if ($errors->any())
            <div class="alert-banner alert-error" role="alert">
                <strong>Please fix the following issues:</strong>
                <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
                </ul>
            </div>
            @endif

            @yield('content')
        </main>

        <aside class="sidebar">       
            @yield('sidebar')
        </aside>
    </div>

    <footer class="site-footer">
      <div class="footer-container">
        <nav class="footer-nav">
          <ul>
            <li><a href="{{ route('about') }}">About Us</a></li>
            <li><a href="{{ route('hotels-restaurants') }}">Hotels &amp; Restaurants</a></li>
            <li><a href="{{ route('attractions') }}">Attractions</a></li>
            <li><a href="{{ route('news-events') }}">News &amp; Events</a></li>
            <li><a href="{{ route('contact') }}">Contact Us</a></li>
          </ul>
        </nav>

        <hr class="footer-divider" />

        <div class="footer-bottom">
          <div class="footer-info">
            <p class="copyright">
              &copy; {{ date('Y') }} COMTEQ Computer &amp; Business College
            </p>

            <div class="contact-group">
              <div class="contact-item">
                <img
                  src="{{ asset('image/icons/baseline-email.svg') }}"
                  alt=""
                  aria-hidden="true"
                />
                <a href="mailto:customer_service@subicgetaway.com"
                  >customer_service@subicgetaway.com</a
                >
              </div>

              <span class="separator">|</span>

              <div class="contact-item">
                <img
                  src="{{ asset('image/icons/baseline-phone.svg') }}"
                  alt=""
                  aria-hidden="true"
                />
                <a href="tel:+639112345123">(+63) 911 234 5123</a>
                <span>/</span>
                <a href="tel:2523335">252 - 3335</a>
              </div>

              <span class="separator">|</span>

              <div class="contact-item">
                <img
                  src="{{ asset('image/icons/account.svg') }}"
                  alt=""
                  aria-hidden="true"
                />
                <a href="{{ route('admin.index') }}">Admin Access</a>
              </div>
            </div>
          </div>

          <div class="footer-socials">
            <span class="social-heading">FOLLOW US ON:</span>
            <ul class="social-icons">
              <li>
                <a href="https://www.facebook.com/" target="_blank" aria-label="Facebook"
                  ><img src="{{ asset('image/icons/facebook.svg') }}" alt=""
                /></a>
              </li>
              <li>
                <a href="https://www.instagram.com/" target="_blank" aria-label="Instagram"
                  ><img src="{{ asset('image/icons/instagram.svg') }}" alt=""
                /></a>
              </li>
              <li>
                <a href="https://www.x.com/" target="_blank" aria-label="X"
                  ><img src="{{ asset('image/icons/twitter.svg') }}" alt=""
                /></a>
              </li>
              <li>
                <a href="https://www.github.com/" target="_blank" aria-label="GitHub"
                  ><img src="{{ asset('image/icons/github.svg') }}" alt=""
                /></a>
              </li>
              <li>
                <a href="https://www.linkedin.com/" target="_blank" aria-label="LinkedIn"
                  ><img src="{{ asset('image/icons/linkedin.svg') }}" alt=""
                /></a>
              </li>
            </ul>
          </div>
        </div>

        <p class="footer-disclaimer">
          Disclaimer: This website is for educational purposes only. Most or all
          content is fictional and should not be used for travel planning, bookings,
          or payments.
        </p>
      </div>
    </footer>
  </body>
</html>
