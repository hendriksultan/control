<?php
include 'koneksi.php';

// Cek Login
if (!isset($_SESSION['login'])) {
  header("Location: login.php");
  exit;
}

// --- LOGIKA CRUD ---

// 1. TAMBAH DATA (CREATE) - MANUAL
if (isset($_POST['simpan_aduan'])) {
  $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
  $nama_aset = mysqli_real_escape_string($koneksi, $_POST['nama_aset']);
  $lokasi_aset = mysqli_real_escape_string($koneksi, $_POST['lokasi_aset']);
  $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
  $tanggal = $_POST['tanggal'] . ' ' . date('H:i:s');

  $q = "INSERT INTO pengaduan (nama_aset, lokasi_aset, nama_pelapor, deskripsi, tanggal_lapor, status) 
          VALUES ('$nama_aset', '$lokasi_aset', '$nama', '$deskripsi', '$tanggal', 'Pending')";

  if (mysqli_query($koneksi, $q)) {
    echo "<script>alert('Data berhasil ditambahkan!'); window.location='aduan.php';</script>";
  } else {
    echo "<script>alert('Gagal: " . mysqli_error($koneksi) . "');</script>";
  }
}

// 2. EDIT DATA LAPORAN (UPDATE DATA)
if (isset($_POST['edit_data_aduan'])) {
  $id = $_POST['id'];
  $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
  $nama_aset = mysqli_real_escape_string($koneksi, $_POST['nama_aset']);
  $lokasi_aset = mysqli_real_escape_string($koneksi, $_POST['lokasi_aset']);
  $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
  $tanggal = $_POST['tanggal'];

  $q = "UPDATE pengaduan SET nama_aset='$nama_aset', lokasi_aset='$lokasi_aset', nama_pelapor='$nama', deskripsi='$deskripsi', tanggal_lapor='$tanggal' WHERE id='$id'";
  mysqli_query($koneksi, $q);
  echo "<script>alert('Data laporan berhasil diubah!'); window.location='aduan.php';</script>";
}

// 3. UPDATE STATUS & SOLUSI
if (isset($_POST['update_status'])) {
  $id = $_POST['id'];
  $status = $_POST['status'];
  $solusi = mysqli_real_escape_string($koneksi, $_POST['solusi']);

  mysqli_query($koneksi, "UPDATE pengaduan SET status='$status', solusi='$solusi' WHERE id='$id'");
  echo "<script>window.location='aduan.php';</script>";
}

// 4. HAPUS DATA
if (isset($_GET['hapus'])) {
  $id = $_GET['hapus'];
  mysqli_query($koneksi, "DELETE FROM pengaduan WHERE id='$id'");
  echo "<script>alert('Data berhasil dihapus!'); window.location='aduan.php';</script>";
}

// --- LOGIKA FILTER TANGGAL ---
$tgl_awal = "";
$tgl_akhir = "";
$is_filtered = false;
$where_clause = "";

if (isset($_GET['filter']) && !empty($_GET['tgl_awal']) && !empty($_GET['tgl_akhir'])) {
  $tgl_awal = $_GET['tgl_awal'];
  $tgl_akhir = $_GET['tgl_akhir'];
  $is_filtered = true;
  $where_clause = "WHERE DATE(p.tanggal_lapor) BETWEEN '$tgl_awal' AND '$tgl_akhir'";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Pengaduan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

  <style>
    /* --- CSS KHUSUS CETAK (PRINT) --- */
    @media print {

      /* Atur Kertas Landscape agar tabel lebar muat */
      @page {
        size: landscape;
        margin: 10mm;
      }

      /* Sembunyikan elemen yang tidak perlu */
      .no-print,
      .navbar,
      .btn,
      .modal,
      form,
      .input-group {
        display: none !important;
      }

      /* Paksa Container & Tabel menjadi Lebar 100% */
      body,
      .container,
      .row,
      .col-md-12,
      .card,
      .card-body,
      .table-responsive {
        width: 100% !important;
        max-width: none !important;
        margin: 0 !important;
        padding: 0 !important;
        background-color: white !important;
        border: none !important;
        box-shadow: none !important;
        overflow: visible !important;
        /* Penting agar tabel tidak terpotong */
      }

      /* Styling Tabel agar Hitam Putih Jelas */
      .table {
        width: 100% !important;
        border-collapse: collapse !important;
        font-size: 11pt;
        /* Font sedikit dibesarkan */
        color: #000;
        table-layout: fixed;
        /* Agar lebar kolom patuh pada width persen */
      }

      .table th,
      .table td {
        border: 1px solid #000 !important;
        padding: 8px !important;
        vertical-align: top !important;
        word-wrap: break-word;
        /* Agar teks panjang turun ke bawah */
      }

      /* Atur Lebar Kolom saat Print */
      .table th:nth-child(1) {
        width: 15%;
      }

      /* Tgl & Pelapor */
      .table th:nth-child(2) {
        width: 40%;
      }

      /* Masalah & Aset (Paling Lebar) */
      .table th:nth-child(3) {
        width: 15%;
      }

      /* Status */
      .table th:nth-child(4) {
        width: 30%;
      }

      /* Solusi */
      .table th:nth-child(5),
      .table td:nth-child(5) {
        display: none !important;
      }

      /* Sembunyikan Kolom Aksi */

      /* Kop Laporan */
      .print-header {
        display: block !important;
        text-align: center;
        margin-bottom: 20px;
        border-bottom: 2px solid black;
        padding-bottom: 10px;
      }

      /* Pastikan teks solusi muncul, form input hilang */
      .print-text {
        display: block !important;
      }

      .form-control,
      textarea {
        display: none !important;
      }
    }

    /* Default: Sembunyikan Kop di layar biasa */
    .print-header,
    .print-text {
      display: none;
    }
  </style>
</head>

<body class="bg-light">

  <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm no-print">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">Sistem Aset</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Jadwal Kontrol</a></li>
          <li class="nav-item"><a class="nav-link active" href="aduan.php">Pengaduan</a></li>
          <li class="nav-item"><a class="nav-link" href="asset.php">Kelola Aset</a></li>
          <li class="nav-item"><a class="nav-link" href="laporan.php">Laporan</a></li>
          <li class="nav-item ms-lg-3"><a class="nav-link btn btn-danger btn-sm text-white" href="logout.php">Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container">

    <div class="print-header">
      <h3 class="text-uppercase fw-bold mb-0">Laporan Rekapitulasi Pengaduan Aset</h3>
      <p class="mb-0">Sekolah Menengah Kejuruan (Contoh)</p>
      <?php if ($is_filtered): ?>
        <small>Periode: <?= date('d M Y', strtotime($tgl_awal)); ?> s/d <?= date('d M Y', strtotime($tgl_akhir)); ?></small>
      <?php else: ?>
        <small>Periode: Semua Riwayat Data</small>
      <?php endif; ?>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
      <h3 class="text-primary"><i class="bi bi-inbox-fill"></i> Kelola Pengaduan</h3>
      <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-circle"></i> Tambah Manual
      </button>
    </div>

    <div class="card shadow-sm border-0 mb-3 no-print">
      <div class="card-body bg-white py-3">
        <form method="GET" class="row g-2 align-items-end">
          <div class="col-md-3">
            <label class="small fw-bold text-secondary">Dari Tanggal</label>
            <input type="date" name="tgl_awal" class="form-control form-control-sm" value="<?= $tgl_awal; ?>" required>
          </div>
          <div class="col-md-3">
            <label class="small fw-bold text-secondary">Sampai Tanggal</label>
            <input type="date" name="tgl_akhir" class="form-control form-control-sm" value="<?= $tgl_akhir; ?>" required>
          </div>
          <div class="col-md-6">
            <button type="submit" name="filter" class="btn btn-primary btn-sm"><i class="bi bi-filter"></i> Tampilkan</button>
            <a href="aduan.php" class="btn btn-outline-secondary btn-sm">Reset</a>
            <button type="button" onclick="window.print()" class="btn btn-dark btn-sm float-end"><i class="bi bi-printer"></i> Cetak PDF</button>
          </div>
        </form>
      </div>
    </div>

    <div class="card shadow-sm border-0">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
              <tr>
                <th>Tgl & Pelapor</th>
                <th>Masalah & Aset</th>
                <th>Status</th>
                <th>Tindak Lanjut / Solusi</th>
                <th class="text-center col-aksi no-print">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $sql = "SELECT p.*, a.nama_barang, a.lokasi 
                                    FROM pengaduan p 
                                    LEFT JOIN aset a ON p.id_aset = a.id 
                                    $where_clause
                                    ORDER BY FIELD(p.status, 'Pending', 'Sedang Diperbaiki', 'Selesai'), p.tanggal_lapor DESC";

              $result = mysqli_query($koneksi, $sql);

              if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                  $warna = match ($row['status']) {
                    'Pending' => 'bg-danger',
                    'Sedang Diperbaiki' => 'bg-warning text-dark',
                    'Selesai' => 'bg-success',
                    default => 'bg-secondary'
                  };

                  $tampil_nama_aset = !empty($row['nama_barang']) ? $row['nama_barang'] : $row['nama_aset'];
                  $tampil_lokasi    = !empty($row['lokasi']) ? $row['lokasi'] : $row['lokasi_aset'];

                  $js_nama_aset = htmlspecialchars($tampil_nama_aset ?? '', ENT_QUOTES);
                  $js_lokasi    = htmlspecialchars($tampil_lokasi ?? '', ENT_QUOTES);
                  $js_pelapor   = htmlspecialchars($row['nama_pelapor'] ?? '', ENT_QUOTES);
                  $js_deskripsi = htmlspecialchars($row['deskripsi'] ?? '', ENT_QUOTES);
              ?>
                  <tr>
                    <td>
                      <small class="text-muted"><?= date('d/m/Y', strtotime($row['tanggal_lapor'])); ?></small><br>
                      <small class="text-muted"><?= date('H:i', strtotime($row['tanggal_lapor'])); ?></small><br>
                      <strong><?= $row['nama_pelapor']; ?></strong>
                    </td>
                    <td>
                      <strong class="text-primary"><?= $tampil_nama_aset; ?></strong>
                      <small class="text-muted border px-1 rounded"><?= $tampil_lokasi; ?></small>
                      <br>
                      <span class="fst-italic text-secondary small">"<?= $row['deskripsi']; ?>"</span>
                    </td>
                    <td class="text-center">
                      <span class="badge <?= $warna; ?> fs-6 text-uppercase"><?= $row['status']; ?></span>
                    </td>
                    <td>
                      <span class="print-text">
                        <?= empty($row['solusi']) ? '-' : $row['solusi']; ?>
                      </span>

                      <form method="POST" class="no-print">
                        <input type="hidden" name="id" value="<?= $row['id']; ?>">
                        <textarea name="solusi" class="form-control form-control-sm mb-2" placeholder="Solusi..." rows="2"><?= $row['solusi']; ?></textarea>
                        <div class="input-group input-group-sm">
                          <select name="status" class="form-select">
                            <option value="Pending" <?= $row['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="Sedang Diperbaiki" <?= $row['status'] == 'Sedang Diperbaiki' ? 'selected' : ''; ?>>Proses</option>
                            <option value="Selesai" <?= $row['status'] == 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
                          </select>
                          <button type="submit" name="update_status" class="btn btn-primary"><i class="bi bi-save"></i></button>
                        </div>
                      </form>
                    </td>
                    <td class="text-center col-aksi no-print">
                      <button class="btn btn-warning btn-sm mb-1 text-white"
                        data-bs-toggle="modal"
                        data-bs-target="#modalEdit"
                        onclick="isiModalEdit(
                                                '<?= $row['id']; ?>', 
                                                '<?= $js_pelapor; ?>', 
                                                '<?= $js_nama_aset; ?>', 
                                                '<?= $js_lokasi; ?>', 
                                                '<?= $js_deskripsi; ?>', 
                                                '<?= $row['tanggal_lapor']; ?>'
                                            )">
                        <i class="bi bi-pencil-square"></i>
                      </button>
                      <a href="aduan.php?hapus=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')"><i class="bi bi-trash"></i></a>
                    </td>
                  </tr>
              <?php
                }
              } else {
                echo "<tr><td colspan='5' class='text-center py-4 text-muted'>Tidak ada data pengaduan.</td></tr>";
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title">Tambah Aduan Manual</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form method="POST">
          <div class="modal-body">
            <div class="mb-3"><label>Tanggal</label><input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d'); ?>" required></div>
            <div class="mb-3"><label>Nama Pelapor</label><input type="text" name="nama" class="form-control" required></div>
            <div class="mb-3"><label>Nama Aset</label><input type="text" name="nama_aset" class="form-control" required></div>
            <div class="mb-3"><label>Lokasi</label><input type="text" name="lokasi_aset" class="form-control" required></div>
            <div class="mb-3"><label>Masalah</label><textarea name="deskripsi" class="form-control" rows="3" required></textarea></div>
          </div>
          <div class="modal-footer"><button type="submit" name="simpan_aduan" class="btn btn-success">Simpan</button></div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header bg-warning text-white">
          <h5 class="modal-title">Edit Laporan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form method="POST">
          <div class="modal-body">
            <input type="hidden" name="id" id="edit_id">
            <div class="mb-3"><label>Waktu</label><input type="datetime-local" name="tanggal" id="edit_tanggal" class="form-control" required></div>
            <div class="mb-3"><label>Pelapor</label><input type="text" name="nama" id="edit_nama" class="form-control" required></div>
            <div class="mb-3"><label>Aset</label><input type="text" name="nama_aset" id="edit_nama_aset" class="form-control" required></div>
            <div class="mb-3"><label>Lokasi</label><input type="text" name="lokasi_aset" id="edit_lokasi_aset" class="form-control" required></div>
            <div class="mb-3"><label>Masalah</label><textarea name="deskripsi" id="edit_deskripsi" class="form-control" rows="3" required></textarea></div>
          </div>
          <div class="modal-footer"><button type="submit" name="edit_data_aduan" class="btn btn-warning text-white">Update</button></div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function isiModalEdit(id, nama, namaAset, lokasiAset, deskripsi, tanggal) {
      document.getElementById('edit_id').value = id;
      document.getElementById('edit_nama').value = nama;
      document.getElementById('edit_nama_aset').value = namaAset;
      document.getElementById('edit_lokasi_aset').value = lokasiAset;
      document.getElementById('edit_deskripsi').value = deskripsi;
      document.getElementById('edit_tanggal').value = tanggal;
    }
  </script>
</body>

</html>