@extends('layouts.admin')

@section('title', 'Edit Feature & Amenity | Admin Portal')

@section('content')
  <section class="booking-card admin-form-card">
    <div class="booking-header">
      <h2>Edit Feature: {{ $feature->title }}</h2>
    </div>

    <form
      action="{{ route('admin.hotels.features.update', [$hotel, $feature]) }}"
      method="POST"
      enctype="multipart/form-data"
      class="booking-form contact-form"
    >
      @csrf
      @method('PUT')

      <div class="form-field">
        <label for="title">Title</label>
        <input type="text" id="title" name="title" value="{{ old('title', $feature->title) }}" required />
      </div>

      <div class="form-field">
        <label for="image">Replace Image (Optional &bull; JPG, JPEG, PNG, WEBP &bull; max 2MB)</label>
        @if ($feature->image_url)
          <img
            src="{{ $feature->image_url }}"
            alt="{{ $feature->title }}"
            class="admin-image-preview"
          />
          <label>
            <input type="checkbox" name="remove_image" value="1" {{ old('remove_image') ? 'checked' : '' }} />
            Remove current image
          </label>
        @endif
        <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" />
      </div>

      <div class="form-field">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="5" required>{{ old('description', $feature->description) }}</textarea>
      </div>

      <div class="admin-form-actions">
        <button type="submit" class="submit-btn">Update Feature</button>
        <a href="{{ route('admin.hotels.features.index', $hotel) }}" class="submit-btn admin-cancel-btn">Cancel</a>
      </div>
    </form>
  </section>
@endsection
