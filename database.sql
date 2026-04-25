-- ============================================================
-- DATABASE: umkm_kuliner
-- Dibuat untuk: Studi Kasus Junior Web Programming
-- Deskripsi: Sistem Pemesanan Makanan Online
-- ============================================================

CREATE DATABASE IF NOT EXISTS umkm_kuliner 
  CHARACTER SET utf8mb4 
  COLLATE utf8mb4_unicode_ci;

USE umkm_kuliner;

-- -------------------------------------------------------
-- TABEL: kategori
-- Menyimpan kategori menu makanan
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS kategori (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(100) NOT NULL,
  ikon VARCHAR(50) DEFAULT '🍽️',
  urutan INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -------------------------------------------------------
-- TABEL: menu
-- Menyimpan daftar menu makanan/minuman
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS menu (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_kategori INT NOT NULL,
  nama_menu VARCHAR(150) NOT NULL,
  deskripsi TEXT,
  harga DECIMAL(10,0) NOT NULL,
  gambar VARCHAR(255) DEFAULT 'default.jpg',
  tersedia TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_kategori) REFERENCES kategori(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- -------------------------------------------------------
-- TABEL: pelanggan
-- Menyimpan data pelanggan yang memesan
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS pelanggan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_lengkap VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL,
  telepon VARCHAR(20) NOT NULL,
  alamat TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -------------------------------------------------------
-- TABEL: pesanan
-- Header pesanan utama
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS pesanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode_pesanan VARCHAR(20) UNIQUE NOT NULL,
  id_pelanggan INT NOT NULL,
  total_harga DECIMAL(12,0) NOT NULL,
  status ENUM('pending','diproses','selesai','dibatalkan') DEFAULT 'pending',
  catatan TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id)
) ENGINE=InnoDB;

-- -------------------------------------------------------
-- TABEL: detail_pesanan
-- Item-item di dalam setiap pesanan
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS detail_pesanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_pesanan INT NOT NULL,
  id_menu INT NOT NULL,
  nama_menu VARCHAR(150) NOT NULL,
  harga_satuan DECIMAL(10,0) NOT NULL,
  jumlah INT NOT NULL DEFAULT 1,
  subtotal DECIMAL(12,0) NOT NULL,
  FOREIGN KEY (id_pesanan) REFERENCES pesanan(id) ON DELETE CASCADE,
  FOREIGN KEY (id_menu) REFERENCES menu(id)
) ENGINE=InnoDB;

-- ============================================================
-- DATA AWAL (SEED DATA)
-- ============================================================

-- Kategori
INSERT INTO kategori (nama_kategori, ikon, urutan) VALUES
('Makanan Utama', '🍛', 1),
('Makanan Ringan', '🍟', 2),
('Minuman', '🥤', 3),
('Dessert', '🍮', 4);

-- Menu Makanan Utama
INSERT INTO menu (id_kategori, nama_menu, deskripsi, harga) VALUES
(1, 'Nasi Goreng Spesial', 'Nasi goreng dengan telur, ayam, dan sayuran segar, disajikan dengan kerupuk dan acar', 25000),
(1, 'Ayam Bakar Madu', 'Ayam bakar bumbu madu dengan nasi putih hangat dan lalapan segar', 32000),
(1, 'Mie Goreng Jawa', 'Mie goreng bumbu khas Jawa dengan ayam suwir dan telur mata sapi', 22000),
(1, 'Soto Ayam', 'Soto ayam kuah bening dengan suwiran ayam, telur, dan bihun', 20000),
(1, 'Nasi Rendang', 'Nasi putih dengan rendang daging sapi empuk dan santan yang kaya rempah', 38000);

-- Menu Makanan Ringan
INSERT INTO menu (id_kategori, nama_menu, deskripsi, harga) VALUES
(2, 'Pisang Goreng Keju', 'Pisang goreng crispy dengan topping keju leleh dan susu kental manis', 15000),
(2, 'Gorengan Mix', 'Tahu goreng, tempe, bakwan, dan perkedel isi 5 pcs', 12000),
(2, 'Kentang Goreng', 'Kentang goreng crispy dengan saus sambal dan mayones', 18000);

-- Menu Minuman
INSERT INTO menu (id_kategori, nama_menu, deskripsi, harga) VALUES
(3, 'Es Teh Manis', 'Teh manis dingin segar dengan es batu', 8000),
(3, 'Es Jeruk', 'Jeruk peras segar dengan es batu dan sedikit gula', 10000),
(3, 'Jus Alpukat', 'Jus alpukat segar dengan susu kental manis dan sirup cokelat', 18000),
(3, 'Kopi Susu', 'Kopi robusta dengan susu segar, manis pas dan aroma kopi kuat', 15000);

-- Menu Dessert
INSERT INTO menu (id_kategori, nama_menu, deskripsi, harga) VALUES
(4, 'Puding Cokelat', 'Puding cokelat lembut dengan saus vla vanilla yang creamy', 12000),
(4, 'Es Campur', 'Es campur segar dengan alpukat, nangka, kolang-kaling, dan sirup merah', 16000),
(4, 'Klepon', 'Kue klepon tradisional dari tepung beras, isi gula merah, balut kelapa parut', 10000);

-- ============================================================
-- VIEW: laporan_pesanan (untuk admin)
-- ============================================================
CREATE OR REPLACE VIEW laporan_pesanan AS
SELECT 
  p.kode_pesanan,
  pl.nama_lengkap AS nama_pelanggan,
  pl.telepon,
  p.total_harga,
  p.status,
  p.created_at AS waktu_pesan
FROM pesanan p
JOIN pelanggan pl ON p.id_pelanggan = pl.id
ORDER BY p.created_at DESC;
