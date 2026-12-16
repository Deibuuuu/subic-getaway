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
