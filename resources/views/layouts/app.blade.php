<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subic Getaway | Home</title>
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
          <li><a href="">About Us</a></li>
          <li><a href="">Hotels & Restaurants</a></li>
          <li><a href="">Attractions</a></li>
          <li><a href="">News & Events</a></li>
          <li><a href="">Contact Us</a></li>
        </ul>
      </nav>
    </header>

    <div class="content-wrapper">
        <section>
            @include('home.hero')
        </section>

        <main>
            @yield('content') 
        </main>  

        <aside>
            @include('layouts.sidebar')
        </aside>
    </div>

    <footer class="site-footer">
        <div class="footer-container">
            <!-- top row: horizontal navigation -->
            <nav class="footer-nav">
                <ul>
                <li><a href="">About Us</a></li>
                <li><a href="">Hotels & Restaurants</a></li>
                <li><a href="">Attractions</a></li>
                <li><a href="">News & Events</a></li>
                <li><a href="">Contact Us</a></li>
                </ul>
            </nav>

            <hr class="footer-divider" />

            <!-- bottom row: contact info & socials -->
            <div class="footer-bottom">
                <div class="footer-info">
                <p class="copyright">
                    &copy; 2026 COMTEQ Computer & Business College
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
                    <a
                        href="https://www.facebook.com/"
                        target="_blank"
                        aria-label="Facebook"
                        ><img src="{{ asset('image/icons/facebook.svg') }}" alt=""
                    /></a>
                    </li>
                    <li>
                    <a
                        href="https://www.instagram.com/"
                        target="_blank"
                        aria-label="Instagram"
                        ><img src="{{ asset('image/icons/instagram.svg') }}" alt=""
                    /></a>
                    </li>
                    <li>
                    <a href="https://www.x.com/" target="_blank" aria-label="X"
                        ><img src="{{ asset('image/icons/twitter.svg') }}" alt=""
                    /></a>
                    </li>
                    <li>
                    <a
                        href="https://www.github.com/"
                        target="_blank"
                        aria-label="GitHub"
                        ><img src="{{ asset('image/icons/github.svg') }}" alt=""
                    /></a>
                    </li>
                    <li>
                    <a
                        href="https://www.linkedin.com/"
                        target="_blank"
                        aria-label="LinkedIn"
                        ><img src="{{ asset('image/icons/linkedin.svg') }}" alt=""
                    /></a>
                    </li>
                </ul>
                </div>
            </div>
            <p>
                Disclaimer: This is a fictitious website created to showcase a project
                for Web and Mobile Systems Technologies.
            </p>
        </div>
    </footer>
</body>
</html>