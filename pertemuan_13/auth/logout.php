<?php
// auth/logout.php - logout dengan flash message
session_start();
require_once '../config/flash.php';

session_unset();
session_destroy();

// Mulai session baru agar bisa menyimpan pesan flash
session_start();
set_flash('success', 'Anda berhasil logout.');

header('Location: login.php');
exit;