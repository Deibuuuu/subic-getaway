<section
  class="hero-carousel"
  aria-roledescription="carousel"
  aria-label="Featured Image Slider"
>
  <div class="carousel-bg">
    <img
      src="{{ asset('image/hotels/beach-resort-swimming-pool.jpg') }}"
      alt="Beach resort swimming pool"
      class="bg-img"
    />
  </div>

  <div class="hero-container">
    <div class="info-area">
      <p class="subtitle">PHILIPPINES</p>
      <h1 class="title">WELCOME TO<br />SUBIC</h1>
      <p class="description">
        Experience beautiful pool resorts, stunning mountain landscapes, and
        unforgettable sunsets on the shoreline.
      </p>
    </div>

    <div class="slider-area">
      <ul class="cards-wrapper">
        <!-- card 1 -->
        <li class="card">
          <img
            src="{{ asset('image/places/mountain-view-landscape.jpg') }}"
            alt="Mountain Landscape"
            class="card-img"
          />
          <div class="card-content">
            <p class="card-subtitle">Top view</p>
            <h2 class="card-title">MOUNTAIN<br />LANDSCAPE</h2>
          </div>
        </li>
        <!-- card 2 -->
        <li class="card">
          <img
            src="{{ asset('image/places/sunset-beach-outrigger-boat.jpg') }}"
            alt="Sunset Beach"
            class="card-img"
          />
          <div class="card-content">
            <p class="card-subtitle">Shoreline</p>
            <h2 class="card-title">SUNSET<br />BEACH</h2>
          </div>
        </li>
        <!-- card 3 -->
        <li class="card">
          <img
            src="{{ asset('image/hotels/copacabana-palace-hotel.jpg') }}"
            alt="Hotel Copacabana"
            class="card-img"
          />
          <div class="card-content">
            <p class="card-subtitle">Places</p>
            <h2 class="card-title">HOTEL</h2>
          </div>
        </li>
      </ul>

      <div class="controls">
        <div class="arrows">
          <button
            type="button"
            aria-label="Previous Slide"
            class="arrow-btn"
          >
            <img
              src="{{ asset('image/icons/arrow-left.svg') }}"
              alt="Previous Slide"
              aria-hidden="true"
            />
          </button>
          <button type="button" aria-label="Next Slide" class="arrow-btn">
            <img
              src="{{ asset('image/icons/arrow-right.svg') }}"
              alt="Next Slide"
              aria-hidden="true"
            />
          </button>
        </div>
      </div>
    </div>
  </div>
</section>

