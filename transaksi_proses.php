<?php
require_once 'config.php';
cek_login();

if (!in_array($_SESSION['role'], ['Kasir', 'Admin', 'Owner'])) {
    die("Akses ditolak.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_pelanggan = trim($_POST['nama_pelanggan'] ?? '');
    $menu_ids = $_POST['menu_id'] ?? [];
    $jumlahs = $_POST['jumlah'] ?? [];
    $kasir_id = (int)$_SESSION['user_id'];

    if ($nama_pelanggan === '' || empty($menu_ids)) {
        die("Nama pelanggan dan minimal satu item menu wajib diisi.");
    }

    // Gabungkan item jika menu yang sama dipilih berulang
    $items = [];
    foreach ($menu_ids as $i => $m_id) {
        $m_id = (int)$m_id;
        $jml = (int)($jumlahs[$i] ?? 0);
        if ($m_id > 0 && $jml > 0) {
            $items[$m_id] = ($items[$m_id] ?? 0) + $jml;
        }
    }

    if (empty($items)) {
        die("Jumlah item tidak valid.");
    }

    mysqli_begin_transaction($conn);
    try {
        $total_bayar = 0;
        $detail_rows = [];

        foreach ($items as $m_id => $jml) {
            $stmt = mysqli_prepare($conn, "SELECT nama_menu, harga, stok FROM menus WHERE id = ? FOR UPDATE");
            mysqli_stmt_bind_param($stmt, "i", $m_id);
            mysqli_stmt_execute($stmt);
            $menu = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

            if (!$menu) {
                throw new Exception("Menu ID $m_id tidak ditemukan.");
            }
            if ($jml > (int)$menu['stok']) {
                throw new Exception("Stok '{$menu['nama_menu']}' tidak cukup (tersisa {$menu['stok']}, diminta $jml). Transaksi dibatalkan.");
            }

            $harga_satuan = (int)$menu['harga'];
            $subtotal = $harga_satuan * $jml;
            $total_bayar += $subtotal;

            $detail_rows[] = [
                'menu_id' => $m_id,
                'harga_satuan' => $harga_satuan,
                'jumlah' => $jml,
                'subtotal' => $subtotal
            ];
        }

        $kode_transaksi = "TRX-" . date("YmdHis") . "-" . rand(100, 999);

        $stmt_trx = mysqli_prepare($conn, "INSERT INTO transaksi (kode_transaksi, nama_pelanggan, kasir_id, total_bayar) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt_trx, "ssii", $kode_transaksi, $nama_pelanggan, $kasir_id, $total_bayar);
        mysqli_stmt_execute($stmt_trx);
        $transaksi_id = mysqli_insert_id($conn);

        $stmt_det = mysqli_prepare($conn, "INSERT INTO detail_transaksi (transaksi_id, menu_id, harga_satuan, jumlah, subtotal) VALUES (?, ?, ?, ?, ?)");
        $stmt_upd = mysqli_prepare($conn, "UPDATE menus SET stok = stok - ? WHERE id = ?");

        foreach ($detail_rows as $row) {
            mysqli_stmt_bind_param($stmt_det, "iiiii", $transaksi_id, $row['menu_id'], $row['harga_satuan'], $row['jumlah'], $row['subtotal']);
            mysqli_stmt_execute($stmt_det);

            mysqli_stmt_bind_param($stmt_upd, "ii", $row['jumlah'], $row['menu_id']);
            mysqli_stmt_execute($stmt_upd);
        }

        mysqli_commit($conn);
        header("Location: detail_transaksi.php?id=" . $transaksi_id);
        exit;
    } catch (Exception $e) {
        mysqli_rollback($conn);
        die("Gagal menyimpan transaksi: " . htmlspecialchars($e->getMessage()) . " <br><a href='index.php'>Kembali</a>");
    }
}