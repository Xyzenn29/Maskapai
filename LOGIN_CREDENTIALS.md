# 🔐 Login Credentials

## 👨‍💼 Admin Account

**Email:** `admin@gmail.com`  
**Password:** `admin123`

### Navbar Menu:
- Home
- Penerbangan
- Bandara
- Daftar Akun
- Confirmation
- History

### Fitur Admin:
- ✅ Menambahkan, Mengedit, Menghapus Penerbangan
- ✅ Menambahkan, Mengedit, Menghapus Bandara
- ✅ Menambah, Edit, Hapus Akun User
- ✅ Mengonfirmasi Pesanan dari User
- ✅ Melihat History

---

## ✈️ Maskapai Account

**Email:** `maskapai@gmail.com`  
**Password:** `maskapai123`

### Navbar Menu:
- Home
- Penerbangan
- Bandara
- Daftar Akun
- History

### Fitur Maskapai:
- ✅ Menambahkan, Mengedit, Menghapus Penerbangan
- ✅ Menambahkan, Mengedit, Menghapus Bandara
- ✅ Melihat Daftar Akun (view only)
- ✅ Melihat History

---

## 🧪 Testing

### Test Admin:
1. Buka `http://maskapai.test/login`
2. Login dengan `admin@gmail.com` / `admin123`
3. Cek navbar ada: Home, Penerbangan, Bandara, Daftar Akun, Confirmation, History
4. Test CRUD untuk semua fitur

### Test Maskapai:
1. Logout dari admin
2. Login dengan `maskapai@gmail.com` / `maskapai123`
3. Cek navbar ada: Home, Penerbangan, Bandara, Daftar Akun, History
4. Test CRUD Penerbangan & Bandara
5. Verifikasi Daftar Akun hanya view-only (tidak bisa edit/hapus)

---

## 📊 Setup Database

Pastikan sudah menjalankan:

```bash
php artisan migrate:fresh --seed
```

Command ini akan membuat kedua akun dengan password yang sudah di-hash dengan Bcrypt.
