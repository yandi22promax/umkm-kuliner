<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Warung Sari Rasa - Pesan makanan lezat secara online">
  <title>🍛 Warung Sari Rasa - Pemesanan Online</title>

  <!-- Bootstrap 5 CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

  <!-- Custom Stylesheet -->
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- ============================================================
     NAVBAR
     ============================================================ -->
<nav class="navbar">
  <a class="navbar-brand" href="#">
    🍛 Warung <span>Sari Rasa</span>
  </a>
  <div class="navbar-nav">
    <a href="#hero" class="nav-link">Beranda</a>
    <a href="#menu"  class="nav-link">Menu</a>
    <button id="btn-keranjang" class="nav-link">
      🛒 Keranjang
      <span class="keranjang-badge" id="keranjang-badge">0</span>
    </button>
  </div>
</nav>

<!-- ============================================================
     HERO SECTION (Beranda)
     ============================================================ -->
<section id="hero">
  <span class="hero-emoji">🍛</span>
  <h1>Nikmati <span>Cita Rasa</span><br>Terbaik di Rumah</h1>
  <p>Pesan makanan lezat dari Warung Sari Rasa — dibuat segar setiap hari dengan bahan pilihan terbaik.</p>
  <button class="btn-hero" id="btn-lihat-menu">🍽️ Lihat Menu Kami</button>
</section>

<!-- ============================================================
     SECTION MENU / KATALOG
     ============================================================ -->
<section id="menu">
  <div class="section-title">
    <h2>Menu Pilihan</h2>
    <p>Temukan makanan dan minuman favoritmu</p>
  </div>

  <!-- Filter Kategori -->
  <div class="filter-kategori" id="filter-kategori">
    <!-- Diisi oleh JavaScript -->
  </div>

  <!-- Grid Menu -->
  <div class="grid-menu" id="grid-menu">
    <!-- Diisi oleh JavaScript dari database -->
  </div>
</section>

<!-- ============================================================
     SIDEBAR KERANJANG BELANJA
     ============================================================ -->
<div class="keranjang-overlay" id="keranjang-overlay"></div>

<aside class="keranjang-sidebar" id="keranjang-sidebar">
  <div class="keranjang-header">
    <h3>🛒 Keranjang Belanja</h3>
    <button class="btn-tutup-keranjang" id="btn-tutup-keranjang" title="Tutup">✕</button>
  </div>

  <div class="keranjang-body" id="isi-keranjang">
    <div class="keranjang-kosong">
      <span class="ikon">🛒</span>
      <p>Keranjang masih kosong</p>
      <small>Tambahkan menu favoritmu!</small>
    </div>
  </div>

  <div class="keranjang-footer">
    <div class="keranjang-total">
      <span>Total</span>
      <span id="total-keranjang">Rp 0</span>
    </div>
    <button class="btn-checkout" id="btn-checkout">
      🚀 Lanjut ke Checkout
    </button>
  </div>
</aside>

<!-- ============================================================
     MODAL CHECKOUT (Form Pemesanan)
     ============================================================ -->
<div class="modal-overlay" id="modal-checkout">
  <div class="modal-box">
    <div class="modal-header">
      <h3>📝 Form Checkout</h3>
      <button class="btn-tutup-keranjang" id="btn-tutup-checkout">✕</button>
    </div>

    <div class="modal-body">

      <!-- Ringkasan pesanan -->
      <div class="ringkasan-pesanan">
        <h4>📋 Ringkasan Pesanan</h4>
        <div id="ringkasan-checkout"></div>
      </div>

      <!-- Form data pelanggan -->
      <form id="form-checkout" novalidate>

        <div class="form-group">
          <label for="inp-nama">Nama Lengkap <span class="wajib">*</span></label>
          <input type="text" id="inp-nama" class="form-control"
                 placeholder="Contoh: Budi Santoso" maxlength="150">
          <div class="pesan-error"></div>
        </div>

        <div class="form-group">
          <label for="inp-email">Email <span class="wajib">*</span></label>
          <input type="email" id="inp-email" class="form-control"
                 placeholder="contoh@email.com" maxlength="150">
          <div class="pesan-error"></div>
        </div>

        <div class="form-group">
          <label for="inp-telepon">No. Telepon <span class="wajib">*</span></label>
          <input type="tel" id="inp-telepon" class="form-control"
                 placeholder="08xxxxxxxxxx" maxlength="15">
          <div class="pesan-error"></div>
        </div>

        <div class="form-group">
          <label for="inp-alamat">Alamat Lengkap <span class="wajib">*</span></label>
          <textarea id="inp-alamat" class="form-control" rows="3"
                    placeholder="Jl. Contoh No. 1, Kelurahan, Kecamatan, Kota"
                    maxlength="500"></textarea>
          <div class="pesan-error"></div>
        </div>

        <div class="form-group">
          <label for="inp-catatan">Catatan Tambahan (opsional)</label>
          <textarea id="inp-catatan" class="form-control" rows="2"
                    placeholder="Contoh: Tidak pakai pedas, tambah nasi, dll"
                    maxlength="255"></textarea>
        </div>

        <button type="button" class="btn-kirim" id="btn-kirim">
          🚀 Pesan Sekarang
        </button>

      </form>
    </div>
  </div>
</div>

<!-- ============================================================
     MODAL SUKSES
     ============================================================ -->
<div class="modal-overlay" id="modal-sukses">
  <div class="modal-box">
    <div class="sukses-box">
      <span class="sukses-ikon">🎉</span>
      <h3>Pesanan Diterima!</h3>
      <p>Terima kasih! Pesanan Anda sedang kami proses.</p>
      <div class="kode-pesanan-display" id="kode-pesanan-sukses"></div>
      <p style="font-size:0.85rem; color:#888; margin-bottom:1rem">
        Total: <strong id="total-pesanan-sukses"></strong><br>
        Simpan kode pesanan Anda untuk pengecekan status.
      </p>
      <button class="btn-kirim" id="btn-tutup-sukses">
        ✅ Kembali ke Menu
      </button>
    </div>
  </div>
</div>

<!-- ============================================================
     TOAST NOTIFICATIONS
     ============================================================ -->
<div id="toast-container"></div>

<!-- ============================================================
     FOOTER
     ============================================================ -->
<footer>
  <p>© 2025 <strong>Warung Sari Rasa</strong> — Dibuat dengan ❤️ untuk Studi Kasus Junior Web Programming</p>
  <p style="margin-top:0.3rem; font-size:0.75rem;">PHP | MySQL (XAMPP) | Bootstrap 5 | Vanilla JS</p>
</footer>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Aplikasi Utama -->
<script src="js/app.js"></script>

</body>
</html>
