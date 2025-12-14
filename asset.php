<?php
include 'koneksi.php';

// Cek Login
if (!isset($_SESSION['login'])) {
  header("Location: login.php");
  exit;
}

// --- LOGIKA CRUD ---

// 1. Tambah / Update Aset
if (isset($_POST['simpan_aset'])) {
  $nama = $_POST['nama'];
  $lokasi = $_POST['lokasi'];
  $jenis = $_POST['jenis'];

  if (!empty($_POST['id_edit'])) {
    // Mode Update
    $id = $_POST['id_edit'];
    $q = "UPDATE aset SET nama_barang='$nama', lokasi='$lokasi', jenis='$jenis' WHERE id='$id'";
  } else {
    // Mode Insert
    $q = "INSERT INTO aset (nama_barang, lokasi, jenis) VALUES ('$nama', '$lokasi', '$jenis')";
  }
  mysqli_query($koneksi, $q);
  echo "<script>window.location='asset.php';</script>";
}

// 2. Hapus Aset
if (isset($_GET['hapus'])) {
  $id = $_GET['hapus'];
  mysqli_query($koneksi, "DELETE FROM aset WHERE id='$id'");
  echo "<script>window.location='asset.php';</script>";
}

// 3. Ambil data untuk Edit
$edit_data = null;
if (isset($_GET['edit'])) {
  $id = $_GET['edit'];
  $sql_edit = mysqli_query($koneksi, "SELECT * FROM aset WHERE id='$id'");
  $edit_data = mysqli_fetch_assoc($sql_edit);
}

// 4. Buat Jadwal Baru
if (isset($_POST['buat_jadwal'])) {
  $id_aset = $_POST['id_aset'];
  $tanggal = $_POST['tanggal'];

  // Default status: Belum Dicek
  mysqli_query($koneksi, "INSERT INTO jadwal (id_aset, tanggal_cek, status) VALUES ('$id_aset', '$tanggal', 'Belum Dicek')");
  echo "<script>alert('Jadwal berhasil dibuat!'); window.location='index.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Aset</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

  <style>
    .navbar-brand {
      font-weight: bold;
      letter-spacing: 1px;
    }

    .card-header {
      font-weight: 600;
    }

    /* Agar input datepicker terlihat clickable */
    .flatpickr-input {
      background-color: white !important;
      cursor: pointer;
    }
  </style>
</head>

<body class="bg-light">

  <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm sticky-top">
    <div class="container">
      <a class="navbar-brand" href="index.php"><i class="bi bi-building-gear"></i> Sistem Aset</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link" href="index.php">Jadwal Kontrol</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="asset.php">Kelola Aset</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="aduan.php">Pengaduan</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="laporan.php">Laporan</a>
          </li>
          <li class="nav-item ms-lg-3">
            <a class="nav-link btn btn-danger btn-sm text-white px-3 mt-1 mt-lg-0" href="logout.php">Logout</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container py-4">

    <div class="row g-4 mb-5">

      <div class="col-lg-6">
        <div class="card shadow-sm h-100 border-0">
          <div class="card-header bg-white text-primary border-bottom border-primary border-3">
            <i class="bi bi-box-seam"></i> <?= $edit_data ? 'Edit Data Aset' : 'Tambah Aset Baru'; ?>
          </div>
          <div class="card-body">
            <form method="POST">
              <input type="hidden" name="id_edit" value="<?= $edit_data['id'] ?? ''; ?>">

              <div class="mb-3">
                <label class="form-label text-secondary small">Nama Barang</label>
                <input type="text" name="nama" class="form-control" placeholder="Contoh: Laptop Guru 01" value="<?= $edit_data['nama_barang'] ?? ''; ?>" required>
              </div>

              <div class="mb-3">
                <label class="form-label text-secondary small">Lokasi</label>
                <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Lab Komputer 1" value="<?= $edit_data['lokasi'] ?? ''; ?>" required>
              </div>

              <div class="mb-4">
                <label class="form-label text-secondary small">Jenis Aset</label>
                <select name="jenis" class="form-select">
                  <?php
                  $opts = ['Komputer/Laptop', 'Jaringan (Router/Switch)', 'Printer/Sanner', 'Elektronik Lain'];
                  foreach ($opts as $o) {
                    $selected = ($edit_data && $edit_data['jenis'] == $o) ? 'selected' : '';
                    echo "<option $selected>$o</option>";
                  }
                  ?>
                </select>
              </div>

              <div class="d-grid gap-2">
                <button type="submit" name="simpan_aset" class="btn btn-success">
                  <i class="bi bi-save"></i> <?= $edit_data ? 'Update Aset' : 'Simpan Aset'; ?>
                </button>
                <?php if ($edit_data): ?>
                  <a href="asset.php" class="btn btn-outline-secondary">Batal Edit</a>
                <?php endif; ?>
              </div>
            </form>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="card shadow-sm h-100 border-0">
          <div class="card-header bg-white text-info border-bottom border-info border-3">
            <i class="bi bi-calendar-plus"></i> Buat Jadwal Kontrol
          </div>
          <div class="card-body">
            <form method="POST">
              <div class="mb-3">
                <label class="form-label text-secondary small">Pilih Aset</label>
                <select name="id_aset" class="form-select" required>
                  <option value="" disabled selected>-- Pilih Salah Satu --</option>
                  <?php
                  $aset = mysqli_query($koneksi, "SELECT * FROM aset ORDER BY nama_barang ASC");
                  while ($a = mysqli_fetch_assoc($aset)) {
                    echo "<option value='" . $a['id'] . "'>" . $a['nama_barang'] . " (" . $a['lokasi'] . ")</option>";
                  }
                  ?>
                </select>
              </div>

              <div class="mb-4">
                <label class="form-label text-secondary small">Tanggal Pengecekan</label>
                <div class="input-group">
                  <span class="input-group-text bg-white text-secondary"><i class="bi bi-calendar-event"></i></span>
                  <input type="text" name="tanggal" id="datepicker" class="form-control" placeholder="Pilih Tanggal..." required>
                </div>
              </div>

              <div class="d-grid">
                <button type="submit" name="buat_jadwal" class="btn btn-primary">
                  <i class="bi bi-calendar-check"></i> Simpan ke Jadwal
                </button>
              </div>
            </form>

            <div class="alert alert-info mt-3 mb-0 small">
              <i class="bi bi-info-circle"></i> Jadwal yang dibuat akan muncul di halaman <b>Jadwal Kontrol</b>.
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="card shadow-sm border-0">
      <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <span class="mb-0"><i class="bi bi-list-ul"></i> Daftar Semua Aset</span>
        <span class="badge bg-secondary">Total:
          <?php $count = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM aset"));
          echo $count; ?>
        </span>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover table-striped mb-0 align-middle">
            <thead class="table-light">
              <tr>
                <th class="ps-4">Nama Barang</th>
                <th>Lokasi</th>
                <th>Jenis</th>
                <th class="text-center" style="width: 160px;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $list = mysqli_query($koneksi, "SELECT * FROM aset ORDER BY id DESC");
              if (mysqli_num_rows($list) > 0) {
                while ($data = mysqli_fetch_assoc($list)) {
              ?>
                  <tr>
                    <td class="ps-4 fw-bold text-dark"><?= $data['nama_barang']; ?></td>
                    <td><span class="badge bg-light text-dark border"><?= $data['lokasi']; ?></span></td>
                    <td><?= $data['jenis']; ?></td>
                    <td class="text-center">
                      <div class="d-flex justify-content-center gap-2">
                        <a href="asset.php?edit=<?= $data['id']; ?>" class="btn btn-warning btn-sm text-white" title="Edit">
                          <i class="bi bi-pencil-square"></i>
                        </a>
                        <a href="asset.php?hapus=<?= $data['id']; ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin hapus aset ini?');">
                          <i class="bi bi-trash"></i>
                        </a>
                      </div>
                    </td>
                  </tr>
              <?php
                }
              } else {
                echo "<tr><td colspan='4' class='text-center py-4 text-muted'>Belum ada data aset.</td></tr>";
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
  <script>
    // Inisialisasi Datepicker
    flatpickr("#datepicker", {
      dateFormat: "Y-m-d", // Format sesuai database MySQL
      minDate: "today", // Opsional: Tidak boleh pilih tanggal kemarin
      allowInput: true // Mengizinkan ketik manual jika perlu
    });
  </script>
</body>

</html>