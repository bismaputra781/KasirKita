# KasirKita 🧾

Aplikasi kasir restoran/cafe berbasis web yang dibangun menggunakan PHP, MySQL, dan Bootstrap 5.

---

## Fitur

- 🔐 Register & Login akun kasir
- 📊 Dashboard statistik pendapatan harian
- 🛒 Kasir — klik produk, keranjang otomatis, bayar & kembalian
- 📦 Manajemen produk (tambah, edit, hapus)
- 📋 Riwayat transaksi lengkap dengan detail item

---

## Teknologi

| Teknologi | Keterangan |
|---|---|
| PHP | Backend & logika aplikasi |
| MySQL | Database penyimpanan data |
| Bootstrap 5 (CDN) | Styling tampilan |
| XAMPP | Local server (Apache + MySQL) |

---

## Struktur Folder

```
kasirkita/
├── index.php                      ← Redirect otomatis
├── kasirkita.sql                  ← File database
├── config/
│   └── database.php               ← Koneksi database
├── classes/
│   ├── User.php                   ← Class login & register
│   ├── Produk.php                 ← Class CRUD produk
│   └── Transaksi.php              ← Class transaksi (extends Produk)
├── includes/
│   ├── header.php                 ← Navbar & sidebar reusable
│   ├── footer.php                 ← Footer reusable
│   └── functions.php              ← Fungsi helper
└── pages/
    ├── login.php
    ├── register.php
    ├── dashboard.php              ← Statistik harian
    ├── logout.php
    ├── produk/
    │   ├── index.php              ← Daftar produk
    │   ├── tambah.php
    │   └── edit.php
    └── transaksi/
        ├── index.php              ← Halaman kasir
        └── riwayat.php            ← Riwayat transaksi
```

---

## Cara Instalasi

**1. Clone atau download project**
```bash
git clone https://github.com/username/kasirkita.git
```
Letakkan folder di dalam htdocs XAMPP:
```
C:/xampp/htdocs/kasirkita/
```

**2. Buat database**
- Buka phpMyAdmin → `http://localhost/phpmyadmin`
- Buat database baru bernama `kasirkita`
- Import file `kasirkita.sql`

**3. Sesuaikan konfigurasi database**

Buka `config/database.php`:
```php
$host   = "localhost";
$dbname = "kasirkita";
$user   = "root";
$pass   = "";        // kosong untuk XAMPP default
```

**4. Jalankan aplikasi**
```
http://localhost/kasirkita
```

---

## Cara Penggunaan

### 🆕 Pengguna Baru — Buat Akun Dulu!

Aplikasi ini memerlukan akun untuk bisa digunakan. Ikuti langkah berikut:

1. Buka `http://localhost/kasirkita`
2. Kamu akan diarahkan ke halaman **Login**
3. Karena belum punya akun, klik link **"Daftar di sini"** di bawah tombol Login
4. Isi form register:
   - **Nama Lengkap** — nama kasir
   - **Email** — email aktif
   - **Password** — minimal 6 karakter
   - **Konfirmasi Password** — ulangi password
5. Klik tombol **"Daftar"**
6. Setelah berhasil, klik **"Login di sini"** dan masuk dengan akun yang baru dibuat

---

### Setelah Login

| Menu | Cara Pakai |
|---|---|
| **Dashboard** | Lihat statistik pendapatan & transaksi hari ini |
| **Kasir** | Klik produk → masuk keranjang → isi jumlah bayar → klik Bayar |
| **Produk** | Kelola menu restoran (tambah, edit, hapus) |
| **Riwayat** | Lihat semua transaksi + klik 👁️ untuk detail item |

---

## Database

```sql
TABLE users             → id, nama, email, password, created_at
TABLE kategori          → id, nama
TABLE produk            → id, kategori_id, nama, harga, stok, deskripsi
TABLE transaksi         → id, user_id, kode, total, bayar, kembalian, created_at
TABLE detail_transaksi  → id, transaksi_id, produk_id, nama_produk, harga, qty, subtotal
```

---

## Developer

Dibuat sebagai tugas mata kuliah pemrograman berbasis objek menggunakan PHP murni tanpa framework.
