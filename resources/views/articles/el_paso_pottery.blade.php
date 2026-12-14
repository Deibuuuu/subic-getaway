@extends('layouts.app')

@section('title', 'El Paso Pottery Studio | Subic Getaway')

@section('content')
  <h1 class="main-title">El Paso Pottery Studio</h1>
  <img
    src="{{ asset('image/places/pottery-vase.jpg') }}"
    alt="Handmade ceramic clay pottery vase handcrafted at El Paso Pottery Studio in Subic"
  />

  <p>
    El Paso Pottery Studio is a creative workshop and artisanal studio
    nestled within Subic's tranquil art district. Founded with a mission to revive
    traditional clay craftsmanship and make therapeutic pottery accessible to everyone,
    the studio welcomes curious beginners, enthusiastic hobbyists, and master ceramicists
    alike.
  </p>

  <p>
    Surrounded by calming natural light and acoustic melodies, guests get hands-on
    with natural terracotta and stoneware clay. Under the patient guidance of master local
    potters, you will learn pottery wheel-throwing, hand-building techniques, and expressive
    glaze firing to mold your own personalized functional keepsake.
  </p>

  <section>
    <h2 class="secondary-title">Studio Workshops &amp; Craft</h2>

    <article>
      <h3>Beginner Wheel-Throwing &amp; Clay Shaping</h3>
      <p>
        Experience the centering calm of the pottery wheel. Learn the core principles
        of centering clay, pulling cylinders, and shaping mugs, bowls, and vases.
        All tools, apron, raw clay, and studio guidance are fully provided.
      </p>
    </article>

    <article>
      <h3>Glazing &amp; High-Fire Ceramic Kiln</h3>
      <p>
        Once your creations dry and complete their bisque firing, choose from over 20
        custom food-safe mineral glazes. Your fired finished ceramics can be picked up
        or securely shipped straight to your doorstep as a lasting memory of Subic.
      </p>
    </article>
  </section>

  <section class="rooms-section">
    <h2 class="secondary-title">Workshops &amp; Studio Sessions</h2>

    <article class="room-card">
      <div class="room-media">
        <img src="{{ asset('image/places/pottery-vase.jpg') }}" alt="Introductory Pottery Wheel-Throwing Class" />
      </div>
      <div class="room-details">
        <h3>2-Hour Wheel Throwing Workshop (Php 1,200)</h3>
        <p class="room-capacity">Per Participant / All Materials Included</p>
        <ul class="room-features">
          <li>Dedicated motorized pottery wheel and 2kg of premium stoneware clay.</li>
          <li>One-on-one instruction to complete two custom ceramic pieces (mug or bowl).</li>
          <li>Complimentary bisque and glaze kiln firing included in package.</li>
        </ul>
      </div>
    </article>

    <article class="room-card">
      <div class="room-media">
        <img src="{{ asset('image/places/pottery-vase.jpg') }}" alt="Full Day Ceramic Art Intensive" />
      </div>
      <div class="room-details">
        <h3>Full-Day Master Artisan Studio Pass (Php 2,500)</h3>
        <p class="room-capacity">Full Day Access / Unlimited Clay</p>
        <ul class="room-features">
          <li>Unrestricted studio workspace access, wheel use, and unlimited sculpting clay.</li>
          <li>Advanced techniques including slab construction, handle attaching, and texturing.</li>
          <li>Includes five fired and glazed ceramic pieces with door-to-door courier delivery.</li>
        </ul>
      </div>
    </article>
  </section>
@endsection

@section('default_destination', 'El Paso Pottery Studio')
