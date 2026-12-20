<?php
// auth/register.php - Create (INSERT)
session_start();
require_once '../config/koneksi.php';
require_once '../config/flash.php';

$error   = '';
$name    = '';
$email   = '';
$address = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $address  = trim($_POST['address'] ?? '');

    if ($name === '' || $email === '' || $password === '' || $address === '') {
        $error = 'Semua field wajib diisi!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid!';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } elseif (mb_strlen($address) < 10) {
        $error = 'Alamat minimal 10 karakter!';
    } else {
        // Cek email sudah terdaftar
        $cek = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($cek, "s", $email);
        mysqli_stmt_execute($cek);
        $cekResult = mysqli_stmt_get_result($cek);
        $sudahAda  = mysqli_num_rows($cekResult) > 0;
        mysqli_stmt_close($cek);

        if ($sudahAda) {
            $error = 'Email sudah terdaftar!';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn,
                "INSERT INTO users (name, email, password, address) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $hash, $address);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                if (isset($_SESSION['user_id'])) {
                    // Sedang login (klik "+ Tambah User"), kembali ke daftar
                    set_flash('success', 'User baru berhasil ditambahkan!');
                    header('Location: ../users/dataUser.php');
                } else {
                    set_flash('success', 'Registrasi berhasil! Silakan login.');
                    header('Location: login.php');
                }
                exit;
            } else {
                $error = 'Gagal menyimpan data: ' . mysqli_error($conn);
                mysqli_stmt_close($stmt);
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
    <title>Daftar - PWeb Akademik</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar">
    <a href="../index.php" class="brand">PWeb Akademik</a>
    <div>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="../users/dataUser.php">← Kembali</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Daftar</a>
        <?php endif; ?>
    </div>
</nav>

<div class="form-card">
    <h2>Daftar Akun Baru</h2>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form action="register.php" method="POST" onsubmit="return validasiRegister()">
        <div class="form-group">
            <label for="name">Nama Lengkap</label>
            <input type="text" id="name" name="name"
                   placeholder="Masukkan nama lengkap"
                   value="<?= htmlspecialchars($name) ?>">
            <small id="nameError" style="display:none;color:#dc3545"></small>
        </div>

        <div class="form-group">
            <label for="email">Alamat Email</label>
            <input type="email" id="email" name="email"
                   placeholder="email@contoh.com"
                   value="<?= htmlspecialchars($email) ?>">
            <small id="emailError" style="display:none;color:#dc3545"></small>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <div style="position:relative">
                <input type="password" id="password" name="password"
                       placeholder="Minimal 6 karakter">
                <span id="togglePwd" onclick="togglePassword('password','togglePwd')"
                      style="position:absolute;right:12px;top:12px;cursor:pointer">👁️</span>
            </div>
        </div>

        <div class="form-group">
            <label for="address">Alamat Lengkap</label>
            <textarea id="address" name="address" rows="3"
                      placeholder="Jl. Contoh No.1, Kota"><?= htmlspecialchars($address) ?></textarea>
            <small id="addressError" style="display:none;color:#dc3545"></small>
        </div>

        <button type="submit" class="btn btn-primary">Daftar</button>
    </form>

    <p class="text-center" style="margin-top:20px">
        Sudah punya akun?
        <a href="login.php" class="link-secondary">Login di sini</a>
    </p>
</div>
<script src="../assets/js/script.js"></script>
</body>
</html>