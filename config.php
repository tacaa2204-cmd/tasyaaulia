<?php
session_start();

$host = "sql311.infinityfree.com";
$user = "if0_43000169";
$pass = "sA0YIYimlYBi";
$db   = "if0_43000169_kedai_senja_p14";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

function cek_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}

function format_rupiah($angka) {
    return "Rp " . number_format((int)$angka, 0, ',', '.');
}