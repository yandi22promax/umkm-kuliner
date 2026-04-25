# 🍛 Warung Sari Rasa — Panduan Instalasi & Dokumentasi

> Studi Kasus Junior Web Programming — Sistem Pemesanan Makanan Online

---

## 📁 Struktur File Proyek

```
umkm-kuliner/
│
├── index.php               ← Halaman utama (beranda + menu + keranjang)
├── database.sql            ← Script pembuatan database & data awal
│
├── includes/
│   ├── koneksi.php         ← Modul koneksi database MySQL
│   └── api.php             ← Backend API (AJAX endpoint)
│
├── css/
│   └── style.css           ← Stylesheet utama
│
├── js/
│   └── app.js              ← Logic frontend (menu, keranjang, checkout)
│
└── admin/
    └── index.php           ← Panel admin manajemen pesanan
```

---

## 🛠️ Langkah Instalasi (XAMPP)

### LANGKAH 1 — Jalankan XAMPP

1. Buka **XAMPP Control Panel**
2. Klik tombol **Start** pada **Apache**
3. Klik tombol **Start** pada **MySQL**
4. Pastikan kedua status berubah menjadi **hijau/Running**

---

### LANGKAH 2 — Buat Database

1. Buka browser, akses: **http://localhost/phpmyadmin**
2. Klik tab **SQL** di bagian atas
3. Copy seluruh isi file `database.sql`
4. Paste ke kolom SQL di phpMyAdmin
5. Klik tombol **Go / Jalankan**
6. Verifikasi: database `umkm_kuliner` muncul di panel kiri
   dengan tabel: `kategori`, `menu`, `pelanggan`, `pesanan`, `detail_pesanan`

**Alternatif (Import file):**
1. Klik **New → umkm_kuliner** (buat database baru dulu)
2. Pilih database → klik tab **Import**
3. Pilih file `database.sql` → klik **Go**

---

### LANGKAH 3 — Copy File ke htdocs

1. Buka folder XAMPP (biasanya `C:\xampp\htdocs\`)
2. Buat folder baru: `umkm-kuliner`
3. Copy semua file proyek ke dalam folder tersebut

Struktur akhir: `C:\xampp\htdocs\umkm-kuliner\`

---

### LANGKAH 4 — Konfigurasi Koneksi Database

Buka file `includes/koneksi.php`, sesuaikan jika perlu:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');    // username MySQL XAMPP default
define('DB_PASS', '');        // password kosong (default XAMPP)
define('DB_NAME', 'umkm_kuliner');
```

> ⚠️ Jika Anda mengubah password MySQL, sesuaikan `DB_PASS`

---

### LANGKAH 5 — Akses Website

Buka browser dan akses:

| Halaman         | URL                                          |
|-----------------|----------------------------------------------|
| Website Utama   | http://localhost/umkm-kuliner/               |
| Panel Admin     | http://localhost/umkm-kuliner/admin/         |
| API Test        | http://localhost/umkm-kuliner/includes/api.php?action=get_menu |

---

## 📚 Dokumentasi Modul

### `includes/koneksi.php`
| Fungsi          | Keterangan                                    |
|-----------------|-----------------------------------------------|
| `buatKoneksi()` | Membuat dan mengembalikan objek koneksi MySQLi |
| `bersihkanInput()` | Sanitasi input dari SQL injection & XSS    |

### `includes/api.php`
| Endpoint                    | Metode | Keterangan                          |
|-----------------------------|--------|-------------------------------------|
| `?action=get_menu`          | GET    | Ambil semua menu per kategori       |
| `?action=get_kategori`      | GET    | Ambil daftar kategori               |
| `?action=buat_pesanan`      | POST   | Simpan pesanan baru ke database     |
| `?action=cek_pesanan&kode=` | GET    | Cek status pesanan berdasarkan kode |

### `js/app.js`
| Fungsi                   | Keterangan                                    |
|--------------------------|-----------------------------------------------|
| `muatMenu()`             | Fetch data menu dari API, render ke halaman   |
| `filterMenu(idKategori)` | Filter tampilan menu berdasarkan kategori     |
| `tambahKeKeranjang()`    | Tambah item ke array keranjang                |
| `ubahJumlah(id, delta)`  | Tambah/kurangi jumlah item di keranjang       |
| `perbaruiUI()`           | Update semua elemen UI keranjang              |
| `bukaCheckout()`         | Buka modal checkout dengan ringkasan pesanan  |
| `validasiField(field)`   | Validasi satu field form (email, telepon dll) |
| `kirimPesanan()`         | POST data pesanan ke API, tampilkan hasil     |
| `formatRupiah(angka)`    | Format angka ke string Rupiah Indonesia       |
| `tampilkanToast(pesan)`  | Tampilkan notifikasi sementara di layar       |

---

## 🔒 Keamanan yang Diterapkan

- **SQL Injection**: Semua input di-escape menggunakan `real_escape_string()`
- **XSS Prevention**: Input di-sanitasi dengan `htmlspecialchars()`
- **Input Validation**: Validasi client-side (JS) + server-side (PHP)
- **Prepared Statements**: Transaksi database menggunakan `begin_transaction()`
- **Email Validation**: `filter_var()` dengan `FILTER_VALIDATE_EMAIL`

---

## 🐛 Troubleshooting

| Masalah                        | Solusi                                               |
|--------------------------------|------------------------------------------------------|
| Menu tidak muncul              | Pastikan Apache & MySQL XAMPP aktif                  |
| Error koneksi database         | Cek konfigurasi di `includes/koneksi.php`            |
| Database tidak ada             | Jalankan ulang `database.sql` di phpMyAdmin          |
| Halaman blank / error PHP      | Aktifkan error display: tambah `error_reporting(E_ALL)` |
| Pesanan tidak tersimpan        | Cek Console browser (F12) untuk error AJAX           |

---

## 💻 Teknologi yang Digunakan

- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **CSS Framework**: Bootstrap 5.3
- **Backend**: PHP 8.x
- **Database**: MySQL (via XAMPP)
- **Server**: Apache (XAMPP)
- **Font**: Google Fonts (Playfair Display + Plus Jakarta Sans)
