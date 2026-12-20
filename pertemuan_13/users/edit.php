<?php
// users/edit.php - Update data user
session_start();
require_once '../config/koneksi.php';
require_once '../config/flash.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: dataUser.php');
    exit;
}

// Hanya boleh edit data milik sendiri
if ($id !== (int)$_SESSION['user_id']) {
    set_flash('error', 'Akses ditolak! Anda hanya boleh mengedit data milik sendiri.');
    header('Location: dataUser.php');
    exit;
}

// Ambil data lama
$stmt = mysqli_prepare($conn, 'SELECT * FROM users WHERE id = ? AND is_deleted = 0 LIMIT 1');
if (!$stmt) {
    die('Query gagal: ' . mysqli_error($conn));
}
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user   = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user) {
    set_flash('error', 'Data pengguna tidak ditemukan.');
    header('Location: dataUser.php');
    exit;
}

$error   = '';
$name    = $user['name'];
$email   = $user['email'];
$address = $user['address'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name         = trim($_POST['name'] ?? '');
    $email        = trim($_POST['email'] ?? '');
    $address      = trim($_POST['address'] ?? '');
    $new_password = $_POST['new_password'] ?? '';

    if ($name === '' || $email === '' || $address === '') {
        $error = 'Semua field wajib diisi!';
    } elseif (mb_strlen($name) < 3 || mb_strlen($name) > 100) {
        $error = 'Nama harus 3 - 100 karakter!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid!';
    } elseif (mb_strlen($address) < 10) {
        $error = 'Alamat minimal 10 karakter!';
    } elseif ($new_password !== '' && strlen($new_password) < 6) {
        $error = 'Password baru minimal 6 karakter!';
    } else {
        // Cek email dipakai user lain
        $cek = mysqli_prepare($conn, 'SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1');
        mysqli_stmt_bind_param($cek, 'si', $email, $id);
        mysqli_stmt_execute($cek);
        $cekResult = mysqli_stmt_get_result($cek);
        $dipakai   = mysqli_num_rows($cekResult) > 0;
        mysqli_stmt_close($cek);

        if ($dipakai) {
            $error = 'Email sudah digunakan oleh pengguna lain!';
        } else {
            if ($new_password !== '') {
                // Password diganti
                $hash = password_hash($new_password, PASSWORD_DEFAULT);
                $updt = mysqli_prepare($conn,
                    'UPDATE users SET name = ?, email = ?, address = ?, password = ? WHERE id = ?');
                mysqli_stmt_bind_param($updt, 'ssssi', $name, $email, $address, $hash, $id);
            } else {
                // Password lama tidak diubah
                $updt = mysqli_prepare($conn,
                    'UPDATE users SET name = ?, email = ?, address = ? WHERE id = ?');
                mysqli_stmt_bind_param($updt, 'sssi', $name, $email, $address, $id);
            }

            if (mysqli_stmt_execute($updt)) {
                mysqli_stmt_close($updt);
                $_SESSION['user_name']  = $name;
                $_SESSION['user_email'] = $email;
                set_flash('success', 'Data berhasil diperbarui!');
                header('Location: dataUser.php');
                exit;
            } else {
                $error = 'Gagal memperbarui data: ' . mysqli_error($conn);
                mysqli_stmt_close($updt);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - <?= htmlspecialchars($user['name']) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar">
    <a href="index.php" class="brand">PWeb Akademik</a>
    <div>
        <a href="dataUser.php">← Kembali</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</nav>

<div class="form-card">
    <h2>Edit Data Pengguna</h2>
    <p style="text-align:center;color:#666;font-size:13px;margin-bottom:20px">
        ID Pengguna: <strong>#<?= (int)$user['id'] ?></strong>
    </p>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form action="edit.php?id=<?= (int)$user['id'] ?>" method="POST" onsubmit="return validasiEdit()">
        <div class="form-group">
            <label for="name">Nama Lengkap</label>
            <input type="text" id="name" name="name"
                   placeholder="Masukkan nama lengkap"
                   value="<?= htmlspecialchars($name) ?>">
        </div>

        <div class="form-group">
            <label for="email">Alamat Email</label>
            <input type="email" id="email" name="email"
                   placeholder="contoh@email.com"
                   value="<?= htmlspecialchars($email) ?>">
        </div>

        <div class="form-group">
            <label for="address">Alamat Lengkap</label>
            <textarea id="address" name="address" rows="3"
                      placeholder="Jl. Contoh No.1, Kota"><?= htmlspecialchars($address) ?></textarea>
        </div>

        <div class="form-group">
            <label for="new_password">Password Baru (kosongkan jika tidak diubah)</label>
            <div style="position:relative">
                <input type="password" id="new_password" name="new_password"
                       placeholder="Isi jika ingin mengganti password">
                <span id="togglePwd" onclick="togglePassword('new_password','togglePwd')"
                      style="position:absolute;right:12px;top:12px;cursor:pointer">👁️</span>
            </div>
        </div>

        <div style="display:flex;gap:10px;margin-top:10px">
            <button type="submit" class="btn btn-primary" style="flex:1">Simpan Perubahan</button>
            <a href="dataUser.php" class="btn"
               style="flex:1;text-align:center;background:#6c757d;color:white">Batal</a>
        </div>
    </form>
</div>
<script src="../assets/js/script.js"></script>
</body>
</html>