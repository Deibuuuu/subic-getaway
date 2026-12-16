@extends('layouts.app')

@section('title', 'Subic Getaway | Hotels')

@section('content')
  <section>
    <h1 class="main-title">Hotels in Subic Bay</h1>

    @forelse ($hotels as $hotel)
      <article class="spotlight-post">
        <div class="spotlight-grid">
          <div class="spotlight-left">
            <div class="spotlight-media">
              <img src="{{ $hotel->image_url }}" alt="{{ $hotel->name }}" />
            </div>

            <a
              href="{{ route('hotels.show', $hotel) }}"
              class="spotlight-btn"
              aria-label="Read more {{ $hotel->name }}"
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
            <h2 class="spotlight-title">{{ $hotel->name }}</h2>
            <p>{{ $hotel->description }}</p>
          </div>
        </div>
      </article>
    @empty
      <p>No hotels have been added yet.</p>
    @endforelse
  </section>
@endsection

@section('sidebar')
  @include('layouts.sidebar')
@endsection
