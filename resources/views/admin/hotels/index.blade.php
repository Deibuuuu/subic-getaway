@extends('layouts.admin')

@section('title', 'Hotels | Admin Portal')

@section('content')
  <div class="admin-page-header">
    <div>
      <h1 class="main-title admin-page-title">Hotels</h1>
      <p class="admin-page-subtitle">Add, edit, remove hotels, or manage their features, amenities, and rooms</p>
    </div>
    <a href="{{ route('admin.hotels.create') }}" class="submit-btn admin-add-btn">
      + Add Hotel
    </a>
  </div>

  <div class="admin-table-wrapper">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Image</th>
          <th>Name</th>
          <th>Features &amp; Amenities</th>
          <th>Rooms</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($hotels as $hotel)
          <tr>
            <td>
              <img
                src="{{ $hotel->image_url }}"
                alt="{{ $hotel->name }}"
                class="admin-thumb"
              />
            </td>
            <td class="admin-cell-bold">{{ $hotel->name }}</td>
            <td>
              <a href="{{ route('admin.hotels.features.index', $hotel) }}" class="admin-link--bold">
                Manage Features ({{ $hotel->features_count }})
              </a>
            </td>
            <td>
              <a href="{{ route('admin.hotels.rooms.index', $hotel) }}" class="admin-link--bold">
                Manage Rooms ({{ $hotel->rooms_count }})
              </a>
            </td>
            <td>
              <div class="admin-table-actions">
                <a href="{{ route('admin.hotels.edit', $hotel) }}" class="admin-link">Edit</a>
                <form
                  action="{{ route('admin.hotels.destroy', $hotel) }}"
                  method="POST"
                  onsubmit="return confirm('Delete {{ $hotel->name }}?')"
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
            <td colspan="5" class="admin-table-empty">No hotels found.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection