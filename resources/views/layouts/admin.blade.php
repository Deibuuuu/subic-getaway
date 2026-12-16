<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Admin Portal | Subic Getaway')</title>
    <link rel="stylesheet" href="{{ asset('css/global.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/alerts_and_hotel_details.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/admin.css')}}">
  </head>
  <body>
    <div class="admin-shell">
      <aside class="admin-sidebar">
        <div>
          <a href="{{ route('admin.index') }}" class="admin-brand">
            <img
              src="{{ asset('image/branding/subic-getaway-logo.svg') }}"
              alt="Subic Getaway Logo"
            />
            <span class="admin-brand-title">Admin Portal</span>
          </a>

          <nav class="admin-nav" aria-label="Admin Navigation">
            <a
              href="{{ route('admin.index') }}"
              class="admin-nav-btn {{ request()->routeIs('admin.index') ? 'is-active' : '' }}"
            >
              Dashboard
            </a>
            <a
              href="{{ route('admin.hotels.index') }}"
              class="admin-nav-btn {{ request()->routeIs('admin.hotels.*') ? 'is-active' : '' }}"
            >
              Hotel
            </a>
            <a
              href="{{ route('admin.bookings.index') }}"
              class="admin-nav-btn {{ request()->routeIs('admin.bookings.*') ? 'is-active' : '' }}"
            >
              Booking
            </a>
          </nav>
        </div>

        <form action="{{ route('admin.logout') }}" method="POST">
          @csrf
          <button type="submit" class="admin-signout-btn">
            <img src="{{ asset('image/icons/fe_logout.svg') }}" alt="" aria-hidden="true" />
            <span>Sign out</span>
          </button>
        </form>
      </aside>

      <main class="admin-main">
        @session('admin_success')
          <div class="alert-banner alert-success" role="status">
            {{ session('admin_success') }}
          </div>
        @endsession

        @if ($errors->any())
          <div class="alert-banner alert-error" role="alert">
            <strong>Please fix the following issues:</strong>
            <ul>
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        @yield('content')
      </main>
    </div>
  </body>
</html>