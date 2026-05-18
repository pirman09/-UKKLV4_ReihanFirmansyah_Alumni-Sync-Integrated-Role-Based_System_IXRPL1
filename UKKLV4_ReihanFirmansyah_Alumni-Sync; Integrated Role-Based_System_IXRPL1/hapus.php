<?php
session_start();
include 'koneksi.php';

// Cek login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Hanya admin / superadmin yang bisa akses
if ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'superadmin') {
    echo "Akses ditolak!";
    exit;
}

// Cek ID alumni
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "ID tidak valid!";
    exit;
}

$id = $_GET['id'];

// Menghapus data menggunakan Prepared Statement (Lebih Aman)
$stmt = mysqli_prepare($koneksi, "DELETE FROM alumni WHERE id_alumni = ?");
mysqli_stmt_bind_param($stmt, "s", $id); // Gunakan "i" jika id_alumni bertipe integer/angka

if (mysqli_stmt_execute($stmt)) {
    // Jika berhasil, redirect menggunakan relative path agar terhindar dari eror salah folder
    if ($_SESSION['role'] == 'superadmin') {
        header("Location: dashboard_superadmin.php");
    } else {
        header("Location: dashboard_admin.php");
    }
    exit;
} else {
    die("Gagal menghapus data: " . mysqli_error($koneksi));
}
?>