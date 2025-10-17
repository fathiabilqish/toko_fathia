# Beauty Glow Skincare - Sistem Manajemen Penjualan

Aplikasi penjualan skincare berbasis web menggunakan PHP Native dan MySQL.

## 📋 Fitur Aplikasi

### 1. Dashboard
- Statistik total produk, pelanggan, transaksi, dan pendapatan
- Tampilan produk terlaris
- Daftar transaksi terbaru

### 2. Manajemen Produk Skincare (CRUD)
- Tambah, edit, dan hapus produk
- Nama produk otomatis dikonversi ke HURUF KAPITAL
- Validasi stok tidak boleh negatif
- Indikator stok (merah jika < 10, hijau jika >= 10)

### 3. Manajemen Pelanggan (CRUD)
- Tambah, edit, dan hapus data pelanggan
- Fitur pencarian pelanggan berdasarkan nama

### 4. Manajemen Transaksi (CRUD)
- Tambah, edit, dan hapus transaksi
- Total harga otomatis dihitung (harga × jumlah)
- Validasi jumlah tidak boleh melebihi stok
- Stok otomatis berkurang saat transaksi dibuat
- Stok otomatis kembali saat transaksi dihapus
- Filter transaksi berdasarkan tanggal

### 5. Laporan Penjualan
- Total transaksi dan total pendapatan
- Top 5 produk terlaris
- Detail transaksi dengan filter periode
- Fitur cetak laporan (print)
- Fitur export ke CSV

## 🗄️ Struktur Database

### Database: `toko_fathia`

#### Tabel `barang`
- `id_barang` (INT, Primary Key, Auto Increment)
- `nama_barang` (VARCHAR 255) - Disimpan dalam HURUF KAPITAL
- `harga` (DECIMAL 15,2)
- `stok` (INT)
- `created_at` (TIMESTAMP)
- `updated_at` (TIMESTAMP)

#### Tabel `pembeli`
- `id_pembeli` (INT, Primary Key, Auto Increment)
- `nama_pembeli` (VARCHAR 255)
- `alamat` (TEXT)
- `created_at` (TIMESTAMP)
- `updated_at` (TIMESTAMP)

#### Tabel `transaksi`
- `id_transaksi` (INT, Primary Key, Auto Increment)
- `id_pembeli` (INT, Foreign Key ke pembeli)
- `id_barang` (INT, Foreign Key ke barang)
- `jumlah` (INT)
- `total_harga` (DECIMAL 15,2) - Otomatis dihitung
- `tanggal` (DATE)
- `created_at` (TIMESTAMP)
- `updated_at` (TIMESTAMP)

## 🚀 Cara Install

### 1. Persiapan
- Install XAMPP/WAMPP/LAMPP
- Aktifkan Apache dan MySQL

### 2. Import Database
```bash
1. Buka phpMyAdmin (http://localhost/phpmyadmin)
2. Buat database baru atau import file toko_fathia.sql
3. Database akan otomatis terisi dengan data sample
```

### 3. Konfigurasi Database
Edit file `config/database.php` jika perlu:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'toko_fathia');
```

### 4. Jalankan Aplikasi
```
http://localhost/toko_fathia/
```

## 📁 Struktur Folder

```
toko_fathia/
├── assets/
│   ├── css/
│   │   └── style.css          # Styling dengan tema pink
│   └── js/
│       └── script.js          # JavaScript functions
├── config/
│   └── database.php           # Konfigurasi koneksi database
├── includes/
│   ├── header.php             # Header & sidebar
│   └── footer.php             # Footer & scripts
├── index.php                  # Dashboard
├── barang.php                 # Manajemen Produk
├── pembeli.php                # Manajemen Pelanggan
├── transaksi.php              # Manajemen Transaksi
├── laporan.php                # Laporan Penjualan
├── toko_fathia.sql           # File SQL Database
└── README.md                  # Dokumentasi
```

## 🎨 Teknologi yang Digunakan

- **Backend:** PHP Native (tanpa framework)
- **Database:** MySQL/MariaDB
- **Frontend:** 
  - HTML5
  - CSS3 (Custom pink theme)
  - Bootstrap 5
  - Font Awesome 6
  - jQuery 3.6

## ✨ Fitur Tambahan

- ✅ Responsive Design (Mobile & Desktop)
- ✅ Tema Pink yang elegan untuk toko skincare
- ✅ Print friendly untuk laporan
- ✅ Export data ke CSV
- ✅ Auto-calculate total harga
- ✅ Real-time stock validation
- ✅ Konfirmasi sebelum hapus data
- ✅ Alert notifications
- ✅ Sidebar navigation dengan active state

## 📊 Data Sample

Aplikasi sudah dilengkapi dengan data sample:
- 10 produk skincare
- 7 pelanggan
- 12 transaksi

## 👤 Dibuat Oleh

**Fathia**
Sistem Manajemen Penjualan Skincare Beauty Glow

## 📅 Tanggal Presentasi

- 15 Oktober 2025 pukul 13.00-15.00
- 16 Oktober 2025 pukul 09.00-12.00
- 17 Oktober 2025 pukul 09.00-12.00

## 📝 Catatan

- Pastikan PHP versi 7.4 atau lebih tinggi
- Pastikan extension mysqli aktif di php.ini
- Untuk production, ganti password database default
- Aplikasi ini untuk keperluan edukasi dan pembelajaran

---

**Selamat Menggunakan! 🌸**
