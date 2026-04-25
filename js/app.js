/**
 * js/app.js
 * =====================================================
 * Modul Utama Aplikasi UMKM Kuliner
 * Fungsi: Logika frontend (menu, keranjang, checkout)
 * Menggunakan: Vanilla JS + Bootstrap modal utilities
 * =====================================================
 */

'use strict';

// ============================================================
// KONFIGURASI & STATE GLOBAL
// ============================================================

/** URL API backend PHP */
const API_URL = 'includes/api.php';

/**
 * State keranjang belanja
 * Struktur: Array of { id, nama, harga, jumlah }
 */
let keranjang = [];

/** Menyimpan semua data menu dari database */
let semuaMenu = [];

/** Filter kategori aktif ('semua' atau id kategori) */
let filterAktif = 'semua';

// ============================================================
// UTILITY FUNCTIONS
// ============================================================

/**
 * Format angka ke format Rupiah
 * @param {number} angka
 * @returns {string} contoh: "Rp 25.000"
 */
function formatRupiah(angka) {
  return 'Rp ' + angka.toLocaleString('id-ID');
}

/**
 * Tampilkan notifikasi toast di bawah layar
 * @param {string} pesan
 */
function tampilkanToast(pesan) {
  const container = document.getElementById('toast-container');
  const toast = document.createElement('div');
  toast.className = 'toast';
  toast.textContent = pesan;
  container.appendChild(toast);
  // Hapus element setelah animasi selesai
  setTimeout(() => toast.remove(), 3100);
}

/**
 * Hitung total harga dalam keranjang
 * @returns {number}
 */
function hitungTotal() {
  return keranjang.reduce((total, item) => total + (item.harga * item.jumlah), 0);
}

/**
 * Hitung total jumlah item dalam keranjang
 * @returns {number}
 */
function hitungJumlahItem() {
  return keranjang.reduce((total, item) => total + item.jumlah, 0);
}

// ============================================================
// MODUL MENU
// ============================================================

/**
 * Ambil data menu dari API dan render ke halaman
 */
async function muatMenu() {
  const gridMenu = document.getElementById('grid-menu');
  gridMenu.innerHTML = '<div class="loader-container"><div class="spinner"></div><p>Memuat menu...</p></div>';

  try {
    const response = await fetch(`${API_URL}?action=get_menu`);
    const json = await response.json();

    if (json.status !== 'ok') throw new Error(json.pesan);

    semuaMenu = json.data; // simpan ke state global
    renderFilterKategori();
    renderMenu(semuaMenu);

  } catch (error) {
    gridMenu.innerHTML = `
      <div class="loader-container">
        <p>⚠️ Gagal memuat menu. Pastikan server dan database aktif.<br>
        <small>${error.message}</small></p>
      </div>`;
    console.error('[muatMenu] Error:', error);
  }
}

/**
 * Render tombol filter kategori
 */
function renderFilterKategori() {
  const container = document.getElementById('filter-kategori');
  let html = `<button class="btn-filter aktif" onclick="filterMenu('semua')">✨ Semua</button>`;

  semuaMenu.forEach(kategori => {
    html += `<button class="btn-filter" onclick="filterMenu('${kategori.id_kategori}')">
               ${kategori.ikon} ${kategori.nama_kategori}
             </button>`;
  });

  container.innerHTML = html;
}

/**
 * Filter dan tampilkan menu berdasarkan kategori
 * @param {string|number} idKategori - 'semua' atau id kategori
 */
function filterMenu(idKategori) {
  filterAktif = idKategori;

  // Update style tombol filter aktif
  document.querySelectorAll('.btn-filter').forEach(btn => {
    btn.classList.remove('aktif');
    if (btn.getAttribute('onclick').includes(`'${idKategori}'`)) {
      btn.classList.add('aktif');
    }
  });

  if (idKategori === 'semua') {
    renderMenu(semuaMenu);
  } else {
    const filtered = semuaMenu.filter(k => k.id_kategori == idKategori);
    renderMenu(filtered);
  }
}

/**
 * Render card menu ke dalam grid
 * @param {Array} dataKategori - array kategori beserta menu-nya
 */
function renderMenu(dataKategori) {
  const grid = document.getElementById('grid-menu');

  // Array emoji untuk representasi makanan (pengganti gambar)
  const emojiMakanan = {
    'Makanan Utama':   ['🍛','🍗','🍜','🥘','🍲'],
    'Makanan Ringan':  ['🍌','🧆','🍟','🥨','🫔'],
    'Minuman':         ['🧋','🍊','🥤','☕','🍹'],
    'Dessert':         ['🍮','🍧','🍡','🧁','🍰'],
  };

  let html = '';

  dataKategori.forEach(kategori => {
    const emojis = emojiMakanan[kategori.nama_kategori] || ['🍽️'];

    kategori.menu.forEach((item, idx) => {
      const emoji = emojis[idx % emojis.length];
      html += `
        <div class="card-menu">
          <div class="card-menu-img">${emoji}</div>
          <div class="card-menu-body">
            <div class="card-menu-kategori">${kategori.ikon} ${kategori.nama_kategori}</div>
            <h3>${item.nama}</h3>
            <p>${item.deskripsi}</p>
          </div>
          <div class="card-menu-footer">
            <span class="harga-menu">${formatRupiah(item.harga)}</span>
            <button class="btn-tambah" onclick="tambahKeKeranjang(${item.id}, '${item.nama.replace(/'/g,"\\'")}', ${item.harga})">
              + Tambah
            </button>
          </div>
        </div>`;
    });
  });

  if (!html) {
    html = '<div class="loader-container"><p>Tidak ada menu dalam kategori ini.</p></div>';
  }

  grid.innerHTML = html;
}

// ============================================================
// MODUL KERANJANG BELANJA
// ============================================================

/**
 * Tambah item ke keranjang
 * @param {number} id
 * @param {string} nama
 * @param {number} harga
 */
function tambahKeKeranjang(id, nama, harga) {
  const existing = keranjang.find(item => item.id === id);

  if (existing) {
    existing.jumlah += 1;
  } else {
    keranjang.push({ id, nama, harga, jumlah: 1 });
  }

  perbaruiUI();
  tampilkanToast(`✅ ${nama} ditambahkan`);
}

/**
 * Ubah jumlah item dalam keranjang
 * @param {number} id
 * @param {number} perubahan - +1 atau -1
 */
function ubahJumlah(id, perubahan) {
  const idx = keranjang.findIndex(item => item.id === id);
  if (idx === -1) return;

  keranjang[idx].jumlah += perubahan;

  // Hapus item jika jumlah menjadi 0
  if (keranjang[idx].jumlah <= 0) {
    const namaItem = keranjang[idx].nama;
    keranjang.splice(idx, 1);
    tampilkanToast(`🗑️ ${namaItem} dihapus`);
  }

  perbaruiUI();
}

/**
 * Update semua elemen UI yang berkaitan dengan keranjang
 */
function perbaruiUI() {
  const jumlahItem = hitungJumlahItem();
  const total = hitungTotal();

  // Update badge di navbar
  const badge = document.getElementById('keranjang-badge');
  badge.textContent = jumlahItem;
  badge.style.display = jumlahItem > 0 ? 'flex' : 'none';

  // Render isi keranjang
  renderIsiKeranjang();

  // Update total di footer keranjang
  document.getElementById('total-keranjang').textContent = formatRupiah(total);
}

/**
 * Render daftar item di panel keranjang
 */
function renderIsiKeranjang() {
  const container = document.getElementById('isi-keranjang');

  if (keranjang.length === 0) {
    container.innerHTML = `
      <div class="keranjang-kosong">
        <span class="ikon">🛒</span>
        <p>Keranjang masih kosong</p>
        <small>Tambahkan menu favoritmu!</small>
      </div>`;
    return;
  }

  let html = '';
  keranjang.forEach(item => {
    html += `
      <div class="item-keranjang">
        <div style="flex:1">
          <div class="item-keranjang-nama">${item.nama}</div>
          <div class="item-keranjang-harga">${formatRupiah(item.harga * item.jumlah)}</div>
        </div>
        <div class="kontrol-jumlah">
          <button class="btn-jumlah" onclick="ubahJumlah(${item.id}, -1)">−</button>
          <span class="angka-jumlah">${item.jumlah}</span>
          <button class="btn-jumlah" onclick="ubahJumlah(${item.id}, +1)">+</button>
        </div>
      </div>`;
  });

  container.innerHTML = html;
}

/**
 * Buka/tutup panel sidebar keranjang
 */
function toggleKeranjang(buka = true) {
  const sidebar  = document.getElementById('keranjang-sidebar');
  const overlay  = document.getElementById('keranjang-overlay');

  if (buka) {
    sidebar.classList.add('aktif');
    overlay.classList.add('aktif');
    document.body.style.overflow = 'hidden';
  } else {
    sidebar.classList.remove('aktif');
    overlay.classList.remove('aktif');
    document.body.style.overflow = '';
  }
}

// ============================================================
// MODUL CHECKOUT & VALIDASI FORM
// ============================================================

/**
 * Buka modal checkout (jika keranjang tidak kosong)
 */
function bukaCheckout() {
  if (keranjang.length === 0) {
    tampilkanToast('⚠️ Keranjang masih kosong!');
    return;
  }

  toggleKeranjang(false);
  renderRingkasanCheckout();
  document.getElementById('modal-checkout').classList.add('aktif');
}

/**
 * Render ringkasan pesanan di form checkout
 */
function renderRingkasanCheckout() {
  let html = '';
  keranjang.forEach(item => {
    html += `<div class="ringkasan-item">
               <span>${item.nama} x${item.jumlah}</span>
               <span>${formatRupiah(item.harga * item.jumlah)}</span>
             </div>`;
  });

  html += `<div class="ringkasan-total">
             <span>Total</span>
             <span>${formatRupiah(hitungTotal())}</span>
           </div>`;

  document.getElementById('ringkasan-checkout').innerHTML = html;
}

/**
 * Validasi satu field form
 * @param {HTMLElement} field
 * @returns {boolean}
 */
function validasiField(field) {
  const errorEl = field.parentElement.querySelector('.pesan-error');
  let valid = true;

  // Cek kosong
  if (!field.value.trim()) {
    field.classList.add('error');
    if (errorEl) { errorEl.textContent = 'Field ini wajib diisi'; errorEl.style.display = 'block'; }
    valid = false;
  }
  // Validasi email
  else if (field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value)) {
    field.classList.add('error');
    if (errorEl) { errorEl.textContent = 'Format email tidak valid'; errorEl.style.display = 'block'; }
    valid = false;
  }
  // Validasi telepon (minimal 10 digit)
  else if (field.id === 'inp-telepon' && !/^[0-9+\-\s]{10,15}$/.test(field.value.trim())) {
    field.classList.add('error');
    if (errorEl) { errorEl.textContent = 'Nomor telepon tidak valid (10-15 digit)'; errorEl.style.display = 'block'; }
    valid = false;
  }
  else {
    field.classList.remove('error');
    if (errorEl) errorEl.style.display = 'none';
  }

  return valid;
}

/**
 * Kirim pesanan ke server
 */
async function kirimPesanan() {
  // Ambil semua field yang wajib
  const fields = ['inp-nama', 'inp-email', 'inp-telepon', 'inp-alamat'];
  let semuaValid = true;

  // Validasi semua field menggunakan perulangan
  fields.forEach(id => {
    const field = document.getElementById(id);
    if (!validasiField(field)) semuaValid = false;
  });

  if (!semuaValid) {
    tampilkanToast('⚠️ Harap lengkapi semua data!');
    return;
  }

  // Siapkan data pesanan
  const dataPesanan = {
    nama:    document.getElementById('inp-nama').value.trim(),
    email:   document.getElementById('inp-email').value.trim(),
    telepon: document.getElementById('inp-telepon').value.trim(),
    alamat:  document.getElementById('inp-alamat').value.trim(),
    catatan: document.getElementById('inp-catatan').value.trim(),
    items:   keranjang.map(item => ({
      id:     item.id,
      nama:   item.nama,
      harga:  item.harga,
      jumlah: item.jumlah
    }))
  };

  // Disable tombol saat proses
  const btnKirim = document.getElementById('btn-kirim');
  btnKirim.disabled = true;
  btnKirim.textContent = '⏳ Memproses...';

  try {
    const response = await fetch(`${API_URL}?action=buat_pesanan`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(dataPesanan)
    });

    const json = await response.json();

    if (json.status !== 'ok') throw new Error(json.pesan);

    // Sukses! Tampilkan modal sukses
    document.getElementById('modal-checkout').classList.remove('aktif');
    tampilkanSukses(json.kode_pesanan, json.total);

    // Reset keranjang dan form
    keranjang = [];
    perbaruiUI();
    document.getElementById('form-checkout').reset();

  } catch (error) {
    tampilkanToast('❌ Gagal: ' + error.message);
    console.error('[kirimPesanan] Error:', error);
  } finally {
    btnKirim.disabled = false;
    btnKirim.textContent = '🚀 Pesan Sekarang';
  }
}

/**
 * Tampilkan modal sukses dengan kode pesanan
 * @param {string} kodePesanan
 * @param {number} total
 */
function tampilkanSukses(kodePesanan, total) {
  document.getElementById('kode-pesanan-sukses').textContent = kodePesanan;
  document.getElementById('total-pesanan-sukses').textContent = formatRupiah(total);
  document.getElementById('modal-sukses').classList.add('aktif');
}

// ============================================================
// EVENT LISTENERS & INISIALISASI
// ============================================================

document.addEventListener('DOMContentLoaded', function () {

  // --- Muat menu saat halaman siap ---
  muatMenu();

  // --- Navigasi ke section menu ---
  document.getElementById('btn-lihat-menu').addEventListener('click', () => {
    document.getElementById('menu').scrollIntoView({ behavior: 'smooth' });
  });

  // --- Buka/tutup keranjang ---
  document.getElementById('btn-keranjang').addEventListener('click', () => toggleKeranjang(true));
  document.getElementById('btn-tutup-keranjang').addEventListener('click', () => toggleKeranjang(false));
  document.getElementById('keranjang-overlay').addEventListener('click', () => toggleKeranjang(false));

  // --- Buka checkout ---
  document.getElementById('btn-checkout').addEventListener('click', bukaCheckout);

  // --- Kirim pesanan ---
  document.getElementById('btn-kirim').addEventListener('click', kirimPesanan);

  // --- Tutup modal checkout ---
  document.getElementById('btn-tutup-checkout').addEventListener('click', () => {
    document.getElementById('modal-checkout').classList.remove('aktif');
  });

  // --- Tutup modal sukses ---
  document.getElementById('btn-tutup-sukses').addEventListener('click', () => {
    document.getElementById('modal-sukses').classList.remove('aktif');
  });

  // --- Live validation on blur ---
  ['inp-nama', 'inp-email', 'inp-telepon', 'inp-alamat'].forEach(id => {
    document.getElementById(id).addEventListener('blur', function () {
      validasiField(this);
    });
  });

  // Inisialisasi tampilan keranjang
  perbaruiUI();
});
