<?php
/**
 * includes/api.php
 * =====================================================
 * Modul API Backend
 * Fungsi: Menangani request AJAX dari frontend
 * Endpoint: ?action=...
 * =====================================================
 */

require_once 'koneksi.php';

// Set header JSON untuk semua response
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Ambil parameter action dari URL
$action = isset($_GET['action']) ? $_GET['action'] : '';

// ---- Router Aksi ----
switch ($action) {
    case 'get_menu':      ambilSemuaMenu();     break;
    case 'get_kategori':  ambilKategori();       break;
    case 'buat_pesanan':  buatPesanan();         break;
    case 'cek_pesanan':   cekStatusPesanan();    break;
    default:
        echo json_encode(['status' => 'error', 'pesan' => 'Action tidak dikenal']);
}

// ============================================================
// FUNGSI: ambilSemuaMenu()
// Mengambil semua menu yang tersedia, dikelompokkan per kategori
// ============================================================
function ambilSemuaMenu() {
    global $db;

    $sql = "SELECT m.id, m.nama_menu, m.deskripsi, m.harga, m.tersedia,
                   k.nama_kategori, k.ikon, k.id AS id_kategori
            FROM menu m
            JOIN kategori k ON m.id_kategori = k.id
            WHERE m.tersedia = 1
            ORDER BY k.urutan, m.nama_menu";

    $hasil = $db->query($sql);

    if (!$hasil) {
        echo json_encode(['status' => 'error', 'pesan' => 'Gagal mengambil menu']);
        return;
    }

    // Susun array menu berdasarkan kategori
    $data = [];
    while ($baris = $hasil->fetch_assoc()) {
        $idKat = $baris['id_kategori'];
        if (!isset($data[$idKat])) {
            $data[$idKat] = [
                'id_kategori'   => $idKat,
                'nama_kategori' => $baris['nama_kategori'],
                'ikon'          => $baris['ikon'],
                'menu'          => []
            ];
        }
        $data[$idKat]['menu'][] = [
            'id'        => (int)$baris['id'],
            'nama'      => $baris['nama_menu'],
            'deskripsi' => $baris['deskripsi'],
            'harga'     => (int)$baris['harga'],
        ];
    }

    echo json_encode([
        'status' => 'ok',
        'data'   => array_values($data)
    ]);
}

// ============================================================
// FUNGSI: ambilKategori()
// Mengambil daftar kategori saja (untuk filter)
// ============================================================
function ambilKategori() {
    global $db;

    $sql = "SELECT id, nama_kategori, ikon FROM kategori ORDER BY urutan";
    $hasil = $db->query($sql);
    $data = [];

    while ($baris = $hasil->fetch_assoc()) {
        $data[] = $baris;
    }

    echo json_encode(['status' => 'ok', 'data' => $data]);
}

// ============================================================
// FUNGSI: buatPesanan()
// Menerima data checkout, simpan ke database
// Input: POST JSON body
// ============================================================
function buatPesanan() {
    global $db;

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['status' => 'error', 'pesan' => 'Method tidak diizinkan']);
        return;
    }

    // Ambil dan decode JSON body
    $body = file_get_contents('php://input');
    $data = json_decode($body, true);

    // --- Validasi input ---
    $nama    = bersihkanInput($db, $data['nama'] ?? '');
    $email   = filter_var($data['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $telepon = bersihkanInput($db, $data['telepon'] ?? '');
    $alamat  = bersihkanInput($db, $data['alamat'] ?? '');
    $catatan = bersihkanInput($db, $data['catatan'] ?? '');
    $items   = $data['items'] ?? [];

    if (empty($nama) || empty($email) || empty($telepon) || empty($alamat) || empty($items)) {
        echo json_encode(['status' => 'error', 'pesan' => 'Data tidak lengkap']);
        return;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'pesan' => 'Format email tidak valid']);
        return;
    }

    // Mulai transaksi database
    $db->begin_transaction();

    try {
        // 1. Simpan data pelanggan
        $sqlPelanggan = "INSERT INTO pelanggan (nama_lengkap, email, telepon, alamat) 
                         VALUES ('$nama', '$email', '$telepon', '$alamat')";
        $db->query($sqlPelanggan);
        $idPelanggan = $db->insert_id;

        // 2. Generate kode pesanan unik
        $kodePesanan = 'ORD-' . strtoupper(substr(md5(uniqid()), 0, 8));

        // 3. Hitung total harga
        $totalHarga = 0;
        foreach ($items as $item) {
            $totalHarga += (int)$item['harga'] * (int)$item['jumlah'];
        }

        // 4. Simpan pesanan
        $sqlPesanan = "INSERT INTO pesanan (kode_pesanan, id_pelanggan, total_harga, catatan)
                       VALUES ('$kodePesanan', $idPelanggan, $totalHarga, '$catatan')";
        $db->query($sqlPesanan);
        $idPesanan = $db->insert_id;

        // 5. Simpan detail pesanan (perulangan)
        foreach ($items as $item) {
            $idMenu    = (int)$item['id'];
            $namaMenu  = bersihkanInput($db, $item['nama']);
            $harga     = (int)$item['harga'];
            $jumlah    = (int)$item['jumlah'];
            $subtotal  = $harga * $jumlah;

            $sqlDetail = "INSERT INTO detail_pesanan 
                          (id_pesanan, id_menu, nama_menu, harga_satuan, jumlah, subtotal)
                          VALUES ($idPesanan, $idMenu, '$namaMenu', $harga, $jumlah, $subtotal)";
            $db->query($sqlDetail);
        }

        // Commit jika semua berhasil
        $db->commit();

        echo json_encode([
            'status'       => 'ok',
            'kode_pesanan' => $kodePesanan,
            'total'        => $totalHarga,
            'pesan'        => 'Pesanan berhasil dibuat!'
        ]);

    } catch (Exception $e) {
        // Rollback jika ada error
        $db->rollback();
        echo json_encode(['status' => 'error', 'pesan' => 'Gagal menyimpan pesanan: ' . $e->getMessage()]);
    }
}

// ============================================================
// FUNGSI: cekStatusPesanan()
// Mengecek status pesanan berdasarkan kode
// ============================================================
function cekStatusPesanan() {
    global $db;

    $kode = bersihkanInput($db, $_GET['kode'] ?? '');

    if (empty($kode)) {
        echo json_encode(['status' => 'error', 'pesan' => 'Kode pesanan diperlukan']);
        return;
    }

    $sql = "SELECT p.kode_pesanan, pl.nama_lengkap, p.total_harga, p.status, p.created_at
            FROM pesanan p
            JOIN pelanggan pl ON p.id_pelanggan = pl.id
            WHERE p.kode_pesanan = '$kode'";

    $hasil = $db->query($sql);

    if ($hasil->num_rows === 0) {
        echo json_encode(['status' => 'error', 'pesan' => 'Pesanan tidak ditemukan']);
        return;
    }

    echo json_encode(['status' => 'ok', 'data' => $hasil->fetch_assoc()]);
}
?>
