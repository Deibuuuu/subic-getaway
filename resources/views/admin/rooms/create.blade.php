@extends('layouts.admin')

@section('title', 'Add Room | Admin Portal')

@section('content')
  <section class="booking-card admin-form-card">
    <div class="booking-header">
      <h2>Add Room to {{ $hotel->name }}</h2>
    </div>

    <form
      action="{{ route('admin.hotels.rooms.store', $hotel) }}"
      method="POST"
      enctype="multipart/form-data"
      class="booking-form contact-form"
    >
      @csrf

      <div class="form-field">
        <label for="name">Room Name</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Deluxe Ocean View" required />
      </div>

      <div class="form-field">
        <label for="price">Price (Php)</label>
        <input type="number" id="price" name="price" step="0.01" min="0" value="{{ old('price') }}" placeholder="4500.00" required />
      </div>

      <div class="form-field">
        <label for="image">Room Image (JPG, JPEG, PNG, WEBP &bull; max 2MB)</label>
        <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" />
      </div>

      <div class="form-field">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="5" required>{{ old('description') }}</textarea>
      </div>

      <div class="admin-form-actions">
        <button type="submit" class="submit-btn">Save Room</button>
        <a href="{{ route('admin.hotels.rooms.index', $hotel) }}" class="submit-btn admin-cancel-btn">Cancel</a>
      </div>
    </form>
  </section>
@endsection