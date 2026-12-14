@extends('layouts.app')

@section('title', 'Historic Subic Cathedral | Subic Getaway')

@section('content')
  <h1 class="main-title">Historic Subic Cathedral</h1>
  <img
    src="{{ asset('image/places/historic-cathedral-architecture.jpg') }}"
    alt="Majestic stone facade and Gothic-inspired bell towers of the historic cathedral in Subic"
  />

  <p>
    Standing with quiet grandeur amid ancient acacia trees, the Historic
    Subic Cathedral is one of the region's most treasured architectural
    and cultural landmarks. With roots reaching back to the early colonial
    era, the cathedral represents the deep spiritual heritage, resilience,
    and artistic craftsmanship of Zambales.
  </p>

  <p>
    Visitors are captivated by its weathered coral stone walls, towering
    Gothic archways, and vibrant stained-glass windows that cast
    jewel-toned light across the sanctuary. Beyond its active religious
    services, the cathedral grounds feature peaceful prayer gardens, an
    outdoor courtyard, and a dedicated heritage museum chronicling the
    history of Subic Bay.
  </p>

  <section>
    <h2 class="secondary-title">Heritage Features &amp; Architecture</h2>

    <article>
      <h3>Spanish Colonial Stone Facade and Bell Tower</h3>
      <p>
        Constructed using traditional lime mortar and hand-chiseled river
        stone, the cathedral's facade has withstood centuries of coastal
        typhoons and historical epochs. The historic belfry houses
        original brass bells cast during the late 19th century, which
        still toll across the bay each evening.
      </p>
    </article>

    <article>
      <h3>Sanctuary Courtyard and Heritage Museum</h3>
      <p>
        Explore the cloistered gardens and visit the adjoining parish
        museum showcasing sacred artifacts, antique woodcarvings,
        historical photographs, and archival documents charting the
        evolution of Subic's maritime communities.
      </p>
    </article>
  </section>

  <section class="rooms-section">
    <h2 class="secondary-title">Guided Tours &amp; Pilgrimages</h2>

    <article class="room-card">
      <div class="room-media">
        <img src="{{ asset('image/places/historic-cathedral-architecture.jpg') }}" alt="Historic Cathedral Guided Heritage Walking Tour" />
      </div>
      <div class="room-details">
        <h3>Heritage Guided Walking Tour (Php 350)</h3>
        <p class="room-capacity">Per Person / 90-Minute Tour</p>
        <ul class="room-features">
          <li>Expert local historian guide walking through the cathedral sanctuary, belfry museum, and ancient courtyard.</li>
          <li>Includes commemorative historic booklet and access to the parish archives.</li>
          <li>All proceeds directly support ongoing structural preservation and community heritage outreach.</li>
        </ul>
      </div>
    </article>

    <article class="room-card">
      <div class="room-media">
        <img src="{{ asset('image/places/mountain-view-landscape.jpg') }}" alt="Subic Coastal Pilgrimage and Cultural Tour" />
      </div>
      <div class="room-details">
        <h3>Subic Cultural &amp; Pilgrimage Circuit (Php 950)</h3>
        <p class="room-capacity">Half-Day Tour / Group of 2 - 4</p>
        <ul class="room-features">
          <li>Comprehensive half-day historical tour connecting the cathedral, the historic Spanish Gate, and scenic coastal viewpoints.</li>
          <li>Includes air-conditioned coaster transfers and light traditional Filipino merienda.</li>
          <li>Flexible morning and afternoon departures with hotel pickup available.</li>
        </ul>
      </div>
    </article>
  </section>
@endsection

@section('default_destination', 'Historic Subic Cathedral')
