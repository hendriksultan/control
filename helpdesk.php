<?php
include 'koneksi.php';

// Logika Simpan Laporan
if (isset($_POST['kirim_laporan'])) {
  $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
  $id_aset = $_POST['id_aset'];
  $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

  // Ambil tanggal dari date picker, gabungkan dengan jam saat ini
  $tgl_input = $_POST['tanggal_kejadian'];
  $waktu_sekarang = date('H:i:s');
  $datetime_final = $tgl_input . ' ' . $waktu_sekarang;

  // Simpan ke database (menggunakan tanggal yang dipilih user)
  $q = "INSERT INTO pengaduan (id_aset, nama_pelapor, deskripsi, tanggal_lapor) 
          VALUES ('$id_aset', '$nama', '$deskripsi', '$datetime_final')";

  if (mysqli_query($koneksi, $q)) {
    echo "<script>
            // Pakai SweetAlert bawaan browser (simple)
            alert('✅ Laporan Berhasil Terkirim! Teknisi akan segera mengecek.'); 
            window.location='helpdesk.php';
          </script>";
  } else {
    echo "<script>alert('❌ Gagal mengirim laporan.');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Helpdesk IT & Aset</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

  <style>
    body {
      background-color: #f4f6f9;
      font-family: 'Inter', sans-serif;
    }

    .navbar {
      background: linear-gradient(90deg, #1e3c72 0%, #2a5298 100%);
    }

    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
      overflow: hidden;
    }

    .card-header {
      background: #fff;
      border-bottom: 1px solid #eee;
      padding: 20px;
      font-weight: 600;
      color: #333;
    }

    .btn-primary-custom {
      background: linear-gradient(90deg, #d53369 0%, #daae51 100%);
      border: none;
      color: white;
      font-weight: 600;
    }

    .btn-primary-custom:hover {
      opacity: 0.9;
      color: white;
    }

    .form-floating>label {
      font-size: 0.9rem;
      color: #777;
    }

    .status-badge {
      font-size: 0.75rem;
      padding: 6px 12px;
      border-radius: 20px;
      letter-spacing: 0.5px;
    }

    /* Kustomisasi Flatpickr agar input putih */
    .flatpickr-input {
      background-color: white !important;
      cursor: pointer;
    }
  </style>
</head>

<body>

  <nav class="navbar navbar-expand-lg navbar-dark shadow-sm mb-4">
    <div class="container">
      <a class="navbar-brand fw-bold" href="public.php">
        <i class="bi bi-life-preserver me-2"></i>Helpdesk Aset
      </a>
      <div class="navbar-nav ms-auto d-flex flex-row gap-3">
        <a class="nav-link text-white" href="public.php"><i class="bi bi-display"></i> Monitor</a>
        <a class="btn btn-outline-light btn-sm px-3 pt-2" href="login.php">Login Teknisi</a>
      </div>
    </div>
  </nav>

  <div class="container pb-5">

    <div class="row mb-4 text-center">
      <div class="col-lg-8 mx-auto">
        <h2 class="fw-bold text-dark mb-1">Pusat Bantuan & Pelaporan</h2>
        <p class="text-muted">Laporkan kendala perangkat atau fasilitas sekolah di sini.</p>
      </div>
    </div>

    <div class="row g-4">

      <div class="col-lg-4">
        <div class="card h-100">
          <div class="card-header">
            <i class="bi bi-pencil-square text-primary me-2"></i> Buat Laporan Baru
          </div>
          <div class="card-body p-4">
            <form method="POST">

              <div class="form-floating mb-3">
                <input type="text" name="tanggal_kejadian" id="tgl_kejadian" class="form-control" placeholder="Tanggal Kejadian" required>
                <label for="tgl_kejadian">Tanggal Kejadian</label>
              </div>

              <div class="form-floating mb-3">
                <input type="text" name="nama" class="form-control" id="namaPelapor" placeholder="Nama Anda" required>
                <label for="namaPelapor">Nama Pelapor (Guru/Staff)</label>
              </div>

              <div class="form-floating mb-3">
                <select name="id_aset" class="form-select" id="pilihAset" required>
                  <option value="" disabled selected>Pilih aset...</option>
                  <?php
                  // Ambil data aset dari database
                  $aset = mysqli_query($koneksi, "SELECT * FROM aset ORDER BY nama_barang ASC");
                  while ($a = mysqli_fetch_assoc($aset)) {
                    echo "<option value='" . $a['id'] . "'>" . $a['nama_barang'] . " (" . $a['lokasi'] . ")</option>";
                  }
                  ?>
                </select>
                <label for="pilihAset">Aset yang Bermasalah</label>
              </div>

              <div class="form-floating mb-4">
                <textarea name="deskripsi" class="form-control" placeholder="Jelaskan kendala" id="descArea" style="height: 120px" required></textarea>
                <label for="descArea">Deskripsi Kerusakan / Kendala</label>
              </div>

              <button type="submit" name="kirim_laporan" class="btn btn-primary-custom w-100 py-3 rounded-3 shadow-sm">
                <i class="bi bi-send-fill me-2"></i> Kirim Laporan
              </button>

            </form>
          </div>
        </div>
      </div>

      <div class="col-lg-8">
        <div class="card h-100">
          <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-clock-history text-info me-2"></i> Riwayat (30 Hari Terakhir)</span>
            <span class="badge bg-light text-secondary border">Realtime Update</span>
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-secondary small text-uppercase">
                  <tr>
                    <th class="ps-4" width="20%">Waktu</th>
                    <th width="20%">Pelapor</th>
                    <th>Detail Masalah</th>
                    <th class="text-center" width="15%">Status</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  // --- PERUBAHAN DI SINI: FILTER 30 HARI ---
                  // Mengambil data dimana tanggal_lapor >= (Hari ini - 30 hari)
                  $sql = "SELECT pengaduan.*, aset.nama_barang, aset.lokasi 
                          FROM pengaduan 
                          JOIN aset ON pengaduan.id_aset = aset.id 
                          WHERE pengaduan.tanggal_lapor >= DATE_SUB(NOW(), INTERVAL 30 DAY)
                          ORDER BY pengaduan.id DESC";

                  $result = mysqli_query($koneksi, $sql);

                  if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                      // Logika Warna Badge
                      $statusClass = match ($row['status']) {
                        'Selesai' => 'bg-success',
                        'Sedang Diperbaiki' => 'bg-warning text-dark',
                        default => 'bg-secondary'
                      };

                      $iconStatus = match ($row['status']) {
                        'Selesai' => '<i class="bi bi-check-circle-fill"></i>',
                        'Sedang Diperbaiki' => '<i class="bi bi-tools"></i>',
                        default => '<i class="bi bi-hourglass-split"></i>'
                      };
                  ?>
                      <tr>
                        <td class="ps-4">
                          <span class="fw-bold text-dark"><?= date('d M Y', strtotime($row['tanggal_lapor'])); ?></span><br>
                          <small class="text-muted"><?= date('H:i', strtotime($row['tanggal_lapor'])); ?> WIB</small>
                        </td>
                        <td>
                          <div class="d-flex align-items-center">
                            <div class="bg-light rounded-circle text-center me-2 fw-bold text-primary" style="width:30px; height:30px; line-height:30px;">
                              <?= strtoupper(substr($row['nama_pelapor'], 0, 1)); ?>
                            </div>
                            <?= $row['nama_pelapor']; ?>
                          </div>
                        </td>
                        <td>
                          <strong class="text-primary"><?= $row['nama_barang']; ?></strong>
                          <span class="text-muted small"> (<?= $row['lokasi']; ?>)</span>
                          <div class="text-secondary small mt-1 text-truncate" style="max-width: 250px;">
                            <?= $row['deskripsi']; ?>
                          </div>
                          <?php if (!empty($row['solusi'])): ?>
                            <div class="mt-1 small text-success fst-italic bg-success-subtle px-2 py-1 rounded d-inline-block">
                              <i class="bi bi-check2-all"></i> Teknisi: <?= $row['solusi']; ?>
                            </div>
                          <?php endif; ?>
                        </td>
                        <td class="text-center">
                          <span class="badge <?= $statusClass; ?> status-badge">
                            <?= $iconStatus; ?> <?= $row['status']; ?>
                          </span>
                        </td>
                      </tr>
                  <?php
                    }
                  } else {
                    echo "<tr><td colspan='4' class='text-center py-5 text-muted'>Tidak ada laporan dalam 30 hari terakhir.</td></tr>";
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
  <script src="https://npmcdn.com/flatpickr/dist/l10n/id.js"></script>

  <script>
    // Konfigurasi Datepicker
    flatpickr("#tgl_kejadian", {
      dateFormat: "Y-m-d", // Format Database
      altInput: true, // Tampilan User
      altFormat: "l, j F Y", // Contoh: Senin, 12 Desember 2025
      defaultDate: "today", // Default hari ini
      locale: "id", // Bahasa Indonesia
      maxDate: "today" // Tidak boleh lapor untuk masa depan
    });
  </script>

</body>

</html>