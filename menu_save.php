<?php
require_once 'config.php';
cek_login();

if (!in_array($_SESSION['role'], ['Owner', 'Admin'])) {
    die("Akses ditolak: hanya Owner atau Admin yang dapat mengelola menu.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = !empty($_POST['id']) ? (int)$_POST['id'] : 0;
    $nama_menu = trim($_POST['nama_menu']);
    $kategori = $_POST['kategori'];
    $harga = (int)$_POST['harga'];
    $stok = (int)$_POST['stok'];

    $gambar_name = null;
    if (!empty($_FILES['gambar']['name'])) {
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($ext, $allowed)) {
            if (!is_dir('uploads')) {
                mkdir('uploads', 0777, true);
            }
            $gambar_name = time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "_", $_FILES['gambar']['name']);
            move_uploaded_file($_FILES['gambar']['tmp_name'], "uploads/" . $gambar_name);
        }
    }

    if ($id > 0) {
        if ($gambar_name) {
            $stmt = mysqli_prepare($conn, "UPDATE menus SET nama_menu=?, kategori=?, harga=?, stok=?, gambar=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "ssiisi", $nama_menu, $kategori, $harga, $stok, $gambar_name, $id);
        } else {
            $stmt = mysqli_prepare($conn, "UPDATE menus SET nama_menu=?, kategori=?, harga=?, stok=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "ssiii", $nama_menu, $kategori, $harga, $stok, $id);
        }
        mysqli_stmt_execute($stmt);
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO menus (nama_menu, kategori, harga, stok, gambar) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssiis", $nama_menu, $kategori, $harga, $stok, $gambar_name);
        mysqli_stmt_execute($stmt);
    }
}

header("Location: index.php?msg=menu_saved");
exit;