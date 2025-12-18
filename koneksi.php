<?php
// Cek status session
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}

// 1. SET TIMEZONE
date_default_timezone_set('Asia/Jakarta');

$host = "localhost";
$user = "control";
$pass = "control2025";
$db   = "control";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
  die("Koneksi Gagal: " . mysqli_connect_error());
}

// 2. FUNGSI TANGGAL INDONESIA (Tetap dipertahankan)
function tgl_indo($tanggal)
{
  $bulan = array(
    1 => 'Januari',
    'Februari',
    'Maret',
    'April',
    'Mei',
    'Juni',
    'Juli',
    'Agustus',
    'September',
    'Oktober',
    'November',
    'Desember'
  );
  $split = explode('-', date('Y-m-d', strtotime($tanggal)));
  return $split[2] . ' ' . $bulan[(int)$split[1]] . ' ' . $split[0];
}

function hari_indo($tanggal)
{
  $hari = array(
    'Sunday' => 'Minggu',
    'Monday' => 'Senin',
    'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis',
    'Friday' => 'Jumat',
    'Saturday' => 'Sabtu'
  );
  $hari_inggris = date('l', strtotime($tanggal));
  return $hari[$hari_inggris] . ', ' . tgl_indo($tanggal);
}

// 3. [BARU] AMBIL PENGATURAN APLIKASI
// Query ini akan mengambil data dari tabel pengaturan
$q_setting = mysqli_query($koneksi, "SELECT * FROM pengaturan WHERE id=1");
$d_setting = mysqli_fetch_assoc($q_setting);

// Definisikan Variabel Global untuk App
$app_name    = $d_setting['nama_aplikasi'] ?? 'Sistem Aset';
$app_logo    = !empty($d_setting['logo']) ? 'assets/img/app/' . $d_setting['logo'] : '';
$app_favicon = !empty($d_setting['favicon']) ? 'assets/img/app/' . $d_setting['favicon'] : '';
