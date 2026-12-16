# Subic Getaway

A Laravel 13 tourism and booking request web application for Subic Bay, featuring public destination pages, hotel/room/amenity listings, booking requests, and an authenticated Admin Portal.

## Requirements

- PHP `^8.3`
- Composer
- MySQL or MariaDB (e.g., XAMPP / Laragon)
- Node.js & npm (optional, for frontend asset tooling)

## Setup Instructions

### 1. Clone the repository & install dependencies

```bash
git clone https://github.com/Deibuuuu/subic-getaway.git
cd subic-getaway
composer install
```

### 2. Configure environment variables

Copy `.env.example` to `.env` and generate an application key:

```bash
cp .env.example .env
php artisan key:generate
```

> **Windows PowerShell / CMD:** Use `copy .env.example .env` if `cp` is unavailable.

Update the database settings in `.env` to use MySQL/MariaDB:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=subic-getaway_db
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Import the database dump & run migrations

Create the `subic-getaway_db` database and import [db_dump/subic-getaway_db.sql](db_dump/subic-getaway_db.sql) (this creates all tables—including `hotels`, `hotel_features`, `rooms`, `guests`, `bookings`, `users`, and `sessions`—along with sample hotel, feature, and room records):

- **Via phpMyAdmin:** Create a database named `subic-getaway_db`, open the **Import** tab, and select `db_dump/subic-getaway_db.sql`.
- **Via MySQL CLI:**

```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS \`subic-getaway_db\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root subic-getaway_db < db_dump/subic-getaway_db.sql
```

Then run migrations to ensure the `migrations` table and schema are up to date:

```bash
php artisan migrate
```

### 4. Link public storage

Create the symbolic link from `public/storage` to `storage/app/public` so uploaded hotel, feature, and room images load properly:

```bash
php artisan storage:link
```

### 5. Seed the Admin account

Run `AdminSeeder` to create the Admin Portal account:

```bash
php artisan db:seed --class=AdminSeeder
```

- **Admin email:** `admin@subicgetaway.test`
- **Password:** You will be prompted interactively to enter a password of **at least 12 characters**.
- If `admin@subicgetaway.test` already exists in the `users` table, the seeder will report `Admin account already exists.` and exit without overwriting it.

### 6. Start the development server

```bash
php artisan serve
```

- **Public site:** http://localhost:8000
- **Admin Portal login:** http://localhost:8000/admin/login (also accessible via **Admin Access** in the footer)

Sign in using `admin@subicgetaway.test` and the password you set when running `AdminSeeder`.

## Admin Portal Features

- **Dashboard (`/admin`):** Summary counts for hotels, rooms, and bookings, plus recent booking requests.
- **Hotels (`/admin/hotels`):** View, add, edit, and delete hotels.
- **Features & Amenities (`/admin/hotels/{hotel}/features`):** View, add, edit, and delete features and amenities per hotel.
- **Rooms (`/admin/hotels/{hotel}/rooms`):** View, add, edit, soft-delete, restore, and permanently delete rooms per hotel.
- **Bookings (`/admin/bookings`):** Review and delete submitted guest booking requests.

---

## Architecture & Code Documentation

### 1. Data Model & Eloquent Relationships

| Model                     | Table            | Key Attributes & Casts                                                                                                                                                                        | Relationships                                          |
| ------------------------- | ---------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------ |
| `App\Models\Hotel`        | `hotels`         | `name`, `description`, `image_path`                                                                                                                                                           | `hasMany(HotelFeature::class)`, `hasMany(Room::class)` |
| `App\Models\HotelFeature` | `hotel_features` | `hotel_id`, `title`, `description`, `image_path`                                                                                                                                              | `belongsTo(Hotel::class)`                              |
| `App\Models\Room`         | `rooms`          | `hotel_id`, `name`, `price` (`decimal:2`), `description`, `image_path`; uses `SoftDeletes`                                                                                                    | `belongsTo(Hotel::class)`                              |
| `App\Models\Guest`        | `guests`         | `full_name`, `location`, `telephone`, `email`, `preferred_contact`                                                                                                                            | `hasMany(Booking::class)`                              |
| `App\Models\Booking`      | `bookings`       | `guest_id`, `desired_destination`, `date_of_arrival` (`date`), `date_of_return` (`date`), `adults_count` (`integer`), `children_count` (`integer`), `preferred_activities` (`array`), `notes` | `belongsTo(Guest::class)`                              |
| `App\Models\User`         | `users`          | `name`, `email`, `password` (`hashed`)                                                                                                                                                        | Admin Portal authentication account                    |

### 2. Route & Controller Structure (`routes/web.php`)

- **Public Static & Article Pages:**
    - `GET /` (`home`), `GET /about-us` (`about`), `GET /attractions` (`attractions`), `GET /news-events` (`news-events`), plus 10 read-more article routes under `/articles/*` (`articles.*`).
- **Public Hotel Catalog (`HotelController`):**
    - `GET /hotels-restaurants` (`hotels-restaurants`) and `GET /hotels` (`hotels.index`) list hotels ordered by `id`.
    - `GET /hotels/{hotel}` (`hotels.show`) eager-loads `features` and `rooms` and renders `hotels.show`.
- **Public Booking Submission (`BookingController`):**
    - `GET /contact-us` (`contact`) renders `pages.contact`.
    - `POST /bookings` (`bookings.store`) validates guest and trip details, runs `DB::transaction()` to `Guest::updateOrCreate()` by `email` and `Booking::create()`, and flashes `booking_success`.
    - `activities.*` are validated against `BookingController::PREFERRED_ACTIVITIES` (`Swimming`, `Surfing`, `Kayaking`, `Diving`, `Zoobic Safari`, `Ocean Adventure`, `Inflatable Island`), deduplicated, and saved as JSON in `bookings.preferred_activities`. Any `other_activities` text is prepended to `bookings.notes`.
- **Admin Authentication (`AuthController`):**
    - `GET /admin/login` (`login`) and `POST /admin/login` (`admin.login.attempt`) sit inside `middleware('guest')`; `login()` regenerates the session on success.
    - `POST /admin/logout` (`admin.logout`) logs out, invalidates the session, and regenerates the CSRF token.
- **Authenticated Admin Portal (`middleware('auth')`, prefix `/admin`, name `admin.`):**
    - `AdminController`: Dashboard (`admin.index`) with aggregate counts and latest 5 bookings; Hotel CRUD (`admin.hotels.*`); Booking listing and deletion (`admin.bookings.index`, `admin.bookings.destroy`).
    - `RoomController`: Nested room CRUD (`admin.hotels.rooms.*`) plus soft-delete lifecycle routes `PATCH /admin/hotels/{hotel}/rooms/{room}/restore` (`withTrashed()`) and `DELETE /admin/hotels/{hotel}/rooms/{room}/force` (`withTrashed()`).
    - `HotelFeatureController`: Nested feature & amenity CRUD (`admin.hotels.features.*`), including optional `remove_image` handling on update.
    - All nested room and feature routes verify parent ownership via `abort_unless($child->hotel_id === $hotel->id, 404)`.

### 3. Media Resolution & Frontend Styling

- **Image Accessors:** `Hotel`, `Room`, and `HotelFeature` expose an `image_url` accessor (`getImageUrlAttribute()`). Each checks `public_path($this->image_path)` first, then `Storage::disk('public')->exists($this->image_path)` (resolving to `asset('storage/...')`). `Hotel` and `Room` fall back to `image/placeholders/hotel-placeholder.png` and `image/placeholders/room-placeholder.png`, while `HotelFeature` returns `null` when no image exists.
- **Uploaded Images:** Admin uploads store files on the `public` disk under `hotels/`, `rooms/`, and `hotel_features/` (validated as `jpg,jpeg,png,webp` up to `2048` KB) and delete replaced or removed files via `Storage::disk('public')->delete(...)`.
- **Stylesheets (`public/css/`):** `global.css` defines `:root` design tokens, shared form/layout utilities (`.content-wrapper`, `.grid-2-col`), and fluid sizing with `clamp()`; `hero_section.css` styles the hero carousel with `clamp()`; `responsive.css` centralizes public breakpoints at `@media (max-width: 960px)` and `@media (max-width: 600px)`; and `admin.css` styles the Admin Portal with a `@media (max-width: 820px)` breakpoint.

---

## AI Usage Disclosure

### 1. Prompts Used and AI Responses Received

- **Topic: Eloquent Models, Relationships, and Image Accessors**
    - Asked how to structure Laravel Eloquent models for `Hotel`, `HotelFeature`, `Room`, `Guest`, and `Booking`, and how to resolve both seeded static images in `public/image/` and admin-uploaded images in `storage/app/public/` without breaking views when an image is missing.
    - The AI explained how to define `hasMany` and `belongsTo` relationships (`Hotel` -> `features` / `rooms`, `Guest` -> `bookings`), cast attributes (`date`, `decimal:2`, `array`), and implement a `getImageUrlAttribute()` accessor that checks `public_path()` and `Storage::disk('public')->exists()` before falling back to placeholder assets (`hotel-placeholder.png`, `room-placeholder.png`, or `null` for `HotelFeature`).

- **Topic: Transactional Booking Requests and Activity Storage Refactoring**
    - Asked how to persist public booking submissions from both the sidebar and `contact.blade.php` into `guests` and `bookings`, and whether preferred activities should remain a separate normalized pivot (`activities` / `booking_activities`) or be simplified to match the fixed activity list on the contact form.
    - The AI recommended wrapping `Guest::updateOrCreate()` (keyed by `email`) and `Booking::create()` inside `DB::transaction()` in `BookingController::store()`, validating `activities.*` with `Rule::in(self::PREFERRED_ACTIVITIES)`, and refactoring the schema via migrations (`2026_12_16_131725_update_guests_and_bookings_for_contact_form.php` and `2026_12_16_132215_drop_activities_and_booking_activities_tables.php`) to replace `city`/`province` with `location`, remove unused `room_id`, store `preferred_activities` as a JSON column on `bookings`, and drop the unused `activities` and `booking_activities` tables.

- **Topic: Admin Authentication, Nested Resource Scoping, and Soft Deletes**
    - Asked how to protect the `/admin` portal with session-based authentication, seed an initial admin account without hardcoding a password in source control, and support soft-deleting and restoring hotel rooms.
    - The AI demonstrated Laravel's `guest` and `auth` route middleware groups in `routes/web.php`, session regeneration and invalidation in `AuthController`, interactive password prompting (`$this->command->secret()`) with a minimum 12-character guard in `AdminSeeder`, `SoftDeletes` on `Room` with `withTrashed()` restore/force-delete routes in `RoomController`, and `abort_unless($room->hotel_id === $hotel->id, 404)` (and the same pattern in `HotelFeatureController`) to enforce nested resource ownership.

### 2. How AI Assistance Influenced My Solution

- **Eloquent & Media Handling (`app/Models/`):** Implemented typed `HasMany`/`BelongsTo` relations and unified `image_url` accessors across `Hotel`, `Room`, and `HotelFeature`, allowing Blade views (`hotels/show.blade.php`, `admin/*/index.blade.php`) to render both pre-seeded paths and uploaded `Storage::disk('public')` files through one property.
- **Booking Workflow & Schema (`BookingController`, Migrations):** Simplified the booking flow to match the static contact form options by storing `preferred_activities` as a cast `array` (JSON) column directly on `bookings`, merging `guests.city`/`province` into `guests.location`, and wrapping guest upsert + booking creation in `DB::transaction()`.
- **Admin Portal Security & Lifecycle (`AuthController`, `AdminSeeder`, `AdminController`, `RoomController`, `HotelFeatureController`):** Added session fixation protection (`$request->session()->regenerate()`), interactive non-hardcoded admin seeding, nested parent-child ownership checks (`abort_unless`), `Storage::disk('public')` image cleanup on update/delete, and a trash/restore/force-delete workflow for `Room`.
- **Responsive Layout (`public/css/`):** Standardized `:root` tokens in `global.css`, applied `clamp()` for fluid header/hero typography and card dimensions in `global.css` and `hero_section.css`, and grouped public responsive overrides inside `responsive.css` at `@media (max-width: 960px)` and `@media (max-width: 600px)`.

### 3. Verification Steps Taken to Ensure Code Correctness

- **Documentation & Laravel API Review:** Cross-referenced generated Laravel patterns (`DB::transaction`, `SoftDeletes`, `withTrashed()`, `Storage::disk('public')`, validation rules, and session regeneration) against official Laravel 13 documentation.
- **Route & Configuration Inspection:** Verified all 45 registered application routes, HTTP methods, route names, and middleware assignments using `php artisan route:list --except-vendor`.
- **Database Schema & Seeder Walkthrough:** Inspected `db_dump/subic-getaway_db.sql` and migrations in `database/migrations/` to confirm `guests.location`, `bookings.preferred_activities`, `rooms.deleted_at`, and foreign-key relationships align with the Eloquent models and controllers, and reviewed `AdminSeeder` password length enforcement.
- **End-to-End Manual & Responsive Checks:** Tested public page navigation, hotel detail rendering, booking form submission (`POST /bookings`), admin login/logout, hotel/feature/room CRUD (including image upload, soft-delete, restore, and force-delete), and browser DevTools responsive views across the `960px`, `820px`, and `600px` breakpoints.

### 4. Reflection on What Was Learned

- Separating public routes (`HotelController`, `BookingController`) from `auth`-guarded nested admin routes (`AdminController`, `RoomController`, `HotelFeatureController`) keeps validation, ownership checks, and session handling clean and predictable.
- Combining database schema refactoring migrations with Eloquent casts (`array`, `date`, `decimal:2`) and model accessors (`image_url`) reduces repetitive logic in Blade templates and controllers.
- Using `DB::transaction()` for multi-table writes (`Guest` + `Booking`) and `Storage::disk('public')` cleanup on updates/deletes prevents orphaned database records and leftover uploaded files.
