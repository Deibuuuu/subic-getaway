@extends('layouts.admin')

@section('title', 'Edit Hotel | Admin Portal')

@section('content')
  <section class="booking-card admin-form-card">
    <div class="booking-header">
      <h2>Edit Hotel: {{ $hotel->name }}</h2>
    </div>

    <form
      action="{{ route('admin.hotels.update', $hotel) }}"
      method="POST"
      enctype="multipart/form-data"
      class="booking-form contact-form"
    >
      @csrf
      @method('PUT')

      <div class="form-field">
        <label for="name">Hotel Name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $hotel->name) }}" required />
      </div>

      <div class="form-field">
        <label for="image">Replace Hotel Image (JPG, JPEG, PNG, WEBP &bull; max 2MB)</label>
        <img
          src="{{ $hotel->image_url }}"
          alt="{{ $hotel->name }}"
          class="admin-image-preview"
        />
        <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" />
      </div>

      <div class="form-field">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="5" required>{{ old('description', $hotel->description) }}</textarea>
      </div>

      <div class="admin-form-actions">
        <button type="submit" class="submit-btn">Update Hotel</button>
        <a href="{{ route('admin.hotels.index') }}" class="submit-btn admin-cancel-btn">Cancel</a>
      </div>
    </form>
  </section>
@endsection