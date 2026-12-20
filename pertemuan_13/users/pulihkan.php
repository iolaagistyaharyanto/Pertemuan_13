<?php
// users/pulihkan.php - Memulihkan data soft delete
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
    header('Location: arsip.php');
    exit;
}

$stmt = mysqli_prepare($conn,
    'UPDATE users SET is_deleted = 0, deleted_at = NULL WHERE id = ? AND is_deleted = 1');
if (!$stmt) {
    die('Query gagal: ' . mysqli_error($conn));
}
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
    set_flash('success', 'Data pengguna berhasil dipulihkan.');
} else {
    set_flash('error', 'Data tidak ditemukan atau gagal dipulihkan.');
}
mysqli_stmt_close($stmt);

header('Location: arsip.php');
exit;