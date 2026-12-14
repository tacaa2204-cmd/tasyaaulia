<?php
require_once 'config.php';
cek_login();

$id = (int)($_GET['id'] ?? 0);

$stmt = mysqli_prepare($conn, "
    SELECT t.*, u.nama_lengkap AS nama_kasir
    FROM transaksi t
    JOIN users u ON t.kasir_id = u.id
    WHERE t.id = ?
");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$trx = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$trx) {
    die("Transaksi tidak ditemukan.");
}

// Kasir hanya melihat transaksi miliknya; Owner dan Admin bisa melihat semua
if ($_SESSION['role'] === 'Kasir' && (int)$trx['kasir_id'] !== (int)$_SESSION['user_id']) {
    die("Akses ditolak: Anda hanya dapat melihat transaksi yang Anda proses.");
}

$stmt_d = mysqli_prepare($conn, "
    SELECT d.*, m.nama_menu
    FROM detail_transaksi d
    JOIN menus m ON d.menu_id = m.id
    WHERE d.transaksi_id = ?
");
mysqli_stmt_bind_param($stmt_d, "i", $id);
mysqli_stmt_execute($stmt_d);
$details = mysqli_stmt_get_result($stmt_d);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Nota <?= htmlspecialchars($trx['kode_transaksi']) ?></title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 650px; margin: 30px auto; }
    table { width: 100%; border-collapse: collapse; margin-top: 16px; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
    .actions { margin-top: 20px; }
    @media print { .no-print { display: none; } }
  </style>
</head>
<body>
  <h2>Kedai Kopi Senja - Nota Transaksi</h2>
  <p><b>Kode:</b> <?= htmlspecialchars($trx['kode_transaksi']) ?></p>
  <p><b>Pelanggan:</b> <?= htmlspecialchars($trx['nama_pelanggan']) ?></p>
  <p><b>Kasir:</b> <?= htmlspecialchars($trx['nama_kasir']) ?></p>
  <p><b>Tanggal:</b> <?= htmlspecialchars($trx['tanggal_transaksi']) ?></p>

  <table>
    <thead>
      <tr>
        <th>Menu</th>
        <th>Harga Satuan</th>
        <th>Jumlah</th>
        <th>Subtotal</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($d = mysqli_fetch_assoc($details)): ?>
      <tr>
        <td><?= htmlspecialchars($d['nama_menu']) ?></td>
        <td><?= format_rupiah($d['harga_satuan']) ?></td>
        <td><?= (int)$d['jumlah'] ?></td>
        <td><?= format_rupiah($d['subtotal']) ?></td>
      </tr>
      <?php endwhile; ?>
      <tr>
        <td colspan="3"><b>Total Bayar</b></td>
        <td><b><?= format_rupiah($trx['total_bayar']) ?></b></td>
      </tr>
    </tbody>
  </table>

  <div class="actions no-print">
    <button onclick="window.print()">Cetak Nota</button>
    <a href="index.php">Kembali ke Kasir</a>
  </div>
</body>
</html>