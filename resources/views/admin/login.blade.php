<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Login | Subic Getaway</title>
    <link rel="stylesheet" href="{{ asset('css/global.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/alerts_and_hotel_details.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}" />
  </head>
  <body class="admin-login-body">
    <section class="admin-login-card">
      <header class="admin-login-header">
        <img
          src="{{ asset('image/branding/subic-getaway-logo.svg') }}"
          alt="Subic Getaway Logo"
          class="admin-login-logo"
        />
        <span class="admin-login-badge">Admin Portal</span>
        <p class="admin-login-subtitle">Sign in to manage hotels, rooms, and bookings</p>
      </header>

      @if ($errors->any())
        <div class="alert-banner alert-error admin-login-error-banner" role="alert">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('admin.login.attempt') }}" method="POST" class="admin-login-form">
        @csrf

        <div class="form-field">
          <label for="email">Email Address</label>
          <input
            type="email"
            id="email"
            name="email"
            placeholder="Enter your email"
            value="{{ old('email') }}"
            required
            autofocus
          />
        </div>

        <div class="form-field">
          <label for="password">Password</label>
          <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter your password"
            required
          />
        </div>

        <button type="submit" class="submit-btn admin-login-submit">Sign In</button>
      </form>

      <footer class="admin-login-footer">
        <a href="{{ route('home') }}" class="back-link">
          <img
            src="{{ asset('image/icons/bx--arrow-back.svg') }}"
            alt=""
            aria-hidden="true"
          />
          <span>Back to Home</span>
        </a>
      </footer>
    </section>
  </body>
</html>