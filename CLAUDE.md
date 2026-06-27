# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

**Fashion Rajut Shop** is a Laravel company profile and product catalog platform for knitted fashion items. It features a public storefront with dynamic WhatsApp integration for orders and a dedicated admin panel for catalog management.

**Tech Stack:**
- Backend: Laravel 13 (`laravel/framework ^13.8`), PHP 8.3
- Frontend: Blade, Tailwind CSS v3.1 (`@tailwindcss/vite ^4.0` plugin), Alpine.js v3.4
- Auth: Laravel Breeze (Customized for Admin)
- Build: Vite 8, PHPUnit 12

## Development Commands

### Setup & Dev
- `composer install` - Install PHP dependencies
- `npm install` - Install JS dependencies
- `composer run setup` - Initial project installation (copy env, key gen, migrate, npm install, build)
- `composer run dev` - Run server, queue, and Vite concurrently
- `php artisan serve` - Start local development server
- `npm run dev` - Start Vite development watcher
- `php artisan storage:link` - Create public storage symlink

### Database
- `php artisan migrate` - Run migrations
- `php artisan migrate:fresh --seed` - Wipe database and run seeders
- `php artisan make:migration name` - Create a new migration

### Code Quality
- `composer run test` - Run all tests (clears config first)
- `php artisan test --filter=<TestName>` - Run a single test
- `./vendor/bin/pint` - Format code with Laravel Pint (run before finishing tasks)

## Architecture & Structure

### Models (`app/Models/`)
- `Product` - Core entity with SKU, pricing, variants, and stock tracking.
- `ProductCategory` - Product classification for catalog filtering.
- `ProductVariant` - Size/color options for products.
- `ProductImage` - Product gallery (handles multiple uploads).
- `Banner` - Homepage carousel slides (image, title, description, sort order).
- `Setting` - Key-value store for global site configuration (e.g., WhatsApp number).

### Controllers (`app/Http/Controllers/`)
- `ProductController` - Public catalog, search, and detail views.
- `Admin/ContentAdminController` - Banner carousel CRUD (add/delete slides).
- `Admin/SettingAdminController` - Site-wide settings management.
- `Admin/ProductAdminController` - Product CRUD with variants and images.
- `Auth/` - Customized authentication logic (Breeze).

### Core Services
- `WhatsAppService` - Generates dynamic WhatsApp links based on product details and admin settings.

### Routing (`routes/`)
- `web.php` - Public routes and admin area.
- `auth.php` - Authentication-related routes.
- Admin path is configurable via `ADMIN_PATH` env var (default: `sr-admin`).

## Key Patterns & Design

- **Admin Access:** Protected by `auth` and `AdminMiddleware`. Access via `/{ADMIN_PATH}/dashboard`.
- **Layouts:** 
    - `AdminLayout` (admin area) uses a dedicated sidebar with dark secondary backgrounds and modern typography.
    - `AppLayout` (public storefront) uses soft tones and an elegant top navigation.
- **UI Typography:** 
    - Headings/Brand: `Playfair Display` (serif).
    - UI/Body: `Plus Jakarta Sans` (sans-serif).
- **WhatsApp Orders:** No cart system. Users click "Hubungi via WhatsApp" which opens a pre-formatted message based on `WhatsAppService`.
- **Dynamic Settings:** Use `Setting::get('key')` for site-wide configuration.
- **Eager Loading:** Use `with(['category', 'images', 'variants'])` in `ProductController` to prevent N+1 queries.
- **SEO Slugs:** Products use unique slug-based routing (`/produk/{product:slug}`).
