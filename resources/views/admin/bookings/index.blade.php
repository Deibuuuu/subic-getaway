@extends('layouts.admin')

@section('title', 'Bookings | Admin Portal')

@section('content')
  <div class="admin-page-header">
    <div>
      <h1 class="main-title admin-page-title">Bookings</h1>
      <p class="admin-page-subtitle">Review and manage submitted booking requests</p>
    </div>
  </div>

  <div class="admin-table-wrapper">
    <table class="admin-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Guest</th>
          <th>Destination</th>
          <th>Dates</th>
          <th>Guests</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($bookings as $booking)
          <tr>
            <td>{{ $booking->id }}</td>
            <td>
              <strong>{{ $booking->guest?->full_name }}</strong><br />
              <small>{{ $booking->guest?->email }} &bull; {{ $booking->guest?->preferred_contact }}</small>
            </td>
            <td>{{ $booking->desired_destination }}</td>
            <td>
              {{ $booking->date_of_arrival?->format('M d, Y') }} &rarr; {{ $booking->date_of_return?->format('M d, Y') }}
            </td>
            <td>
              {{ $booking->adults_count }}A / {{ $booking->children_count }}C
            </td>
            <td>
              <form
                action="{{ route('admin.bookings.destroy', $booking) }}"
                method="POST"
                onsubmit="return confirm('Delete booking #{{ $booking->id }}?')"
              >
                @csrf
                @method('DELETE')
                <button type="submit" class="admin-action-btn admin-action-btn--danger">
                  Delete
                </button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="admin-table-empty">No booking requests yet.</td>
          </tr>
        @endforelse
      </tbody>
    </table>

    {{-- todo: add pagination --}}
  </div>
@endsection