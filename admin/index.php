<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel - Warung Sari Rasa</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <style>
    body { background: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
    .sidebar { background: #C0392B; min-height: 100vh; padding: 1.5rem; }
    .sidebar h4 { color: #fff; font-weight: 800; }
    .sidebar .nav-link { color: rgba(255,255,255,0.8); padding: 0.6rem 1rem; border-radius: 8px; }
    .sidebar .nav-link:hover, .sidebar .nav-link.active { background: rgba(255,255,255,0.15); color: #fff; }
    .badge-status { font-size: 0.75rem; padding: 4px 10px; border-radius: 50px; }
    .status-pending   { background: #FEF3CD; color: #856404; }
    .status-diproses  { background: #CCE5FF; color: #004085; }
    .status-selesai   { background: #D4EDDA; color: #155724; }
    .status-dibatalkan{ background: #F8D7DA; color: #721C24; }
  </style>
</head>
<body>

<?php
/**
 * admin/index.php
 * =====================================================
 * Panel Admin - Manajemen Pesanan
 * Fungsi: Melihat dan mengubah status pesanan
 * =====================================================
 */
require_once '../includes/koneksi.php';

// Proses ubah status pesanan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ubah_status'])) {
    $idPesanan  = (int)$_POST['id_pesanan'];
    $statusBaru = bersihkanInput($db, $_POST['status_baru']);
    $statusValid = ['pending', 'diproses', 'selesai', 'dibatalkan'];

    if (in_array($statusBaru, $statusValid)) {
        $db->query("UPDATE pesanan SET status='$statusBaru' WHERE id=$idPesanan");
        $pesanInfo = "✅ Status pesanan #$idPesanan berhasil diubah ke <strong>$statusBaru</strong>";
    }
}

// Ambil semua pesanan terbaru
$sqlPesanan = "SELECT p.id, p.kode_pesanan, pl.nama_lengkap, pl.telepon,
                      p.total_harga, p.status, p.created_at
               FROM pesanan p
               JOIN pelanggan pl ON p.id_pelanggan = pl.id
               ORDER BY p.created_at DESC
               LIMIT 50";
$hasilPesanan = $db->query($sqlPesanan);
?>

<div class="container-fluid">
  <div class="row">

    <!-- Sidebar -->
    <div class="col-md-2 sidebar">
      <h4>🍛 Admin Panel</h4>
      <p style="color:rgba(255,255,255,0.6); font-size:0.8rem;">Warung Sari Rasa</p>
      <hr style="border-color:rgba(255,255,255,0.2)">
      <nav class="nav flex-column">
        <a class="nav-link active" href="index.php">📋 Daftar Pesanan</a>
        <a class="nav-link" href="../index.php" target="_blank">🌐 Lihat Website</a>
      </nav>
    </div>

    <!-- Konten Utama -->
    <div class="col-md-10 p-4">
      <h3 class="mb-1">Manajemen Pesanan</h3>
      <p class="text-muted mb-3">Daftar 50 pesanan terbaru</p>

      <?php if (isset($pesanInfo)): ?>
        <div class="alert alert-success"><?= $pesanInfo ?></div>
      <?php endif; ?>

      <!-- Statistik Ringkas -->
      <div class="row g-3 mb-4">
        <?php
          $stats = ['pending' => ['⏳', '#FEF3CD', '#856404'],
                    'diproses' => ['🔄', '#CCE5FF', '#004085'],
                    'selesai'  => ['✅', '#D4EDDA', '#155724'],
                    'dibatalkan'=> ['❌', '#F8D7DA', '#721C24']];
          foreach ($stats as $s => $cfg):
            $r = $db->query("SELECT COUNT(*) AS total FROM pesanan WHERE status='$s'");
            $n = $r->fetch_assoc()['total'];
        ?>
        <div class="col-md-3">
          <div class="card border-0 shadow-sm" style="background:<?= $cfg[1] ?>">
            <div class="card-body text-center py-3">
              <div style="font-size:2rem"><?= $cfg[0] ?></div>
              <h4 class="mb-0" style="color:<?= $cfg[2] ?>"><?= $n ?></h4>
              <small style="color:<?= $cfg[2] ?>"><?= ucfirst($s) ?></small>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Tabel Pesanan -->
      <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
          <table class="table table-hover mb-0">
            <thead style="background:#f8f9fa">
              <tr>
                <th class="ps-3">Kode</th>
                <th>Pelanggan</th>
                <th>Telepon</th>
                <th>Total</th>
                <th>Status</th>
                <th>Waktu</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = $hasilPesanan->fetch_assoc()): ?>
              <tr>
                <td class="ps-3 fw-bold text-danger"><?= $row['kode_pesanan'] ?></td>
                <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                <td><?= htmlspecialchars($row['telepon']) ?></td>
                <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                <td>
                  <span class="badge-status status-<?= $row['status'] ?>">
                    <?= ucfirst($row['status']) ?>
                  </span>
                </td>
                <td style="font-size:0.82rem; color:#888">
                  <?= date('d/m/Y H:i', strtotime($row['created_at'])) ?>
                </td>
                <td>
                  <!-- Form ubah status -->
                  <form method="POST" style="display:flex; gap:4px">
                    <input type="hidden" name="id_pesanan" value="<?= $row['id'] ?>">
                    <select name="status_baru" class="form-select form-select-sm" style="width:120px">
                      <?php foreach (['pending','diproses','selesai','dibatalkan'] as $s): ?>
                        <option value="<?= $s ?>" <?= $s === $row['status'] ? 'selected' : '' ?>>
                          <?= ucfirst($s) ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                    <button type="submit" name="ubah_status" class="btn btn-sm btn-danger">
                      Simpan
                    </button>
                  </form>
                </td>
              </tr>
              <?php endwhile; ?>

              <?php if ($hasilPesanan->num_rows === 0): ?>
              <tr>
                <td colspan="7" class="text-center text-muted py-4">
                  Belum ada pesanan masuk
                </td>
              </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div><!-- /col -->
  </div><!-- /row -->
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
