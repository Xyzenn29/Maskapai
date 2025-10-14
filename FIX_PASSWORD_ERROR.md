# 🔧 Fix Password Hash Error

## Problem
Error: "This password does not use the Bcrypt algorithm"

Ini terjadi karena password di database belum di-hash dengan benar.

## Solusi

### Jalankan perintah ini di terminal:

```bash
php artisan migrate:fresh --seed
```

Perintah ini akan:
1. ✅ Drop semua tabel
2. ✅ Buat ulang semua tabel
3. ✅ Isi database dengan data dummy (termasuk admin dengan password ter-hash)

### Setelah seeder selesai, coba login dengan:

**Admin:**
- Email: `admin@maskapai.com`
- Password: `password`

**Maskapai:**
- Email: `maskapai@maskapai.com`
- Password: `password`

**User:**
- Email: `user@example.com`
- Password: `password`

## Verifikasi

Setelah menjalankan seeder, buka browser dan coba login. Jika masih error, jalankan:

```bash
php artisan optimize:clear
```

Kemudian refresh browser dan coba lagi.

## Catatan

Data seeder sudah menggunakan `Hash::make()` untuk encrypt password dengan Bcrypt, jadi setelah migration fresh selesai, login akan berfungsi normal.
