<?php
include 'koneksi.php';

// Cek Login
if (!isset($_SESSION['login'])) {
  header("Location: login.php");
  exit;
}

// Logika Update Status
if (isset($_POST['update_status'])) {
  $id_jadwal = $_POST['id'];
  $status_baru = $_POST['status'];
  $catatan = $_POST['catatan'];

  $query = "UPDATE jadwal SET status='$status_baru', catatan='$catatan' WHERE id='$id_jadwal'";
  mysqli_query($koneksi, $query);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jadwal Kontrol Aset</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
  <style>
    .navbar-brand {
      font-weight: bold;
      letter-spacing: 1px;
    }

    .card-header {
      font-weight: 600;
    }
  </style>
</head>

<body class="bg-light">

  <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
      <a class="navbar-brand" href="#"><i class="bi bi-building-gear"></i> Sistem Aset</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <div class="navbar-nav ms-auto">
          <a class="nav-link active" href="index.php">Jadwal Kontrol</a>
          <a class="nav-link" href="asset.php">Kelola Aset</a>
          <a class="nav-link" href="aduan.php">Pengaduan</a>
          <a class="nav-link" href="laporan.php">Laporan</a>
          <a class="nav-link btn btn-danger btn-sm text-white px-3 mt-1 mt-lg-0" href="logout.php">Logout</a>
        </div>
      </div>
    </div>
  </nav>

  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3>📅 Dashboard Pengecekan</h3>
      <a href="asset.php" class="btn btn-sm btn-success">+ Jadwal Baru</a>
    </div>

    <div class="card shadow-sm">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark text-center">
              <tr>
                <th style="width: 15%">Tanggal</th>
                <th style="width: 20%">Aset & Lokasi</th>
                <th style="width: 15%">Status Saat Ini</th>
                <th>Update Laporan</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $sql = "SELECT jadwal.*, aset.nama_barang, aset.lokasi 
                        FROM jadwal 
                        JOIN aset ON jadwal.id_aset = aset.id 
                        ORDER BY jadwal.tanggal_cek ASC";
              $result = mysqli_query($koneksi, $sql);

              if (mysqli_num_rows($result) == 0) {
                echo "<tr><td colspan='4' class='text-center'>Belum ada jadwal pengecekan.</td></tr>";
              }

              while ($row = mysqli_fetch_assoc($result)) {
                $warna_status = match ($row['status']) {
                  'Selesai' => 'bg-success',
                  'Perlu Perbaikan' => 'bg-danger',
                  'Sedang Dicek' => 'bg-info',
                  default => 'bg-secondary'
                };
              ?>
                <tr>
                  <td class="text-center">
                    <strong><?= date('d M Y', strtotime($row['tanggal_cek'])); ?></strong>
                  </td>
                  <td>
                    <div class="fw-bold"><?= $row['nama_barang']; ?></div>
                    <small class="text-muted"><i class="bi bi-geo-alt"></i> <?= $row['lokasi']; ?></small>
                  </td>
                  <td class="text-center">
                    <span class="badge <?= $warna_status; ?> fs-6"><?= $row['status']; ?></span>
                  </td>
                  <td>
                    <form method="POST" class="row g-2">
                      <input type="hidden" name="id" value="<?= $row['id']; ?>">

                      <div class="col-md-7">
                        <input type="text" name="catatan" class="form-control form-control-sm"
                          placeholder="Catatan teknisi..." value="<?= $row['catatan']; ?>">
                      </div>
                      <div class="col-md-3">
                        <select name="status" class="form-select form-select-sm">
                          <option value="Belum Dicek" <?= $row['status'] == 'Belum Dicek' ? 'selected' : ''; ?>>Pending</option>
                          <option value="Sedang Dicek" <?= $row['status'] == 'Sedang Dicek' ? 'selected' : ''; ?>>Proses</option>
                          <option value="Selesai" <?= $row['status'] == 'Selesai' ? 'selected' : ''; ?>>Aman</option>
                          <option value="Perlu Perbaikan" <?= $row['status'] == 'Perlu Perbaikan' ? 'selected' : ''; ?>>Rusak</option>
                        </select>
                      </div>
                      <div class="col-md-2">
                        <button type="submit" name="update_status" class="btn btn-primary btn-sm w-100">Simpan</button>
                      </div>
                    </form>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>