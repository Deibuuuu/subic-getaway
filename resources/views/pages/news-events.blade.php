@extends('layouts.app')

@section('title', 'Subic Getaway | News & Events')

@section('content')
  <section>
    <h1 class="main-title">News and Events</h1>

    <article class="spotlight-post">
      <div class="spotlight-grid">
        <div class="spotlight-left">
          <div class="spotlight-media">
            <img
              src="{{ asset('image/places/historic-cathedral-architecture.jpg') }}"
              alt="An Old Cathedral in Subic"
            />
          </div>
          <a
            href="{{ route('articles.must_see_places') }}"
            class="spotlight-btn"
            aria-label="Read more Must-See Places in Subic"
          >
            <span class="circle" aria-hidden="true">
              <svg class="icon arrow" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M5 12h14M12 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </span>
            <span class="button-text">Read More</span>
          </a>
        </div>

        <div class="spotlight-body">
          <h2 class="spotlight-title">Must-See Places in Subic</h2>
          <p>
            Subic Bay is a treasure trove of scenic nature, historic
            colonial architecture, and exhilarating eco-adventures waiting
            to be explored. From the historic Spanish Gate and maritime
            coastal lighthouses to pristine rainforest preserves, every
            corner of the Freeport Zone reveals a unique story of culture
            and natural wonder.
          </p>
          <p>
            Whether you are planning a relaxing family weekend, an
            immersive photography expedition, or an eco-safari trek into
            the jungle, our curated travel guide showcases the must-visit
            highlights that make Subic Bay one of Central Luzon's premier
            holiday destinations.
          </p>
        </div>
      </div>
    </article>

    <article class="spotlight-post">
      <div class="spotlight-grid">
        <div class="spotlight-left">
          <div class="spotlight-media">
            <img
              src="{{ asset('image/places/freshly-baked-pizza.jpg') }}"
              alt="A pizza parlor at Subic Slice & Surf"
            />
          </div>
          <a
            href="{{ route('articles.where_to_eat') }}"
            class="spotlight-btn"
            aria-label="Read more Where to Eat in Subic"
          >
            <span class="circle" aria-hidden="true">
              <svg class="icon arrow" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M5 12h14M12 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </span>
            <span class="button-text">Read More</span>
          </a>
        </div>

        <div class="spotlight-body">
          <h2 class="spotlight-title">Where to Eat When You're in Subic</h2>
          <p>
            Embark on an unforgettable culinary adventure across Subic
            Bay, where diverse gastronomic traditions blend fresh ocean
            harvests with international cooking techniques. From bustling
            seaside grill shacks serving garlic butter crab to elegant
            Italian trattorias and boutique coffee houses, there is
            something delicious to delight every palate.
          </p>
          <p>
            Sample signature Zambales mango desserts, enjoy freshly baked
            sourdough artisan pizzas by the promenade, or savor
            traditional Filipino comfort dishes crafted with locally
            sourced farm produce. Discover why food enthusiasts consider
            Subic Bay a burgeoning capital for seaside gourmet discovery.
          </p>
        </div>
      </div>
    </article>

    <article class="spotlight-post">
      <div class="spotlight-grid">
        <div class="spotlight-left">
          <div class="spotlight-media">
            <img
              src="{{ asset('image/places/cosplay-event-spider-man.jpg') }}"
              alt="Cosplay Event at Harbor Point Ayala"
            />
          </div>
          <a
            href="{{ route('articles.cosplay_event') }}"
            class="spotlight-btn"
            aria-label="Read more Cosplay Event in Subic"
          >
            <span class="circle" aria-hidden="true">
              <svg class="icon arrow" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M5 12h14M12 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </span>
            <span class="button-text">Read More</span>
          </a>
        </div>

        <div class="spotlight-body">
          <h2 class="spotlight-title">Subic Bay Comic &amp; Cosplay Festival</h2>
          <p>
            Get ready for the ultimate celebration of fandom, creativity,
            and pop culture as the Subic Bay Comic &amp; Cosplay Festival
            takes center stage. Bringing together anime aficionados, video
            game enthusiasts, and master prop makers from across the
            nation, the festival is Subic's largest annual gathering of
            creative artistry.
          </p>
          <p>
            Experience high-energy cosplay runway battles, browse original
            merchandise and fan art in the Artist Alley, take photos with
            beloved fantasy characters, and participate in exclusive panel
            discussions with top voice actors and digital illustrators. It
            is an electrifying weekend of community, imagination, and fun
            for fans of all ages.
          </p>
        </div>
      </div>
    </article>
  </section>
@endsection
