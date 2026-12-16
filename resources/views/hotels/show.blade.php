@extends('layouts.app')

@section('title', 'Subic Getaway | ' . $hotel->name)

@section('content')
  <h1 class="main-title">{{ $hotel->name }}</h1>
  <img src="{{ $hotel->image_url }}" alt="{{ $hotel->name }}" />

  <p>{{ $hotel->description }}</p>

  <section class="features-section">
    <h2 class="secondary-title">Features and Amenities</h2>

    @forelse ($hotel->features as $feature)
      <article>
        @if ($feature->image_url)
          <img src="{{ $feature->image_url }}" alt="{{ $feature->title }}" />
        @endif
        <h3>{{ $feature->title }}</h3>
        <p>{{ $feature->description }}</p>
      </article>
    @empty
      <p>No features or amenities listed for this hotel yet.</p>
    @endforelse
  </section>

  <section class="rooms-section">
    <h2 class="secondary-title">Rooms</h2>

    @forelse ($hotel->rooms as $room)
      <article class="room-card">
        <div class="room-media">
          <img src="{{ $room->image_url }}" alt="{{ $room->name }}" />
        </div>

        <div class="room-details">
          <h3>{{ $room->name }} (Php {{ number_format((float) $room->price, 2) }})</h3>
          <p class="room-description">{{ $room->description }}</p>
        </div>
      </article>
    @empty
      <p>No rooms listed for this hotel yet.</p>
    @endforelse
  </section>
@endsection

@section('default_destination', $hotel->name)

@section('sidebar')
  @include('layouts.sidebar')
@endsection