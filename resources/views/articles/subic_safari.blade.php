@extends('layouts.app')

@section('title', 'Subic Wildlife Safari | Subic Getaway')

@section('content')
  <h1 class="main-title">Subic Wildlife Safari</h1>
  <img
    src="{{ asset('image/places/peacock.jpg') }}"
    alt="A vibrant, magnificent peacock showing its colorful plumage in the lush tropical grounds of Subic Safari"
  />

  <p>
    Subic Wildlife Safari is a renowned eco-tourism sanctuary set amidst
    25 hectares of lush tropical forest in Subic Bay. Dedicated to animal
    conservation, ethical education, and immersive wilderness experiences,
    the sanctuary gives visitors a rare opportunity to encounter
    free-roaming wildlife, exotic birds, and majestic big cats in
    carefully preserved natural habitats.
  </p>

  <p>
    From the vibrant plumage of our resident peacocks roaming the gardens
    to exciting guided safari tram expeditions, Subic Safari offers an
    engaging and inspiring journey into nature. Expert wildlife caretakers
    lead educational presentations, providing guests of all ages with deep
    insights into biodiversity and tropical wildlife preservation.
  </p>

  <section>
    <h2 class="secondary-title">Safari Highlights &amp; Conservation</h2>

    <article>
      <h3>Exotic Aviary and Peafowl Garden</h3>
      <p>
        Stroll through our walk-through tropical aviary featuring
        iridescent peacocks, colorful lorikeets, hornbills, and macaws.
        Guests can participate in supervised bird feeding sessions and
        capture stunning close-up photographs surrounded by tropical
        foliage and natural water streams.
      </p>
    </article>

    <article>
      <h3>Forest Safari Tram Expedition</h3>
      <p>
        Climb aboard our heavy-duty, open-air safari trams for an
        adrenaline-filled venture through protected forest enclosures.
        Learn about animal tracking, jungle survival, and indigenous flora
        and fauna while observing wildlife in semi-wild expansive
        environments.
      </p>
    </article>
  </section>

  <section class="rooms-section">
    <h2 class="secondary-title">Safari Passes &amp; Tours</h2>

    <article class="room-card">
      <div class="room-media">
        <img src="{{ asset('image/places/peacock.jpg') }}" alt="Full Safari Access Pass with Aviary and Bird Feeding" />
      </div>
      <div class="room-details">
        <h3>Full Safari Adventure Pass (Php 795)</h3>
        <p class="room-capacity">Per Person / Day Tour</p>
        <ul class="room-features">
          <li>Access to all exhibits including the Aviary, Serpentarium, and Botanical Garden trail.</li>
          <li>Includes one guided 45-minute Forest Safari Tram ride with educational commentary.</li>
          <li>Free admission to the Animal Wonder Show and indigenous cultural presentation.</li>
        </ul>
      </div>
    </article>

    <article class="room-card">
      <div class="room-media">
        <img src="{{ asset('image/places/mountain-view-landscape.jpg') }}" alt="VIP Eco-Jungle Trek and Private Guide" />
      </div>
      <div class="room-details">
        <h3>VIP Eco-Jungle &amp; Conservation Trek (Php 1,650)</h3>
        <p class="room-capacity">Small Group / Up to 4 Persons</p>
        <ul class="room-features">
          <li>Private naturalist guide for an in-depth 2-hour wilderness trail and birdwatching trek.</li>
          <li>Exclusive behind-the-scenes animal nursery visit and interaction opportunity.</li>
          <li>Packed souvenir lunch and eco-friendly safari refillable water flask included.</li>
        </ul>
      </div>
    </article>
  </section>
@endsection

@section('default_destination', 'Subic Wildlife Safari')
