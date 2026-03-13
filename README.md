# Manajemen Uji Kompetensi BNSP

## Ringkasan

Aplikasi manajemen uji kompetensi untuk kebutuhan BNSP.

## Layanan Oleh

PT Suka Teknologi Global - [pt-stg.com](https://pt-stg.com/)

## Tim Pengembang

- Full Stack: Fardan Nurhidayat - [Fardan-Nurhidayat](https://github.com/Fardan-Nurhidayat)
- Project Manager | QA: Nova Fatika - [SitiNovafatika031](https://github.com/SitiNovafatika031)

## Teknologi dan Library

### Backend

- PHP ^8.2
- Laravel Framework ^12.0
- Filament 5.0
- Filament Shield ^4.1
- Laravel Tinker ^2.10.1

### Backend (Dev)

- FakerPHP/Faker ^1.23
- Laravel Pail ^1.2.2
- Laravel Pint ^1.24
- Laravel Sail ^1.41
- Mockery ^1.6
- Nunomaduro/Collision ^8.6
- PHPUnit ^11.5.3

### Frontend

- Vite ^7.0.7
- Laravel Vite Plugin ^2.0.0
- Tailwind CSS ^4.0.0
- @tailwindcss/vite ^4.0.0
- Axios ^1.11.0
- Concurrently ^9.0.1

Detail lengkap dapat dilihat pada [composer.json](composer.json) dan [package.json](package.json).

## Persyaratan

- PHP 8.2+
- Composer
- Node.js dan npm

## Instalasi

1. Install dependency backend dan frontend
    - `composer install`
    - `npm install`
2. Buat file env dan generate key
    - `cp .env.example .env`
    - `php artisan key:generate`
3. Jalankan migrasi dan seeder
    - `php artisan migrate --seed`

## Menjalankan Aplikasi

- Development (server, queue, dan Vite):
    - `composer run dev`
- Build asset untuk production:
    - `npm run build`

## Pengujian

- `composer run test`

## Shield run

Is required to run the following command to generate permissions and roles, and give superadmin role to user.

1. Generate permissions dan roles
    - `php artisan shield:generate --all`

2. Give superadmin role to user
    - `php artisan shield:superadmin --user={iduser}`
