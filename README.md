<h1> DRAMASHORT</h1>

```
├── app/
│   ├── Console/Commands/        # Artisan commands
│   ├── Helpers/                  # Helper utilities (Crypto, Image)
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/              # API Controllers per platform
│   │   │   │   ├── ReelShortController
│   │   │   │   ├── DramaBoxController
│   │   │   │   ├── PineDramaController
│   │   │   │   ├── ShortMaxController
│   │   │   │   ├── NetShortController
│   │   │   │   ├── MeloloController
│   │   │   │   ├── FreeReelsController
│   │   │   │   ├── DramaNovaController
│   │   │   │   ├── GoodShortController
│   │   │   │   ├── DramaWaveController
│   │   │   │   ├── FlickReelsController
│   │   │   │   ├── IDramaController
│   │   │   │   ├── StarShortController
│   │   │   │   ├── DramaBiteController
│   │   │   │   └── ProxyController
│   │   │   ├── WebController     # Web route handlers
│   │   │   └── DramaController
│   │   └── Middleware/
│   ├── Models/                   # Eloquent models
│   ├── Providers/                # Service providers
│   ├── Services/                 # Business logic services
│   │   ├── AnichinService
│   │   ├── ApiService
│   │   └── HttpClientService
│   └── Traits/                   # Reusable traits
│       └── PlatformApiTrait
├── config/                       # Konfigurasi aplikasi
├── database/
│   ├── migrations/               # Database migrations
│   └── seeders/                  # Database seeders
├── resources/
│   ├── css/                      # Global CSS
│   ├── js/                       # React + TypeScript components
│   │   ├── components/
│   │   ├── detail.tsx
│   │   ├── react.tsx
│   │   ├── watch.tsx
│   │   └── app.js
│   └── views/                    # Blade templates
│       ├── layouts/app.blade.php
│       ├── home.blade.php
│       ├── search.blade.php
│       ├── detail.blade.php
│       ├── watch.blade.php
│       └── browse.blade.php
├── routes/
│   ├── web.php                   # Web routes
│   ├── api.php                   # API routes
│   └── console.php               # Console routes
├── compose.yaml                  # Docker Compose (Laravel Sail)
├── composer.json
├── package.json
└── vite.config.js
```


### Setup

```bash
# 1. Clone repositori
git clone https://github.com/fremunice/dramashort
cd dramashort

# 2. Install dependencies PHP
composer install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Install & build frontend assets
npm install
npm run build

# 5. Jalankan migrasi database
php artisan migrate

# 6. (Opsional) Seed database
php artisan db:seed
```

### Development

```bash
# Menjalankan development server dengan Vite
composer run dev
```

Perintah `composer run dev` akan menjalankan secara bersamaan:
- `php artisan serve` — Laravel development server
- `php artisan queue:listen` — Queue worker
- `php artisan pail` — Log viewer
- `npm run dev` — Vite HMR

### Docker (Laravel Sail)

```bash
# Setup Sail
composer run setup

# Atau manual
php artisan sail:install
./vendor/bin/sail up -d
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

## 🧪 Testing

```bash
# Jalankan semua test
composer test

# Atau manual
php artisan test
```

## 🔧 Scripts Available

| Script                  | Deskripsi                                       |
| ----------------------- | ------------------------------------------------ |
| `composer run setup`    | Setup lengkap (install deps, migrate, build)     |
| `composer run dev`      | Jalankan dev server + queue + logs + Vite        |
| `composer run test`     | Jalankan test suite                              |
| `npm run build`         | Build frontend assets                            |
| `npm run dev`           | Vite development server dengan HMR               |

## 🐳 Docker Environment

Aplikasi sudah dikonfigurasi dengan **Laravel Sail** menggunakan `compose.yaml`:

| Service      | Image        | Port            |
| ------------ | ------------ | --------------- |
| **app**      | `sail-8.5`   | `80`, `5173`    |
| **mysql**    | `mysql:8.4`  | `3306`          |
| **redis**    | `redis:alpine`| `6379`          |

## 🗺️ Web Routes

| Method | URL                           | Description               |
| ------ | ----------------------------- | ------------------------- |
| GET    | `/`                           | Halaman utama             |
| GET    | `/search?q=`                  | Pencarian drama           |
| GET    | `/detail/{platform}/{id}`     | Detail drama              |
| GET    | `/watch/{platform}/{id}?ep=1` | Pemutar video & episode   |

## 🤝 Kontribusi

Silakan buka *issue* atau kirim *pull request* untuk perbaikan atau fitur baru.

## 📄 Lisensi

[MIT License](LICENSE.md) — Hak cipta © 2026 DramaShort.
