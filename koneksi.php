<?php
// Cek status session sebelum memulai agar tidak bentrok (double start)
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}

$host = "localhost";
$user = "control";
$pass = "control2025";
$db   = "control";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
  die("Koneksi Gagal: " . mysqli_connect_error());
}
