# 🔐 Login Credentials

## Admin Account (Full Access)

**Email:** `admin@gmail.com`  
**Password:** `admin123`

### Admin Capabilities:
- ✅ Menambahkan, Mengedit, Menghapus Penerbangan
- ✅ Menambahkan, Mengedit, Menghapus Bandara
- ✅ Menambah, Edit, Hapus Akun User
- ✅ Mengonfirmasi Pesanan dari User
- ✅ Melihat History Semua Pemesanan

**Dashboard Admin:** `http://maskapai.test/admin/dashboard`

---

## Maskapai Account

**Email:** `maskapai@maskapai.com`  
**Password:** `password`

### Maskapai Capabilities:
- ✅ Menambahkan, Mengedit, Menghapus Penerbangan
- ✅ Menambahkan, Mengedit, Menghapus Bandara
- ✅ Melihat Daftar User (read-only)
- ✅ Melihat History Pemesanan

**Dashboard Maskapai:** `http://maskapai.test/maskapai/dashboard`

---

## User Account (Customer)

**Email:** `user@example.com`  
**Password:** `password`

### User Capabilities:
- ✅ Cari & Booking Penerbangan
- ✅ Checkout Pemesanan
- ✅ Batalkan Pesanan (pending only)
- ✅ Lihat History Pemesanan

**Dashboard User:** `http://maskapai.test/user/dashboard`

---

## Flow Aplikasi

1. **Buka website** → Redirect otomatis ke halaman login
2. **Register akun baru** → Otomatis login dan redirect ke dashboard user
3. **Login dengan akun** → Redirect ke dashboard sesuai role:
   - Admin → Admin Dashboard
   - Maskapai → Maskapai Dashboard
   - User → Home/User Dashboard
4. **Logout** → Redirect kembali ke halaman login

---

## Testing Admin Features

### 1. CRUD Penerbangan
- Login sebagai admin
- Klik "Kelola Penerbangan" dari dashboard
- Tambah penerbangan baru
- Edit penerbangan existing
- Hapus penerbangan

### 2. CRUD Bandara
- Klik "Kelola Bandara" dari dashboard
- Tambah bandara baru
- Edit bandara existing
- Hapus bandara

### 3. CRUD User Accounts
- Klik "Kelola Pengguna" dari dashboard
- Tambah user baru (bisa pilih role: user, maskapai, admin)
- Edit user existing
- Hapus user

### 4. Konfirmasi Pesanan
- Klik "Kelola Pemesanan" dari dashboard
- Lihat pesanan dengan status "pending"
- Klik "Konfirmasi" untuk approve pesanan
- Klik "Batalkan" untuk reject pesanan

### 5. Lihat History
- Klik "History" dari sidebar
- Lihat semua pesanan yang pernah dibuat (confirmed & cancelled)

---

## Database Setup (Jika Belum)

```bash
# Generate key
php artisan key:generate

# Run migrations dan seeder
php artisan migrate:fresh --seed

# Build assets
npm run build
```

Setelah seeder dijalankan, semua akun di atas akan otomatis tersedia di database.

---

## Notes

- Semua password default adalah `password`
- Data sample termasuk 8 bandara dan 20 penerbangan
- Admin memiliki akses penuh ke semua fitur
- User baru yang register akan otomatis memiliki role "user"
