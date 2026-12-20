<?php
// users/hapus.php - Soft delete
session_start();
require_once '../config/koneksi.php';
require_once '../config/flash.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    set_flash('error', 'ID tidak valid.');
    header('Location: dataUser.php');
    exit;
}

// Hanya boleh hapus data milik sendiri
if ($id !== (int)$_SESSION['user_id']) {
    set_flash('error', 'Akses ditolak! Anda hanya boleh menghapus data milik sendiri.');
    header('Location: dataUser.php');
    exit;
}

// Pastikan data ada dan belum dihapus
$cek = mysqli_prepare($conn, 'SELECT id FROM users WHERE id = ? AND is_deleted = 0 LIMIT 1');
if (!$cek) {
    die('Query gagal: ' . mysqli_error($conn));
}
mysqli_stmt_bind_param($cek, 'i', $id);
mysqli_stmt_execute($cek);
$cekResult = mysqli_stmt_get_result($cek);
$ada = mysqli_num_rows($cekResult) > 0;
mysqli_stmt_close($cek);

if (!$ada) {
    set_flash('error', 'Data yang dicari tidak ditemukan.');
    header('Location: dataUser.php');
    exit;
}

// Soft delete: hanya menandai, bukan DELETE
$stmt = mysqli_prepare($conn, 'UPDATE users SET is_deleted = 1, deleted_at = NOW() WHERE id = ?');
if (!$stmt) {
    die('Query gagal: ' . mysqli_error($conn));
}
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);

    // Akun sendiri yang dihapus, maka otomatis logout
    session_unset();
    session_destroy();
    session_start();
    set_flash('success', 'Akun Anda berhasil dihapus. Anda telah logout.');
    header('Location: ../auth/login.php');
    exit;
} else {
    mysqli_stmt_close($stmt);
    set_flash('error', 'Terjadi kesalahan. Silakan coba lagi.');
    header('Location: dataUser.php');
    exit;
}