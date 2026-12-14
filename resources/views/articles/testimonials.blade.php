@extends('layouts.app')

@section('title', 'Testimonials | Subic Getaway')

@section('content')
  <section class="testimonials-section" style="margin-top: 0">
    <h1 class="testimonials-heading">WHAT PEOPLE SAY ABOUT US</h1>

    <div class="testimonials-grid">
      @foreach ([
        ['quote' => '"Subic is so beautiful and Subic Getaway has been so helpful."', 'name' => 'Maritess Shen', 'meta' => '32 • California, USA'],
        ['quote' => '"Subic Getaway removed all the stress of organizing our vacation so that we could focus on just enjoying ourselves."', 'name' => 'Karen Smith', 'meta' => '22 • New York, USA'],
        ['quote' => '"Booking our stay at Subic Bay was so fast and smooth. The ocean views and hospitality were truly incredible."', 'name' => 'Carlos Ramirez', 'meta' => '41 • Quezon City, Philippines'],
        ['quote' => '"The waterfront dining at Bay View Bites and coffee at Analogicus Cafe were highlights of our trip. Subic Getaway\'s guides are spot-on!"', 'name' => 'Jessica Taylor', 'meta' => '29 • Sydney, Australia'],
        ['quote' => '"Our family had an absolute blast at the Subic Wildlife Safari and Paradise Amusements Park. Everything was well-coordinated."', 'name' => 'Mark David Reyes', 'meta' => '35 • Pampanga, Philippines'],
        ['quote' => '"The pottery workshop at El Paso was peaceful, artistic, and therapeutic. Definitely my favorite holiday memory in Zambales!"', 'name' => 'Elena Rostova', 'meta' => '27 • Tokyo, Japan'],
      ] as $item)
        <article class="testimonial-card">
          <div class="card-header">
            <div class="quote-icon" aria-hidden="true">
              <img src="{{ asset('image/icons/quote.svg') }}" alt="Icon of Quote" />
            </div>
          </div>

          <blockquote class="testimonial-text">{{ $item['quote'] }}</blockquote>

          <footer class="testimonial-footer">
            <div class="author-info">
              <cite class="author-name">{{ $item['name'] }}</cite>
              <span class="author-meta">{{ $item['meta'] }}</span>
            </div>
          </footer>
        </article>
      @endforeach
    </div>
  </section>
@endsection
