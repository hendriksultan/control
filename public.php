<?php
// Hubungkan ke database
include 'koneksi.php';
// CATATAN: Tidak ada session_start() atau cek login di sini karena ini halaman publik
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <meta http-equiv="refresh" content="30">

  <title>Monitor Status Aset</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

  <style>
    body {
      background-color: #f0f2f5;
    }

    .status-badge {
      font-size: 0.9em;
      font-weight: 500;
      letter-spacing: 0.5px;
    }

    .table-hover tbody tr:hover {
      background-color: #e9ecef;
    }
  </style>
</head>

<body>

  <nav class="navbar navbar-dark bg-dark shadow-sm">
    <div class="container">
      <span class="navbar-brand mb-0 h1">
        <i class="bi bi-display"></i> Monitor Status Aset
      </span>
      <a href="login.php" class="btn btn-outline-light btn-sm">
        <i class="bi bi-box-arrow-in-right"></i> Login Petugas
      </a>
    </div>
  </nav>

  <div class="container mt-4">

    <div class="text-center mb-4">
      <h2 class="fw-bold text-dark">📡 Status Pengecekan Terkini</h2>
      <p class="text-muted">
        Halaman ini diperbarui otomatis setiap 30 detik.<br>
        <small>Update Terakhir: <span id="clock"></span></small>
      </p>
    </div>

    <div class="card shadow border-0 overflow-hidden">
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-striped table-hover align-middle mb-0">
            <thead class="bg-primary text-white text-center">
              <tr>
                <th class="py-3">Tanggal Jadwal</th>
                <th class="py-3">Nama Aset</th>
                <th class="py-3">Lokasi</th>
                <th class="py-3">Status</th>
                <th class="py-3">Catatan Terakhir</th>
              </tr>
            </thead>
            <tbody>
              <?php
              // Ambil data jadwal, urutkan dari tanggal terbaru (DESC)
              // Supaya pengunjung melihat update terakhir paling atas
              $sql = "SELECT jadwal.*, aset.nama_barang, aset.lokasi 
                      FROM jadwal 
                      JOIN aset ON jadwal.id_aset = aset.id 
                      ORDER BY jadwal.tanggal_cek DESC, jadwal.id DESC";

              $result = mysqli_query($koneksi, $sql);

              if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                  // Tentukan warna badge berdasarkan status
                  $warna = match ($row['status']) {
                    'Selesai' => 'bg-success',
                    'Perlu Perbaikan' => 'bg-danger',
                    'Sedang Dicek' => 'bg-info text-dark',
                    default => 'bg-secondary'
                  };

                  // Ikon status
                  $icon = match ($row['status']) {
                    'Selesai' => '<i class="bi bi-check-circle-fill"></i>',
                    'Perlu Perbaikan' => '<i class="bi bi-exclamation-triangle-fill"></i>',
                    'Sedang Dicek' => '<i class="bi bi-gear-wide-connected fa-spin"></i>',
                    default => '<i class="bi bi-clock"></i>'
                  };
              ?>
                  <tr>
                    <td class="text-center fw-bold text-secondary">
                      <?= date('d M Y', strtotime($row['tanggal_cek'])); ?>
                    </td>
                    <td>
                      <span class="fw-bold text-dark d-block"><?= $row['nama_barang']; ?></span>
                    </td>
                    <td>
                      <i class="bi bi-geo-alt-fill text-danger"></i> <?= $row['lokasi']; ?>
                    </td>
                    <td class="text-center">
                      <span class="badge rounded-pill <?= $warna; ?> px-3 py-2 status-badge shadow-sm">
                        <?= $icon; ?> <?= $row['status']; ?>
                      </span>
                    </td>
                    <td class="text-muted fst-italic">
                      <?= empty($row['catatan']) ? '-' : $row['catatan']; ?>
                    </td>
                  </tr>
              <?php
                }
              } else {
                echo "<tr><td colspan='5' class='text-center py-5 text-muted'>Belum ada data pengecekan saat ini.</td></tr>";
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="text-center mt-4 mb-5 text-muted small">
      &copy; <?= date('Y'); ?> Sistem Informasi Aset Sekolah
    </div>

  </div>

  <script>
    function updateClock() {
      const now = new Date();
      document.getElementById('clock').innerText = now.toLocaleTimeString('id-ID');
    }
    setInterval(updateClock, 1000);
    updateClock();
  </script>

</body>

</html>