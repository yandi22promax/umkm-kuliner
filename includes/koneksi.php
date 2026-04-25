<?php
/**
 * includes/koneksi.php
 * =====================================================
 * Modul Koneksi Database
 * Fungsi: Menghubungkan aplikasi ke MySQL via MySQLi
 * =====================================================
 */

// --- Konfigurasi Database ---
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // default XAMPP
define('DB_PASS', '');           // default XAMPP (kosong)
define('DB_NAME', 'umkm_kuliner');
define('DB_CHARSET', 'utf8mb4');

/**
 * Membuat koneksi ke database MySQL
 * @return mysqli object koneksi
 */
function buatKoneksi() {
    $koneksi = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    // Cek error koneksi
    if ($koneksi->connect_error) {
        die(json_encode([
            'status' => 'error',
            'pesan'  => 'Koneksi database gagal: ' . $koneksi->connect_error
        ]));
    }

    // Set charset agar karakter Indonesia ditampilkan dengan benar
    $koneksi->set_charset(DB_CHARSET);

    return $koneksi;
}

/**
 * Membersihkan input untuk mencegah SQL Injection
 * @param mysqli $koneksi
 * @param string $input
 * @return string input yang sudah aman
 */
function bersihkanInput($koneksi, $input) {
    return $koneksi->real_escape_string(htmlspecialchars(trim($input)));
}

// Inisialisasi koneksi global
$db = buatKoneksi();
?>
