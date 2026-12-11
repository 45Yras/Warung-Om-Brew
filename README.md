# Sistem Informasi Laporan Transaksi UMKM — Warung "Om Brew"

Aplikasi kasir & laporan UMKM berbasis PHP native + MySQL (XAMPP), tanpa framework, siap pakai.

## 📁 Isi Folder
```
warung-om-brew/
├── database/warung_om_brew.sql   -> file database untuk di-import
├── config/koneksi.php            -> pengaturan koneksi database
├── includes/                     -> header, sidebar, footer, fungsi bantu
├── assets/                       -> css & folder upload gambar
├── login.php, logout.php, index.php, dashboard.php
├── produk.php + produk_simpan.php + produk_hapus.php
├── kasir.php + kasir_proses.php + struk.php
├── riwayat.php + riwayat_detail.php + riwayat_hapus.php
├── laporan.php + laporan_export_csv.php
├── profil.php + profil_simpan.php
└── pengguna.php + pengguna_simpan.php + pengguna_hapus.php
```

## 🚀 Cara Instalasi di XAMPP

1. **Install XAMPP** (jika belum ada) dari https://www.apachefriends.org
2. **Copy folder** `warung-om-brew` ke dalam folder `htdocs` XAMPP.
   - Windows biasanya: `C:\xampp\htdocs\warung-om-brew`
   - Mac: `/Applications/XAMPP/htdocs/warung-om-brew`
3. **Jalankan XAMPP Control Panel**, start **Apache** dan **MySQL**.
4. Buka browser ke `http://localhost/phpmyadmin`
5. Klik **New** (buat database baru) → beri nama `warung_om_brew` (opsional, karena file SQL sudah membuatkannya otomatis) → lalu klik tab **Import** → pilih file `database/warung_om_brew.sql` → klik **Go/Import**.
   - Cara lain: klik tab **SQL** pada phpMyAdmin lalu tempel isi file `warung_om_brew.sql`, kemudian jalankan.
6. Buka browser ke:
   ```
   http://localhost/warung-om-brew/
   ```
7. Login menggunakan akun demo:
   - **Admin/Pemilik** → username: `admin`, password: `admin123`
   - **Kasir** → username: `kasir`, password: `kasir123`

> Jika password MySQL root Anda tidak kosong, atau nama database/host berbeda, ubah pengaturannya di file `config/koneksi.php`.

## 🔑 Hak Akses
| Fitur                        | Admin/Pemilik | Kasir |
|-------------------------------|:---:|:---:|
| Dashboard                     | ✅ | ✅ |
| Data Produk (CRUD)            | ✅ | ✅ |
| Kasir / Transaksi              | ✅ | ✅ |
| Riwayat Transaksi (lihat/cetak)| ✅ | ✅ |
| Hapus Transaksi                | ✅ | ❌ |
| Laporan                        | ✅ | ✅ |
| Manajemen Pengguna              | ✅ | ❌ |
| Edit Profil UMKM                | ✅ | ❌ (hanya lihat) |

## ✨ Fitur yang tersedia
- Login dengan session & password ter-enkripsi (bcrypt)
- Dashboard ringkasan (penjualan hari ini, jumlah transaksi, produk terjual, pendapatan bulan ini) + menu makanan/minuman
- Data Produk: tambah/edit/hapus/reset, kategori Makanan/Minuman, upload foto, status Aktif/Nonaktif, indikator stok menipis
- Kasir: pilih produk → keranjang otomatis menghitung subtotal & total, diskon, metode pembayaran (Tunai/QRIS/Transfer/E-Wallet), hitung kembalian otomatis, **stok otomatis berkurang** setelah transaksi, cetak struk
- Riwayat Transaksi: filter tanggal & pencarian nomor transaksi, lihat detail, cetak ulang struk, hapus (admin)
- Laporan: Harian/Mingguan/Bulanan/Tahunan atau rentang custom, rekap per metode pembayaran, produk terlaris, cetak laporan, **export Excel (CSV)**
- Profil UMKM: lihat & edit info warung, upload logo
- Manajemen Pengguna: tambah/edit/hapus akun, atur role Admin/Kasir, aktif/nonaktif akun
- Struktur tabel sudah termasuk kolom **status transaksi** (Selesai/Dibatalkan) yang sebelumnya belum ada di rancangan form, agar riwayat transaksi bisa menampilkan status dengan benar

## 🛠 Catatan Teknis
- Menggunakan PDO + prepared statement (aman dari SQL Injection)
- Password disimpan ter-hash dengan `password_hash()` (bcrypt), tidak plain text
- Nomor transaksi otomatis (format `TRXyymmdd0001`)
- Perhitungan stok terkunci saat transaksi berjalan (`SELECT ... FOR UPDATE`) untuk mencegah stok minus jika dua kasir input bersamaan
- Export laporan berformat CSV (bisa langsung dibuka Excel/Google Sheets tanpa perlu library tambahan)

## 📌 Saran Pengembangan Lanjutan (opsional)
- Tambah grafik penjualan (misalnya pakai Chart.js)
- Tambah export laporan ke PDF (misal pakai library TCPDF/mPDF via Composer)
- Tambah backup database otomatis
- Tambah fitur diskon per-produk / promo
