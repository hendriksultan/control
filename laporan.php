<?php
include 'koneksi.php';

// Cek Login
if (!isset($_SESSION['login'])) {
  header("Location: login.php");
  exit;
}

// --- LOGIKA FILTER ---
$tgl_awal = "";
$tgl_akhir = "";

if (isset($_GET['filter'])) {
  $tgl_awal = $_GET['tgl_awal'];
  $tgl_akhir = $_GET['tgl_akhir'];

  $sql = "SELECT jadwal.*, aset.nama_barang, aset.lokasi 
            FROM jadwal 
            JOIN aset ON jadwal.id_aset = aset.id 
            WHERE jadwal.tanggal_cek BETWEEN '$tgl_awal' AND '$tgl_akhir'
            ORDER BY jadwal.tanggal_cek ASC, aset.nama_barang ASC";
} else {
  $sql = "SELECT jadwal.*, aset.nama_barang, aset.lokasi 
            FROM jadwal 
            JOIN aset ON jadwal.id_aset = aset.id 
            ORDER BY jadwal.tanggal_cek DESC";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Laporan Aset Sekolah</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

  <style>
    .flatpickr-input {
      background-color: white !important;
      cursor: pointer;
    }

    /* --- CSS KHUSUS CETAK (PRINT) --- */
    @media print {

      /* 1. Reset Margin Halaman */
      @page {
        size: auto;
        /* auto is the initial value */
        margin: 15mm;
        /* Beri sedikit margin agar tidak terpotong printer */
      }

      /* 2. Hilangkan elemen yang tidak perlu */
      .no-print,
      .navbar,
      .btn,
      form {
        display: none !important;
      }

      /* 3. Paksa Container menjadi lebar penuh (100%) */
      body,
      .container,
      .row,
      .col-md-12 {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        background-color: white !important;
      }

      /* 4. Perjelas Tabel */
      .table {
        width: 100% !important;
        border-collapse: collapse !important;
        font-size: 12pt;
        /* Ukuran font standar surat resmi */
        color: #000 !important;
      }

      /* Border tabel harus hitam pekat */
      .table-bordered th,
      .table-bordered td {
        border: 1px solid #000 !important;
        padding: 8px !important;
      }

      /* Header Tabel */
      thead {
        display: table-header-group;
      }

      /* Agar warna background (seperti status) tetap muncul */
      * {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
      }

      /* Header Laporan (Kop) lebih rapi */
      .header-laporan {
        margin-bottom: 20px;
        border-bottom: 2px solid #000;
        padding-bottom: 10px;
      }
    }
  </style>
</head>

<body class="bg-light">

  <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 no-print shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#"><i class="bi bi-file-earmark-text"></i> Sistem Aset</a>
      <div class="navbar-nav ms-auto">
        <a class="nav-link" href="index.php">Jadwal Kontrol</a>
        <a class="nav-link" href="asset.php">Kelola Aset</a>
        <a class="nav-link" href="aduan.php">Pengaduan</a>
        <a class="nav-link active" href="laporan.php">Laporan</a>
      </div>
    </div>
  </nav>

  <div class="container mt-4">

    <div class="text-center mb-4 header-laporan">
      <h3 class="fw-bold text-uppercase mb-1">Laporan Kontrol Aset Teknologi</h3>
      <h5 class="fw-normal mb-1">SD Muhammad Al-Unaizy</h5>

      <?php if (!empty($tgl_awal) && !empty($tgl_akhir)): ?>
        <p class="mb-0">Periode: <b><?= date('d M Y', strtotime($tgl_awal)); ?></b> s/d <b><?= date('d M Y', strtotime($tgl_akhir)); ?></b></p>
      <?php else: ?>
        <p class="mb-0">Periode: <b>Semua Riwayat</b></p>
      <?php endif; ?>

      <p class="text-muted small fst-italic mb-0">Dicetak pada: <?= date('d F Y H:i'); ?></p>
    </div>

    <div class="card shadow-sm mb-4 no-print border-0">
      <div class="card-body bg-white rounded">
        <form method="GET" class="row g-3 align-items-end">

          <div class="col-md-3">
            <label class="form-label small fw-bold text-secondary">Dari Tanggal</label>
            <div class="input-group">
              <span class="input-group-text bg-white text-primary"><i class="bi bi-calendar-event"></i></span>
              <input type="text" name="tgl_awal" class="form-control datepicker" placeholder="Pilih Tanggal..." value="<?= $tgl_awal; ?>" required>
            </div>
          </div>

          <div class="col-md-3">
            <label class="form-label small fw-bold text-secondary">Sampai Tanggal</label>
            <div class="input-group">
              <span class="input-group-text bg-white text-primary"><i class="bi bi-calendar-check"></i></span>
              <input type="text" name="tgl_akhir" class="form-control datepicker" placeholder="Pilih Tanggal..." value="<?= $tgl_akhir; ?>" required>
            </div>
          </div>

          <div class="col-md-6 d-flex gap-2">
            <button type="submit" name="filter" class="btn btn-primary">
              <i class="bi bi-filter"></i> Tampilkan
            </button>
            <a href="laporan.php" class="btn btn-outline-secondary">Reset</a>
            <button type="button" onclick="window.print()" class="btn btn-success ms-auto shadow-sm">
              <i class="bi bi-printer"></i> Cetak PDF
            </button>
          </div>

        </form>
      </div>
    </div>

    <div class="">
      <table class="table table-bordered border-dark align-middle w-100">
        <thead class="table-light text-center border-dark" style="background-color: #f8f9fa !important;">
          <tr>
            <th width="5%">No</th>
            <th width="15%">Tanggal</th>
            <th>Nama Aset</th>
            <th>Lokasi</th>
            <th width="15%">Status</th>
            <th>Catatan</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $result = mysqli_query($koneksi, $sql);
          $no = 1;

          if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
              $status = $row['status'];
          ?>
              <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td class="text-center"><?= date('d/m/Y', strtotime($row['tanggal_cek'])); ?></td>
                <td class="fw-bold"><?= $row['nama_barang']; ?></td>
                <td><?= $row['lokasi']; ?></td>
                <td class="text-center">
                  <span class="fw-bold text-uppercase small"><?= $status; ?></span>
                </td>
                <td><?= empty($row['catatan']) ? '-' : $row['catatan']; ?></td>
              </tr>
          <?php
            }
          } else {
            echo "<tr><td colspan='6' class='text-center py-4 text-muted fst-italic'>Tidak ada data.</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>

    <div class="mt-5 d-flex justify-content-end break-inside-avoid">
      <div class="text-center" style="width: 250px;">
        <p>Tertanda,</p>
        <br><br><br><br>
        <p class="fw-bold text-decoration-underline">_______________________</p>
        <p class="mb-0">Kasie IT</p>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
  <script src="https://npmcdn.com/flatpickr/dist/l10n/id.js"></script>

  <script>
    flatpickr(".datepicker", {
      dateFormat: "Y-m-d",
      altInput: true,
      altFormat: "j F Y",
      locale: "id",
      allowInput: true
    });
  </script>

</body>

</html>