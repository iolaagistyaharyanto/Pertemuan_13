<?php
// users/index.php - Dashboard: total user + 3 user terakhir
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$user_name  = $_SESSION['user_name'] ?? 'Pengguna';
$user_email = $_SESSION['user_email'] ?? '-';

// Total pengguna (hanya yang belum dihapus)
$resCount = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE is_deleted = 0");
$total_user = (int) mysqli_fetch_assoc($resCount)['total'];

// 3 user terakhir yang mendaftar
$resLatest = mysqli_query($conn, "SELECT id, name, email FROM users WHERE is_deleted = 0 ORDER BY id DESC LIMIT 3");
$latest_users = [];
while ($row = mysqli_fetch_assoc($resLatest)) {
    $latest_users[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - PWeb Akademik</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar">
    <a href="index.php" class="brand">PWeb Akademik</a>
    <div>
        <span style="color:#cce0f5;font-size:14px">Halo, <?= htmlspecialchars($user_name) ?></span>
        <a href="dataUser.php">Data Users</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="table-wrapper" style="margin-bottom:20px">
        <h2 style="color:#1F4E79;margin-bottom:15px">
            Selamat Datang, <?= htmlspecialchars($user_name) ?>!
        </h2>
        <p>Anda telah berhasil login sebagai:
            <strong><?= htmlspecialchars($user_email) ?></strong></p>
    </div>

    <!-- Statistik total user -->
    <div class="table-wrapper" style="margin-bottom:20px;text-align:center">
        <p style="color:#666;font-size:14px">Total Pengguna Terdaftar</p>
        <p style="font-size:42px;font-weight:bold;color:#2E75B6"><?= $total_user ?></p>
    </div>

    <!-- 3 user terakhir -->
    <div class="table-wrapper">
        <h2 style="color:#1F4E79;margin-bottom:15px">3 Pengguna Terbaru</h2>
        <?php if (empty($latest_users)): ?>
            <p style="color:#888">Belum ada pengguna.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr><th>No</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($latest_users as $u): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($u['name']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td>
                            <a href="detail.php?id=<?= (int)$u['id'] ?>"
                               class="btn btn-primary"
                               style="font-size:12px;padding:5px 10px">Detail</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
        <br>
        <a href="dataUser.php" class="btn btn-primary" style="width:auto">Lihat Semua / Cari User</a>
    </div>
</div>
<script src="../assets/js/script.js"></script>
</body>
</html>