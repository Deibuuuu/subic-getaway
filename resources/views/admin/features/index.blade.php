@extends('layouts.admin')

@section('title', $hotel->name . ' Features & Amenities | Admin Portal')

@section('content')
  <div class="admin-page-header">
    <div>
      <a href="{{ route('admin.hotels.index') }}" class="back-link">
        <img
          src="{{ asset('image/icons/bx--arrow-back.svg') }}"
          alt=""
          aria-hidden="true"
        />
        <span>Back to Hotels</span>
      </a>
      <h1 class="main-title admin-page-title--nested">{{ $hotel->name }} &mdash; Features &amp; Amenities</h1>
      <p class="admin-page-subtitle">Manage features and amenities listed for this hotel</p>
    </div>
    <a href="{{ route('admin.hotels.features.create', $hotel) }}" class="submit-btn admin-add-btn">
      + Add Feature
    </a>
  </div>

  <div class="admin-table-wrapper">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Image</th>
          <th>Title</th>
          <th>Description</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($features as $feature)
          <tr>
            <td>
              @if ($feature->image_url)
                <img
                  src="{{ $feature->image_url }}"
                  alt="{{ $feature->title }}"
                  class="admin-thumb"
                />
              @else
                <span>&mdash;</span>
              @endif
            </td>
            <td class="admin-cell-bold">{{ $feature->title }}</td>
            <td>{{ \Illuminate\Support\Str::limit($feature->description, 90) }}</td>
            <td>
              <div class="admin-table-actions">
                <a href="{{ route('admin.hotels.features.edit', [$hotel, $feature]) }}" class="admin-link">Edit</a>
                <form
                  action="{{ route('admin.hotels.features.destroy', [$hotel, $feature]) }}"
                  method="POST"
                  onsubmit="return confirm('Delete {{ addslashes($feature->title) }}?')"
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
            <td colspan="4" class="admin-table-empty">No features or amenities found for this hotel.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection
