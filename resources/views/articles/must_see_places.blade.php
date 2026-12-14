@extends('layouts.app')

@section('title', 'Must-See Places in Subic | Subic Getaway')

@section('content')
  <h1 class="main-title">Must-See Places in Subic</h1>
  <img
    src="{{ asset('image/places/historic-cathedral-architecture.jpg') }}"
    alt="Historic cathedral and picturesque travel landmarks across Subic Bay"
  />

  <p>
    Subic Bay is a treasure trove of scenic natural wonders, rich
    historical heritage, and contemporary adventure spots. Whether you are
    traveling for a quick weekend road trip from Manila or an extended
    tropical vacation, the coastal paradise of Zambales offers an
    astonishing diversity of sights that satisfy both adventurous spirits
    and heritage enthusiasts.
  </p>

  <p>
    From the soaring views atop coastal ridges to the centuries-old stone
    churches and waterfront amusement boardwalks, every corner of Subic
    tells a vibrant story. In this curated travel feature, we highlight
    the essential bucket-list attractions that you simply cannot afford to
    miss on your next visit.
  </p>

  <section>
    <h2 class="secondary-title">Travel Highlights &amp; Itinerary Guide</h2>

    <article>
      <h3>Coastal Heritage &amp; Spanish Colonial Architecture</h3>
      <p>
        Begin your exploration by connecting with Subic's maritime roots.
        Discover the historic Spanish Gate, explore centuries-old
        cathedral structures, and walk along tree-lined boulevards where
        historic brick storehouses meet the sparkling blue waters of the
        bay.
      </p>
    </article>

    <article>
      <h3>Sunset Shorelines and Mountain Ridges</h3>
      <p>
        As late afternoon approaches, take an easy scenic drive up to the
        mountain viewpoints overlooking the Freeport zone. Conclude your
        day along the beach, where traditional wooden outrigger boats rest
        quietly beneath pastel purple and gold sunsets.
      </p>
    </article>
  </section>

  <section class="rooms-section">
    <h2 class="secondary-title">Recommended Tour Packages</h2>

    <article class="room-card">
      <div class="room-media">
        <img src="{{ asset('image/places/mountain-view-landscape.jpg') }}" alt="Panoramic Mountain Landscape Viewpoint in Subic" />
      </div>
      <div class="room-details">
        <h3>Subic Panoramic Scenic Tour (Php 1,500)</h3>
        <p class="room-capacity">Full Day / Includes Transport &amp; Guide</p>
        <ul class="room-features">
          <li>Roundtrip comfortable air-conditioned van service across top viewpoints and historic sites.</li>
          <li>Stops at Paradise Amusements, Subic Cathedral, and mountain lookout points.</li>
          <li>Local souvenir snacks and bottled mineral water provided throughout the day.</li>
        </ul>
      </div>
    </article>

    <article class="room-card">
      <div class="room-media">
        <img src="{{ asset('image/places/sunset-beach-outrigger-boat.jpg') }}" alt="Sunset Beach Coastal Boat Cruise" />
      </div>
      <div class="room-details">
        <h3>Sunset Bay Coastal Cruise (Php 2,200)</h3>
        <p class="room-capacity">Private Outrigger Boat / Up to 6 Persons</p>
        <ul class="room-features">
          <li>Relaxing 90-minute evening motorized boat cruise around the scenic coves of Subic Bay.</li>
          <li>Unbeatable vantage points for sunset photography away from crowded beach shores.</li>
          <li>Life vests, safety gear, and licensed coastal boat captain provided.</li>
        </ul>
      </div>
    </article>
  </section>
@endsection
