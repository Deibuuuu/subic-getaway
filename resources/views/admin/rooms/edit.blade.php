@extends('layouts.admin')

@section('title', 'Edit Room | Admin Portal')

@section('content')
  <section class="booking-card admin-form-card" style="max-width: 680px;">
    <div class="booking-header">
      <h2>Edit Room: {{ $room->name }}</h2>
    </div>

    <form
      action="{{ route('admin.hotels.rooms.update', [$hotel, $room]) }}"
      method="POST"
      enctype="multipart/form-data"
      class="booking-form contact-form"
    >
      @csrf
      @method('PUT')

      <div class="form-field">
        <label for="name">Room Name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $room->name) }}" required />
      </div>

      <div class="form-field">
        <label for="price">Price (Php)</label>
        <input type="number" id="price" name="price" step="0.01" min="0" value="{{ old('price', $room->price) }}" required />
      </div>

      <div class="form-field">
        <label for="image">Replace Room Image (JPG, JPEG, PNG, WEBP &bull; max 2MB)</label>
        <img
          src="{{ $room->image_url }}"
          alt="{{ $room->name }}"
          style="width: 180px; height: 110px; object-fit: cover; border-radius: var(--radius-sm); margin-bottom: 0.5rem;"
        />
        <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" />
      </div>

      <div class="form-field">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="5" required>{{ old('description', $room->description) }}</textarea>
      </div>

      <div style="display: flex; gap: 0.75rem;">
        <button type="submit" class="submit-btn">Update Room</button>
        <a href="{{ route('admin.hotels.rooms.index', $hotel) }}" class="submit-btn" style="background: var(--color-text-muted); text-align: center;">Cancel</a>
      </div>
    </form>
  </section>
@endsection