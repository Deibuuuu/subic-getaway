@extends('layouts.app')

@section('title', 'Subic Getaway | About Us')
@section('main_class', 'about-page')

@section('content')
  <article>
    <h1 class="main-title">About Us</h1>
    <div class="about-page-img">
      <img
        src="{{ asset('image/hotels/hotel-receptionists.jpg') }}"
        alt="Subic Bay Venezia Hotel Reception"
      />
    </div>

    <p>
      Welcome to Subic Getaway, your premier travel companion and digital
      guide to exploring the wonders of Subic Bay Freeport Zone and
      Zambales. We are dedicated to showcasing the region's finest luxury
      resorts, picturesque eco-attractions, thrilling theme parks, and
      vibrant culinary establishments. Whether you are visiting for a
      weekend leisure retreat, an executive business conference, or an
      adventurous family getaway, our curated portal connects you with
      unforgettable experiences across the bay.
    </p>

    <p>
      Our mission is rooted in celebrating world-class Filipino
      hospitality while promoting sustainable eco-tourism and cultural
      preservation. Through close partnerships with certified local
      hospitality providers, eco-parks, and heritage foundations, Subic
      Getaway ensures travelers enjoy seamless booking assistance,
      comprehensive travel insights, and an authentic immersion into the
      unique charm of Zambales.
    </p>

    <section>
      <h2 class="secondary-title">Brief History</h2>
      <p>
        Subic Bay's storied past began in 1884 when King Alfonso XII of
        Spain decreed the harbor as a strategic naval port, prized for its
        deep, protected waters and surrounding mountain ranges. Following
        the Spanish-American War in 1898, the United States developed the
        site into one of the largest naval facilities in the Pacific,
        shaping the maritime character, town infrastructure, and
        cross-cultural heritage of the Olongapo and Zambales coastal
        corridor for nearly a century.
      </p>

      <p>
        Following the historic departure of the naval base in November
        1992, the region faced an unprecedented turning point. Under the
        visionary leadership of Mayor Richard Gordon and an inspiring
        coalition of over 8,000 dedicated local volunteers, the former
        military post was peacefully protected, preserved, and converted
        into the Subic Bay Freeport Zone—the Philippines' pioneering and
        most successful special economic and freeport zone.
      </p>

      <p>
        Over the subsequent decades, the Freeport flourished into a
        vibrant hub of eco-tourism, maritime recreation, and international
        commerce. Former military barracks and command centers were
        thoughtfully repurposed into boutique hotels, duty-free shopping
        centers, and creative craft studios, while the surrounding
        pristine primary rainforests and coral reefs were placed under
        strict ecological protection to sustain endemic wildlife including
        fruit bats, sea turtles, and tropical bird species.
      </p>

      <p>
        Today, Subic Bay represents a harmonious synthesis of historical
        significance, modern luxury, and ecological stewardship. Subic
        Getaway was founded by enthusiastic advocates of Zambales tourism
        to chronicle this inspiring ongoing journey, welcoming domestic
        and international travelers to discover the natural beauty, rich
        heritage, and enduring warmth that make Subic Bay truly
        extraordinary.
      </p>
    </section>
  </article>
@endsection
