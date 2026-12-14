@extends('layouts.app')

@section('title', 'Subic Getaway | Attractions')

@section('content')
  <section>
    <h1 class="main-title">Attractions in Subic</h1>

    <article class="spotlight-post">
      <div class="spotlight-grid">
        <div class="spotlight-left">
          <div class="spotlight-media">
            <img
              src="{{ asset('image/places/ferris-wheel.jpg') }}"
              alt="An image of a ferris wheel in paradise amusements park"
            />
          </div>
          <a
            href="{{ route('articles.paradise_amusements') }}"
            class="spotlight-btn"
            aria-label="Read more Paradise Amusements"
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
          <h2 class="spotlight-title">Paradise Amusements Park</h2>
          <p>
            Paradise Amusements Park is Subic Bay's ultimate coastal
            entertainment landmark, celebrated for its iconic Grand Ferris
            Wheel that soars 150 feet above the shoreline. Offering
            panoramic vistas of Subic Bay and the surrounding Zambales
            mountain range, the park provides an unforgettable skyline
            experience for families, couples, and thrill-seekers looking
            to capture the golden hour magic.
          </p>
          <p>
            Beyond the observation wheel, visitors can explore a lively
            midway boardwalk filled with classic carnival games, exciting
            family-friendly rides, colorful prize pavilions, and gourmet
            snack kiosks serving sweet kettle corn and tropical fruit
            shakes. As twilight settles, dazzling synchronized LED light
            displays illuminate the bayfront promenade, creating a vibrant
            carnival atmosphere that continues well into the evening.
          </p>
        </div>
      </div>
    </article>

    <article class="spotlight-post">
      <div class="spotlight-grid">
        <div class="spotlight-left">
          <div class="spotlight-media">
            <img
              src="{{ asset('image/places/peacock.jpg') }}"
              alt="A Peacock in Subic Safari"
            />
          </div>
          <a
            href="{{ route('articles.subic_safari') }}"
            class="spotlight-btn"
            aria-label="Read more Subic Safari"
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
          <h2 class="spotlight-title">Subic Wildlife Safari</h2>
          <p>
            Subic Wildlife Safari invites guests into an immersive
            eco-sanctuary nestled within the protected tropical
            rainforests of Subic Bay. Home to majestic free-roaming
            peacocks, rare tropical aviaries, and indigenous wildlife, the
            safari park provides visitors of all ages with rare, up-close
            encounters with the Philippines' rich biodiversity.
          </p>
          <p>
            Guided open-air tram expeditions lead adventurers through lush
            forest trails and conservation habitats where resident
            wildlife specialists share fascinating insights into
            endangered species rescue and habitat preservation. With
            interactive petting zones and picturesque botanical gardens,
            Subic Wildlife Safari is both an inspiring educational
            destination and a peaceful natural retreat.
          </p>
        </div>
      </div>
    </article>

    <article class="spotlight-post">
      <div class="spotlight-grid">
        <div class="spotlight-left">
          <div class="spotlight-media">
            <img
              src="{{ asset('image/places/pottery-vase.jpg') }}"
              alt="A Pottery class in El Paso"
            />
          </div>
          <a
            href="{{ route('articles.el_paso_pottery') }}"
            class="spotlight-btn"
            aria-label="Read more El Paso Pottery"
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
          <h2 class="spotlight-title">El Paso Pottery Studio</h2>
          <p>
            El Paso Pottery Studio is an artisanal creative haven
            celebrated for preserving the timeless craft of clay molding
            and wheel throwing in Subic. Surrounded by tranquil garden
            grounds, the studio welcomes beginners and seasoned artists
            alike to discover the meditative beauty of hand-crafting
            bespoke earthenware and decorative ceramics.
          </p>
          <p>
            Visitors can join intimate ceramic sculpting workshops guided
            by master potters, learn traditional kiln firing and custom
            glazing techniques, or browse the boutique gallery featuring
            handcrafted terracotta vases, tableware, and sculptural
            souvenirs. It is an inspiring cultural oasis where travelers
            can bring home authentic, hand-molded memories of their Subic
            journey.
          </p>
        </div>
      </div>
    </article>

    <article class="spotlight-post">
      <div class="spotlight-grid">
        <div class="spotlight-left">
          <div class="spotlight-media">
            <img
              src="{{ asset('image/places/historic-cathedral-architecture.jpg') }}"
              alt="The Historic Subic Cathedral facade"
            />
          </div>
          <a
            href="{{ route('articles.historic_cathedral') }}"
            class="spotlight-btn"
            aria-label="Read more Historic Cathedral"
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
          <h2 class="spotlight-title">Historic Subic Cathedral</h2>
          <p>
            The Historic Subic Cathedral stands as an enduring testament
            to the rich spiritual and architectural heritage of Zambales.
            Founded during the Spanish colonial era, its grand stone
            facade, weathered belfry, and intricate arched masonry have
            withstood centuries of history, welcoming pilgrims and
            architecture enthusiasts from across the globe.
          </p>
          <p>
            Stepping inside reveals a serene sanctuary adorned with
            vibrant stained glass windows, carved wooden altars, and
            peaceful landscaped courtyards shaded by centennial acacia
            trees. The cathedral serves as an anchor for cultural heritage
            walking tours, offering visitors a reflective retreat and a
            profound glimpse into the coastal history of Subic.
          </p>
        </div>
      </div>
    </article>
  </section>
@endsection
