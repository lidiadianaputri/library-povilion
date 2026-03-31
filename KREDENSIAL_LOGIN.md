# Kredensial Login Perpustakaan

## ⚠️ PENTING: Logout dan Login Ulang
Jika Anda sudah pernah login sebelumnya, silakan **LOGOUT** terlebih dahulu dan **LOGIN ULANG** agar role user terupdate dengan benar.

## Admin
- Email: `admin@gmail.com`
- Password: `123456`
- Role: Admin
- Nama: Admin Perpustakaan
- **Redirect ke**: `/dashboard` (Dashboard Admin)

## Petugas
- Email: `petugas@gmail.com`
- Password: `123456`
- Role: Petugas
- Nama: Petugas Perpustakaan
- **Redirect ke**: `/petugas/dashboard` (Dashboard Petugas)

## User/Peminjam

### User 1
- Email: `budi@gmail.com`
- Password: `123456`
- Role: Peminjam
- Nama: Budi Santoso
- **Redirect ke**: `/user/dashboard` (Dashboard User)

### User 2
- Email: `siti@gmail.com`
- Password: `123456`
- Role: Peminjam
- Nama: Siti Nurhaliza
- **Redirect ke**: `/user/dashboard` (Dashboard User)

### User 3
- Email: `ahmad@gmail.com`
- Password: `123456`
- Role: Peminjam
- Nama: Ahmad Rizki
- **Redirect ke**: `/user/dashboard` (Dashboard User)

---

## Catatan
- Semua password adalah `123456`
- Nama peminjam akan otomatis sesuai dengan nama yang terdaftar di database
- Email akan ditampilkan di form peminjaman
- **Admin** akan diarahkan ke `/dashboard` (Dashboard Admin)
- **Petugas** akan diarahkan ke `/petugas/dashboard` (Dashboard Petugas)
- **Peminjam** akan diarahkan ke `/user/dashboard` (Dashboard User)
- **Role akan ditampilkan di navbar untuk memastikan role sudah benar**
- Setiap role memiliki halaman dashboard tersendiri dengan fitur yang berbeda

## Troubleshooting
Jika role masih salah:
1. Klik tombol **Logout**
2. Login ulang dengan email yang benar
3. Periksa role di navbar (akan muncul di samping nama)

