<?php
// users/dataUser.php - Latihan 2: fitur pencarian
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$q = trim($_GET['q'] ?? '');
$users = [];

if ($q !== '') {
    // Pencarian berdasarkan nama ATAU email
    $like = '%' . $q . '%';
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE name LIKE ? OR email LIKE ? ORDER BY id DESC");
    mysqli_stmt_bind_param($stmt, "ss", $like, $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
    mysqli_stmt_close($stmt);
} else {
    $result = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
    if (!$result) {
        die("Query gagal: " . mysqli_error($conn));
    }
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Users - PWeb Akademik</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar">
    <a href="index.php" class="brand">PWeb Akademik</a>
    <div>
        <a href="index.php">Dashboard</a>
        <a href="../auth/register.php">+ Tambah User</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="table-wrapper">
        <h2 style="margin-bottom:20px;color:#1F4E79">Daftar Pengguna Terdaftar</h2>

        <!-- Form pencarian -->
        <form method="GET" action="dataUser.php" style="display:flex;gap:10px;margin-bottom:20px">
            <input type="text" name="q" value="<?= htmlspecialchars($q) ?>"
                   placeholder="Cari berdasarkan nama atau email..."
                   style="flex:1;padding:10px 14px;border:1px solid #ddd;border-radius:6px;font-size:14px">
            <button type="submit" class="btn btn-primary" style="width:auto">Cari</button>
            <?php if ($q !== ''): ?>
                <a href="dataUser.php" class="btn btn-danger" style="padding:10px 18px;font-size:14px">Reset</a>
            <?php endif; ?>
        </form>

        <?php if (empty($users)): ?>
            <p style="text-align:center;color:#888">
                <?php if ($q !== ''): ?>
                    Tidak ada pengguna yang cocok dengan pencarian "<strong><?= htmlspecialchars($q) ?></strong>".
                <?php else: ?>
                    Belum ada data pengguna.
                <?php endif; ?>
            </p>
        <?php else: ?>
            <?php if ($q !== ''): ?>
                <p style="margin-bottom:12px;color:#555;font-size:14px">
                    Ditemukan <strong><?= count($users) ?></strong> hasil untuk "<?= htmlspecialchars($q) ?>"
                </p>
            <?php endif; ?>
            <table>
                <thead>
                    <tr><th>No</th><th>Nama</th><th>Email</th><th>Alamat</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($users as $user): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($user['name']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= htmlspecialchars($user['address']) ?></td>
                        <td>
                            <a href="detail.php?id=<?= (int)$user['id'] ?>"
                               class="btn btn-primary"
                               style="font-size:12px;padding:5px 10px">Detail</a>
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