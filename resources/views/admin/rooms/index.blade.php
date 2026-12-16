@extends('layouts.admin')

@section('title', $hotel->name . ' Rooms | Admin Portal')

@section('content')
  <div class="admin-page-header">
    <div>
       <a href="{{ route('admin.hotels.index') }}" class="back-link">
          <img
            src="{{ asset('image/icons/bx--arrow-back.svg') }}"
            alt=""
            aria-hidden="true"
          />
          <span>Back to Hotel</span>
        </a>
      <h1 class="main-title admin-page-title--nested">{{ $hotel->name }} &mdash; Rooms</h1>
      <p class="admin-page-subtitle">Manage active and soft-deleted rooms for this hotel</p>
    </div>
    <a href="{{ route('admin.hotels.rooms.create', $hotel) }}" class="submit-btn admin-add-btn">
      + Add Room
    </a>
  </div>

  {{-- active rooms --}}
  <section class="admin-section">
    <h2 class="secondary-title">Active Rooms ({{ $rooms->count() }})</h2>
    <div class="admin-table-wrapper">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Image</th>
            <th>Room Name</th>
            <th>Price</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($rooms as $room)
            <tr>
              <td>
                <img
                  src="{{ $room->image_url }}"
                  alt="{{ $room->name }}"
                  class="admin-thumb"
                />
              </td>
              <td class="admin-cell-bold">{{ $room->name }}</td>
              <td>Php {{ number_format((float) $room->price, 2) }}</td>
              <td>
                <div class="admin-table-actions">
                  <a href="{{ route('admin.hotels.rooms.edit', [$hotel, $room]) }}" class="admin-link">Edit</a>
                  <form
                    action="{{ route('admin.hotels.rooms.destroy', [$hotel, $room]) }}"
                    method="POST"
                    onsubmit="return confirm('Archive (soft delete) {{ $room->name }}?')"
                  >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="admin-action-btn admin-action-btn--danger">
                      Delete
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="admin-table-empty">No active rooms for this hotel.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

  @if ($trashedRooms->isNotEmpty())
    <section>
      <h2 class="secondary-title">Archived Rooms ({{ $trashedRooms->count() }})</h2>
      <div class="admin-table-wrapper">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Room Name</th>
              <th>Price</th>
              <th>Deleted At</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($trashedRooms as $room)
              <tr class="is-trashed">
                <td class="admin-cell-bold">{{ $room->name }}</td>
                <td>Php {{ number_format((float) $room->price, 2) }}</td>
                <td>{{ $room->deleted_at->format('M d, Y h:i A') }}</td>
                <td>
                  <div class="admin-table-actions">
                    <form action="{{ route('admin.hotels.rooms.restore', [$hotel, $room]) }}" method="POST">
                      @csrf
                      @method('PATCH')
                      <button type="submit" class="admin-action-btn admin-action-btn--restore">
                        Restore
                      </button>
                    </form>
                    <form
                      action="{{ route('admin.hotels.rooms.force-destroy', [$hotel, $room]) }}"
                      method="POST"
                      onsubmit="return confirm('Permanently delete {{ $room->name }}? This cannot be undone.')"
                    >
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="admin-action-btn admin-action-btn--danger">
                        Delete Forever
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </section>
  @endif
@endsection