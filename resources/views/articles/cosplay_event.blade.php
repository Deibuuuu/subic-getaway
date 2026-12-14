@extends('layouts.app')

@section('title', 'Subic Bay Comic & Cosplay Festival | Subic Getaway')

@section('content')
  <h1 class="main-title">Subic Bay Comic &amp; Cosplay Festival</h1>
  <img
    src="{{ asset('image/places/cosplay-event-spider-man.jpg') }}"
    alt="A costumed Spider-Man cosplayer posing dynamically during the annual Comic and Cosplay Festival at Harbor Point Ayala in Subic"
  />

  <p>
    The Subic Bay Comic &amp; Cosplay Festival is one of the most anticipated pop-culture
    and youth entertainment gatherings in Central Luzon. Hosted annually at the Harbor
    Point Ayala Activity Center, the multi-day convention gathers thousands of passionate
    anime enthusiasts, comic book creators, tabletop gamers, and elite cosplayers from
    all across the Philippines.
  </p>

  <p>
    Featuring electrifying costume runway competitions, celebrity cosplayer guest panels,
    interactive photo booths, and an expansive artist alley packed with rare collectibles
    and handcrafted merchandise, the festival turns Subic Bay into a vibrant haven of
    imagination and creative self-expression.
  </p>

  <section>
    <h2 class="secondary-title">Festival Activities &amp; Highlights</h2>

    <article>
      <h3>National Cosplay Championship &amp; Runway</h3>
      <p>
        Witness extraordinary craftsmanship and theatrical stage performances as
        contestants compete in individual and group cosplay divisions for substantial
        cash prizes, international convention sponsorships, and trophy honors.
      </p>
    </article>

    <article>
      <h3>Artist Alley, Collectibles &amp; Gaming Arena</h3>
      <p>
        Browse dozens of independent artist tables featuring original illustrations,
        enamel pins, indie comics, and scale figurines. Gamers can join open console
        tournaments, trading card showdowns, and immersive tabletop roleplaying games.
      </p>
    </article>
  </section>

  <section class="rooms-section">
    <h2 class="secondary-title">Convention Ticket Passes</h2>

    <article class="room-card">
      <div class="room-media">
        <img src="{{ asset('image/places/cosplay-event-spider-man.jpg') }}" alt="General Admission Festival Day Pass" />
      </div>
      <div class="room-details">
        <h3>General Admission Day Pass (Php 350)</h3>
        <p class="room-capacity">Per Attendee / Full Day Access</p>
        <ul class="room-features">
          <li>Full access to the convention floor, main stage shows, and artist alley.</li>
          <li>Entry into all spectator contests, sponsor raffles, and gaming arena free-play.</li>
          <li>Official commemorative event badge and festival schedule flyer.</li>
        </ul>
      </div>
    </article>

    <article class="room-card">
      <div class="room-media">
        <img src="{{ asset('image/places/cosplay-event-spider-man.jpg') }}" alt="VIP Meet-and-Greet Pass" />
      </div>
      <div class="room-details">
        <h3>VIP Meet-and-Greet Cosplay Pass (Php 950)</h3>
        <p class="room-capacity">Exclusive Access / Limited Quantity</p>
        <ul class="room-features">
          <li>Priority express queue access at main entrance and reserved stage front seating.</li>
          <li>Guaranteed autograph and 1-on-1 studio photo session with headlining guest judges.</li>
          <li>Exclusive convention swag bag including collectible lanyard and print poster.</li>
        </ul>
      </div>
    </article>
  </section>
@endsection

@section('default_destination', 'Subic Bay Comic & Cosplay Festival')
