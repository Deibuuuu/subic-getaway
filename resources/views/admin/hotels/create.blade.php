@extends('layouts.admin')

@section('title', 'Add Hotel | Admin Portal')

@section('content')
  <section class="booking-card admin-form-card">
    <div class="booking-header">
      <h2>Add New Hotel</h2>
    </div>

    <form
      action="{{ route('admin.hotels.store') }}"
      method="POST"
      enctype="multipart/form-data"
      class="booking-form contact-form"
    >
      @csrf

      <div class="form-field">
        <label for="name">Hotel Name</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required />
      </div>

      <div class="form-field">
        <label for="image">Hotel Image (JPG, JPEG, PNG, WEBP &bull; max 2MB)</label>
        <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" />
      </div>

      <div class="form-field">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="5" required>{{ old('description') }}</textarea>
      </div>

      <div class="admin-form-actions">
        <button type="submit" class="submit-btn">Save Hotel</button>
        <a href="{{ route('admin.hotels.index') }}" class="submit-btn admin-cancel-btn">Cancel</a>
      </div>
    </form>
  </section>
@endsection