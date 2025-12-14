<?php
$host       = "sql300.infinityfree.com";
$user       = "if0_40208473";
$pass       = "9R7UNP86JpQc";
$db         = "if0_40208473_w015_db";

$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek apakah koneksi berhasil
if (!$koneksi) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}
?>