@extends('layouts.app')

@section('content')
    <section>
        <!-- article 1 -->
        <article class="spotlight-post">
            <h2 class="spotlight-title">Must-See Places in Subic</h2>
            <div class="spotlight-grid">
                <div class="spotlight-left">
                <div class="spotlight-media">
                    <img
                    src={{ asset("image/places/historic-cathedral-architecture.jpg") }}
                    alt="An Old Cathedral in Subic"
                    />
                </div>
                <a
                    href="attractions.html"
                    class="spotlight-btn"
                    aria-label="Read more about attractions"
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

        <!-- article 2 -->
        <article class="spotlight-post">
            <h2 class="spotlight-title">Where to Eat When You're in Subic</h2>
            <div class="spotlight-grid">
                <div class="spotlight-left">
                <div class="spotlight-media">
                    <img
                    src={{ asset("image/places/freshly-baked-pizza.jpg") }}
                    alt="Pizza Parlour in Subic"
                    />
                </div>
                <a
                    href="hotels_restaurants.html"
                    class="spotlight-btn"
                    aria-label="Read more about hotels and restaurants"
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

        <a href="news_events.html" class="full-width-btn"
        ><span>Read More Articles...</span></a
        >
    </section>

    <!-- testimonials section -->
    <section class="testimonials-section">
        <h2 class="testimonials-heading">WHAT PEOPLE SAY ABOUT US</h2>

        <div class="testimonials-grid">
        <!-- testimonial card 1 -->
        <article class="testimonial-card">
            <div class="card-header">
            <div class="quote-icon" aria-hidden="true">
                <img src={{ asset("image/icons/quote.svg") }} alt="Icon of Quote" />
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

        <!-- testimonial card 2 -->
        <article class="testimonial-card">
            <div class="card-header">
            <div class="quote-icon" aria-hidden="true">
                <img src={{ asset("image/icons/quote.svg") }} alt="Icon of Quote" />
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

        <a href="read_more_section/testimonials.html" class="full-width-btn"
        ><span>Read More Testimonials...</span></a
        >
    </section>
@endsection
