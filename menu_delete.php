<?php
require_once 'config.php';
cek_login();

if (!in_array($_SESSION['role'], ['Owner', 'Admin'])) {
    die("Akses ditolak.");
}

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = mysqli_prepare($conn, "DELETE FROM menus WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
}

header("Location: index.php?msg=menu_deleted");
exit;