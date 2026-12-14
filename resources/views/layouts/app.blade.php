<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Subic Getaway')</title>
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
          <li><a href="#">Hotels &amp; Restaurants</a></li>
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
    @yield('hero')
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
            <li><a href="#">Hotels &amp; Restaurants</a></li>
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
