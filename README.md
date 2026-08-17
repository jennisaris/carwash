# 🚗 CarWash - Premium Car Wash & Detailing Booking Platform

A modern, responsive car wash and car detailing booking web application built with **Laravel 11**, **Filament PHP Admin Panel**, **Tailwind CSS**, and **MySQL**.

---

## ✨ Fitur Utama (Features)

1. **Frontend Booking Flow**:
   - Pemilihan lokasi kota & pencarian nama / alamat bengkel.
   - Filter daftar bengkel berdasarkan layanan & kota.
   - Halaman detail bengkel lengkap dengan galeri foto, list layanan, testimoni, dan deskripsi.
   - Pemilihan hari (**Today / Tomorrow**) dan slot jam dinamis (*anti-overbooking* otomatis menonaktifkan jam yang sudah terisi).
2. **Kupon Diskon & Promo**:
   - Menu daftar kupon aktif dengan tombol salin interaktif.
   - Fitur terapkan / hapus kode promo di halaman pembayaran dengan kalkulasi diskon otomatis.
3. **Konfirmasi & Integrasi WhatsApp**:
   - Tombol deep-link WhatsApp CS dengan template format pesan siap kirim (No. Transaksi, Nama, Layanan, Tanggal/Jam, dan Total Biaya).
4. **Pengecekan Status Booking**:
   - Pelanggan dapat memantau status pesanan dan bukti pembayaran dengan nomor TRX ID dan nomor telepon.
5. **Filament Admin Panel**:
   - Dashboard pengelolaan Kota, Layanan Cuci Mobil, Toko / Bengkel Mitra, dan Transaksi Booking.
   - Akses: `/admin` (Default: `admin@carwash.com` / `password`).

---

## 🚀 Panduan Instalasi (Local & Production Setup)

### 1. Clone Repositori
```bash
git clone https://github.com/jennisaris/carwash.git
cd carwash
```

### 2. Install Dependency
```bash
composer install
npm install && npm run build
```

### 3. Konfigurasi Environment (`.env`)
Salin file `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```
Sesuaikan konfigurasi database Anda di `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=carwash_app
DB_USERNAME=root
DB_PASSWORD=
```
Generate App Key:
```bash
php artisan key:generate
```

### 4. Setup Database
Pilih salah satu cara berikut:

**Opsi A (Import File SQL yang Disediakan - Sangat Direkomendasikan untuk Production)**:
File dump database lengkap sudah tersedia di root: `carwash_app.sql` atau `database/carwash_app.sql`.
```bash
# Menggunakan MySQL CLI
mysql -u root -p carwash_app < carwash_app.sql
```

**Opsi B (Migrate & Seeder Otomatis)**:
```bash
php artisan migrate:fresh --seed
```

### 5. Link Storage Asset
```bash
php artisan storage:link
```

### 6. Jalankan Server
```bash
php artisan serve
```
Akses aplikasi melalui browser:
* **Frontend Customer**: [http://127.0.0.1:8000](http://127.0.0.1:8000)
* **Admin Panel Filament**: [http://127.0.0.1:8000/admin](http://127.0.0.1:8000/admin) (Login: `admin@carwash.com` / `password`)

---

## 📁 Struktur Database & Asset
* `carwash_app.sql` : Dump database MySQL siap pakai.
* `database/seeders/` : Seeder dummy data lengkap (Cities, CarServices, CarStores, Coupons, BookingTransactions).
* `storage/app/public/` : Thumbnail bengkel, ikon layanan, dan foto galeri.

---

## 📄 Lisensi
Hak Cipta &copy; 2026 CarWash App. Dikembangkan dengan Laravel Framework.
