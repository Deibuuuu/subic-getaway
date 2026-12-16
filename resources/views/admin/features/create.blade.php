@extends('layouts.admin')

@section('title', 'Add Feature & Amenity | Admin Portal')

@section('content')
  <section class="booking-card admin-form-card">
    <div class="booking-header">
      <h2>Add Feature &amp; Amenity to {{ $hotel->name }}</h2>
    </div>

    <form
      action="{{ route('admin.hotels.features.store', $hotel) }}"
      method="POST"
      enctype="multipart/form-data"
      class="booking-form contact-form"
    >
      @csrf

      <div class="form-field">
        <label for="title">Title</label>
        <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="Infinity Swimming Pool" required />
      </div>

      <div class="form-field">
        <label for="image">Image (Optional &bull; JPG, JPEG, PNG, WEBP &bull; max 2MB)</label>
        <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" />
      </div>

      <div class="form-field">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="5" required>{{ old('description') }}</textarea>
      </div>

      <div class="admin-form-actions">
        <button type="submit" class="submit-btn">Save Feature</button>
        <a href="{{ route('admin.hotels.features.index', $hotel) }}" class="submit-btn admin-cancel-btn">Cancel</a>
      </div>
    </form>
  </section>
@endsection
