<?php
$server   = "localhost";
$user     = "root";
$pass     = "";
$database = "database_baru";

$conn = mysqli_connect($server, $user, $pass, $database);
if (!$conn) {
    die("Gagal koneksi database: " . mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8mb4');