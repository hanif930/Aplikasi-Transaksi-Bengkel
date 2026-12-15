# Aplikasi-Transaksi-Bengkel
Aplikasi untuk mengelola pencatatan bengkel
# AutoBengkel Pro - Sistem Informasi Manajemen Bengkel Berbasis PHP Native MVC

Aplikasi Web Manajemen Bengkel Mobil & Motor yang dibangun menggunakan arsitektur **PHP Native MVC (Model-View-Controller)** dengan operasi **CRUD lengkap**, antarmuka responsif modern (Bootstrap 5, FontAwesome 6), dan integrasi basis data MySQL (PDO).

---

## 🚀 Fitur Lengkap Aplikasi

### 1. 👤 Fitur untuk Pelanggan (Customer)
- **Booking Service Online**: Formulir reservasi servis kendaraan dengan estimasi jam kedatangan, pemilihan paket layanan, keluhan/catatan kendaraan, dan nomor polisi.
- **Tiket & Kode Booking**: Diberikan nomor antrean unik dan kode booking yang dapat dicetak/disimpan.
- **Cek Antrean (Real-Time)**: Papan antrean publik live dengan sistem polling otomatis per 10 detik tanpa perlu merefresh halaman browser.
- **Katalog Layanan & Estimasi Harga**: Informasi paket servis berkala, tune-up, servis AC, rem, spooring/balancing, serta estimasi durasi pengerjaan.

### 2. 🛠️ Fitur untuk Admin Bengkel
- **Manajemen Antrean & Check-in**: Verifikasi kedatangan unit kendaraan dari booking online, penugasan mekanik, dan penerbitan Work Order otomatis.
- **Work Order / Surat Perintah Kerja (SPK)**: CRUD SPK lengkap, penambahan jasa servis manual/katalog, penambahan suku cadang yang digunakan, dan perhitungan otomatis grand total.
- **Cetak Nota atau Invoice**: Cetak faktur servis resmi kasir bengkel dengan layout cetak printer yang rapi (`@media print`), detail jasa, suku cadang, dan pencatatan pembayaran (Cash, Transfer, QRIS, Debit).
- **Data Pelanggan & Riwayat Kendaraan**: Database pelanggan, daftar unit kendaraan yang dimiliki (mobil/motor), serta rekam jejak servis historis setiap kendaraan.

### 3. 📦 Manajemen Spare Part & Inventaris
- **Daftar Spare Part & Level Stok**: CRUD suku cadang, harga beli, harga jual, dan **peringatan dini stok kritis** (alert saat stok $\le$ minimum stok).
- **Pencatatan Barang Masuk & Keluar**: Form mutasi stok barang masuk (pembelian dari supplier/restock) dan barang keluar dengan nomor referensi dan log histori mutasi.

### 4. 🔧 Fitur untuk Mekanik
- **Tampilan Tugas Mekanik**: Dashboard khusus mekanik yang menampilkan daftar kendaraan yang ditugaskan kepada mereka.
- **Upgrade Progres Kerja**: Mekanik dapat mengubah status tahapan servis (*In Progress*, *Testing*, *Completed*), mengisi catatan perbaikan teknis, dan mengambil spare part langsung dari gudang sistem.

### 5. 📊 Fitur Lanjutan (Laporan Keuangan & Riwayat)
- **Laporan Keuangan & Laba Kotor**: Menghitung total omset pendapatan, rincian omset jasa vs penjualan part, Harga Pokok Penjualan (HPP) suku cadang, dan estimasi laba kotor bengkel.
- **Filter Periode Tanggal**: Fleksibilitas menyaring laporan berdasarkan rentang tanggal tertentu serta tombol cetak laporan.
- **Riwayat Seluruh Transaksi**: Catatan arsip invoice dan status pembayaran pelanggan.

---

## 📂 Struktur Direktori MVC

```text
bengkel/
├── app/
│   ├── config/
│   │   └── config.php                 # Konfigurasi database, BASE_URL dinamis, & helpers
│   ├── controllers/
│   │   ├── HomeController.php          # Landing page publik & katalog layanan
│   │   ├── BookingController.php       # Booking online & real-time queue API
│   │   ├── AuthController.php          # Login & logout user
│   │   ├── AdminController.php         # Dashboard admin, antrean & check-in, data pelanggan
│   │   ├── WorkOrderController.php     # CRUD SPK, item jasa & part, invoice & kasir
│   │   ├── SparepartController.php     # CRUD sparepart, stok, & mutasi barang
│   │   ├── MechanicController.php      # Dashboard tugas mekanik & update progres
│   │   └── ReportController.php        # Laporan laba rugi & riwayat transaksi
│   ├── core/
│   │   ├── App.php                     # Router Front Controller (URL parser)
│   │   ├── Controller.php              # Base controller (view, model, session check)
│   │   └── Database.php                # PDO MySQL Wrapper & Prepared Statements
│   ├── models/
│   │   ├── UserModel.php
│   │   ├── ServiceModel.php
│   │   ├── SparepartModel.php
│   │   ├── InventoryMutationModel.php
│   │   ├── BookingModel.php
│   │   ├── CustomerModel.php
│   │   ├── WorkOrderModel.php
│   │   └── TransactionModel.php
│   └── views/
│       ├── layouts/                    # Header, navbar, footer, alert
│       ├── home/                       # Beranda & katalog
│       ├── booking/                    # Form booking online, tiket, live queue
│       ├── auth/                       # Form login petugas/mekanik
│       ├── admin/                      # Dashboard admin, antrean, pelanggan & histori
│       ├── work_orders/                # Daftar SPK, form SPK baru, detail & invoice
│       ├── sparepart/                  # Stok sparepart, form part, pencatatan mutasi
│       ├── mechanic/                   # Daftar tugas & form upgrade progres
│       └── report/                     # Laporan laba rugi & riwayat transaksi
├── public/
│   ├── css/
│   │   └── style.css                   # Custom theme & print invoice styling
│   ├── js/
│   │   └── app.js                     # Real-time polling script & dynamic helpers
│   ├── .htaccess                       # URL rewriting ke index.php
│   └── index.php                       # Single entry point aplikasi
├── .htaccess                           # Root rewrite menuju public/
├── database.sql                        # Skema database MySQL + dummy data siap pakai
└── README.md                           # Dokumentasi panduan instalasi
```

---

## ⚙️ Panduan Instalasi & Menjalankan

### Cara 1: Menggunakan XAMPP / Laragon (Disarankan)
1. Buka XAMPP Control Panel dan aktifkan modul **Apache** dan **MySQL**.
2. Tempatkan folder proyek ini di dalam direktori `htdocs`, contoh: `C:\xampp\htdocs\bengkel`.
3. Buka browser dan buka **phpMyAdmin** (`http://localhost/phpmyadmin`).
4. Buat database baru dengan nama `bengkel_db`.
5. Klik tab **Import**, pilih file [database.sql](file:///c:/Users/Hi/Documents/bengkel/database.sql), lalu klik **Go** / **Impor**.
6. Akses aplikasi melalui browser di URL:
   ```text
   http://localhost/bengkel/public/
   ```
   *(Atau `http://localhost/bengkel/` jika mod_rewrite Apache aktif)*.

---

### Cara 2: Menggunakan PHP Built-in Server (Terminal / CMD)
1. Pastikan MySQL sudah menyala dan database `bengkel_db` sudah diimpor.
2. Buka terminal atau Command Prompt di folder proyek `bengkel`:
   ```bash
   cd c:\Users\Hi\Documents\bengkel
   php -S localhost:8000 -t public
   ```
3. Buka browser pada alamat:
   ```text
   http://localhost:8000
   ```

---

## 🔐 Akun Demo Bawaan untuk Pengujian

Semua akun demo di bawah ini menggunakan password: `admin123`

| Role | Username | Password | Deskripsi Hak Akses |
| :--- | :--- | :--- | :--- |
| **Super Admin** | `admin` | `admin123` | Akses penuh: manajemen antrean & check-in, buat SPK, kasir invoice, data pelanggan & riwayat servis, inventaris stok sparepart & mutasi barang, laporan keuangan lengkap. |
| **Mekanik** | `budi_mekanik` | `admin123` | Akses teknisi: tampilan tugas servis yang ditugaskan, upgrade progres pengerjaan, dan pengambilan suku cadang dari gudang. |
