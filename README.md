# Saputra Rajoet — Fashion Rajut Shop

Platform katalog produk dan company profile untuk brand fashion rajut **Saputra Rajoet**, berbasis Laravel.

## Fitur Utama

- **Katalog Produk** — Halaman produk dengan filter kategori, sorting, dan detail lengkap (varian, harga, galeri foto)
- **Integrasi WhatsApp** — Tombol order langsung ke WhatsApp dengan pesan pre-formatted
- **Hero Carousel** — Slideshow banner beranda dengan teks dan foto yang dikelola admin
- **Marketplace Links** — Link ke Shopee dan TikTok Shop
- **Formulir Kontak** — Pesan masuk tersimpan di database, dikelola admin
- **Admin Panel** — Dashboard, manajemen produk, kategori, banner carousel, pesan masuk, pengaturan

## Tech Stack

| Layer | Teknologi |
|-------|-----------|
| Backend | Laravel 13, PHP 8.3 |
| Frontend | Blade, Tailwind CSS v4, Alpine.js v3 |
| Auth | Laravel Breeze (Admin only) |
| Build | Vite 8 |
| Test | PHPUnit 12 |

## Setup

```bash
# Clone & install
git clone <repo-url> && cd fashion-rajut-shop
composer install && npm install

# Setup environment
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build

# Atau gunakan shortcut:
composer run setup
```

## Development

```bash
# Jalankan server + vite bersamaan
composer run dev

# Atau manual
php artisan serve    # Backend
npm run dev          # Vite watcher
```

## Testing

```bash
composer run test              # Semua test
php artisan test --filter=X    # Test tertentu
./vendor/bin/pint              # Format kode
```

## Admin Panel

Akses admin di `/{ADMIN_PATH}/dashboard` (default: `/sr-admin/dashboard`).

Konfigurasi path via `.env`:
```
ADMIN_PATH=sr-admin
```

## Struktur Proyek

```
app/
├── Http/Controllers/
│   ├── Admin/           # CRUD produk, kategori, banner, pesan, pengaturan
│   ├── Auth/            # Login admin (Breeze)
│   ├── ContactController
│   └── ProductController
├── Models/              # Product, ProductCategory, ProductVariant, Banner, Setting, dll
└── Services/            # WhatsAppService
resources/views/
├── admin/               # Panel admin
├── components/          # Blade components (navbar, footer, product-card, dll)
├── layouts/             # App & admin layout
└── pages/               # Home, catalog, about, contact
```

## Lisensi

Proyek ini bersifat privat.
