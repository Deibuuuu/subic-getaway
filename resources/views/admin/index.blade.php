@extends('layouts.admin')

@section('title', 'Dashboard | Admin Portal')

@section('content')
  <div class="admin-page-header">
    <div>
      <h1 class="main-title admin-page-title">Dashboard</h1>
      <p class="admin-page-subtitle">Overview of Subic Getaway listings and bookings</p>
    </div>
  </div>

  <div class="admin-stats-grid">
    <div class="admin-stat-card">
      <p class="admin-stat-label">Total Hotels</p>
      <p class="admin-stat-value">{{ $totalHotels }}</p>
    </div>
    <div class="admin-stat-card">
      <p class="admin-stat-label">Total Rooms</p>
      <p class="admin-stat-value">{{ $totalRooms }}</p>
    </div>
    <div class="admin-stat-card">
      <p class="admin-stat-label">Total Bookings</p>
      <p class="admin-stat-value">{{ $totalBookings }}</p>
    </div>
  </div>

  <section>
    <h2 class="secondary-title">Recent Bookings</h2>
    <div class="admin-table-wrapper">
      <table class="admin-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Guest</th>
            <th>Destination</th>
            <th>Arrival</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($recentBookings as $booking)
            <tr>
              <td>{{ $booking->id }}</td>
              <td>{{ $booking->guest?->full_name }}</td>
              <td>{{ $booking->desired_destination }}</td>
              <td>{{ $booking->date_of_arrival?->format('M d, Y') }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="admin-table-empty">No bookings yet.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
@endsection