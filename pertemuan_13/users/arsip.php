<?php
// users/arsip.php - Daftar user yang di-soft delete
session_start();
require_once '../config/koneksi.php';
require_once '../config/flash.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$result = mysqli_query($conn, 'SELECT * FROM users WHERE is_deleted = 1 ORDER BY deleted_at DESC');
if (!$result) {
    die('Query gagal: ' . mysqli_error($conn));
}
$users = [];
while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
}

$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsip User - PWeb Akademik</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar">
    <a href="index.php" class="brand">PWeb Akademik</a>
    <div>
        <a href="index.php">Dashboard</a>
        <a href="dataUser.php">Data Users</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="table-wrapper">
        <h2 style="margin-bottom:20px;color:#1F4E79">Arsip Pengguna (Dihapus)</h2>

        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] === 'error' ? 'error' : 'success' ?>">
                <?= htmlspecialchars($flash['text']) ?>
            </div>
        <?php endif; ?>

        <?php if (empty($users)): ?>
            <p style="text-align:center;color:#888">Arsip kosong.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr><th>No</th><th>Nama</th><th>Email</th><th>Dihapus Pada</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($users as $u): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($u['name']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><?= htmlspecialchars($u['deleted_at'] ?? '-') ?></td>
                        <td>
                            <a href="pulihkan.php?id=<?= (int)$u['id'] ?>"
                               class="btn btn-success"
                               onclick="return confirm('Pulihkan data pengguna ini?')">Pulihkan</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
<script src="../assets/js/script.js"></script>
</body>
</html>