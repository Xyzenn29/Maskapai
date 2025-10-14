# SkyWings - Sistem Maskapai Penerbangan

Website maskapai penerbangan modern dengan desain subtle, animasi 3D, dan role-based access control.

## Fitur Utama

### Role & Privilege:

**Admin:**
- Menambahkan, mengedit, menghapus penerbangan
- Menambahkan, mengedit, menghapus bandara
- Menambah, edit, hapus akun user
- Mengonfirmasi pesanan dari user
- Melihat history pesanan

**Maskapai:**
- Menambahkan, mengedit, menghapus penerbangan
- Menambahkan, mengedit, menghapus bandara
- Melihat daftar akun (read-only)
- Melihat history pesanan

**User:**
- Membeli/memesan tiket penerbangan
- Checkout dan pembayaran
- Membatalkan pesanan (pending)
- Melihat history pesanan

## Setup & Instalasi

### 1. Install Dependencies
```bash
composer install
npm install
```

### 2. Konfigurasi Environment
Salin `.env.example` ke `.env` (jika belum ada):
```bash
copy .env.example .env
```

Generate application key:
```bash
php artisan key:generate
```

### 3. Konfigurasi Database
Edit file `.env` dan sesuaikan konfigurasi database Anda:
```
DB_CONNECTION=sqlite
# atau gunakan MySQL:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=maskapai
# DB_USERNAME=root
# DB_PASSWORD=
```

Untuk SQLite, buat file database:
```bash
php artisan make:database database/database.sqlite
```

### 4. Migrasi & Seeder Database
Jalankan migrasi dan seeder untuk membuat tabel dan data sample:
```bash
php artisan migrate:fresh --seed
```

### 5. Build Assets
Build CSS dan JavaScript dengan Vite:
```bash
npm run build
```

Atau untuk development dengan hot reload:
```bash
npm run dev
```

### 6. Jalankan Aplikasi
```bash
php artisan serve
```

Aplikasi akan berjalan di: `http://localhost:8000`

## Akun Default

Setelah menjalankan seeder, gunakan akun berikut untuk login:

**Admin:**
- Email: `admin@maskapai.com`
- Password: `password`

**Maskapai:**
- Email: `maskapai@maskapai.com`
- Password: `password`

**User:**
- Email: `user@example.com`
- Password: `password`

## Desain & Teknologi

### Frontend:
- **TailwindCSS 4** - Framework CSS modern
- **Alpine.js** - JavaScript framework ringan untuk interaktivitas
- **Custom CSS Animations** - Animasi 3D card, floating elements, hover effects
- **Color Scheme** - Warna subtle dengan palette slate/blue

### Backend:
- **Laravel 12** - PHP Framework
- **MySQL/SQLite** - Database
- **Role-based Middleware** - Untuk access control

### Animasi 3D:
- Card 3D dengan hover effect
- Floating elements dengan parallax
- Plane animation yang bergerak
- Smooth transitions pada semua interaksi
- Hover lift effects pada cards
- Fade in animations dengan stagger

## Struktur Database

### Tables:
1. **users** - Data user dengan role (admin/maskapai/user)
2. **airports** - Data bandara
3. **flights** - Data penerbangan
4. **bookings** - Data pemesanan tiket

## Routes Penting

### Public:
- `/` - Home page
- `/login` - Halaman login
- `/register` - Halaman registrasi

### User:
- `/user/search` - Cari penerbangan
- `/user/dashboard` - Dashboard user
- `/user/history` - History pesanan

### Admin:
- `/admin/dashboard` - Dashboard admin
- `/admin/flights` - Kelola penerbangan
- `/admin/airports` - Kelola bandara
- `/admin/users` - Kelola user
- `/admin/bookings` - Kelola & konfirmasi pesanan

### Maskapai:
- `/maskapai/dashboard` - Dashboard maskapai
- `/maskapai/flights` - Kelola penerbangan
- `/maskapai/airports` - Kelola bandara
- `/maskapai/users` - Lihat daftar user

## Development

### Menambah Data Sample Lebih Banyak
Edit file `database/seeders/DatabaseSeeder.php` dan ubah loop penerbangan:
```php
for ($i = 1; $i <= 50; $i++) { // Ubah dari 20 ke 50
```

### Customisasi Warna
Edit file `resources/css/app.css` pada bagian `:root` untuk mengubah color scheme.

### Menambah Animasi
Tambahkan class CSS baru di `resources/css/app.css` dan gunakan di views Blade.

## Troubleshooting

### Error: "No application encryption key has been set"
```bash
php artisan key:generate
```

### Error Database Connection
Pastikan konfigurasi database di `.env` sudah benar dan database sudah dibuat.

### Assets tidak muncul
```bash
npm run build
php artisan optimize:clear
```

## License
Open-source project for learning purposes.
