<?php
include 'config/koneksi.php';
include 'components/header.php';

// Load SweetAlert
echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';

// Cek Login
if (!isset($_SESSION['login'])) {
  echo "<script>window.location='login';</script>";
  exit;
}

// --- LOGIKA CRUD ---
if (isset($_POST['simpan_aduan'])) {
  $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
  $nama_aset = mysqli_real_escape_string($koneksi, $_POST['nama_aset']);
  $lokasi_aset = mysqli_real_escape_string($koneksi, $_POST['lokasi_aset']);
  $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
  $tanggal = $_POST['tanggal'] . ' ' . date('H:i:s');

  $q = "INSERT INTO pengaduan (nama_aset, lokasi_aset, nama_pelapor, deskripsi, tanggal_lapor, status) 
          VALUES ('$nama_aset', '$lokasi_aset', '$nama', '$deskripsi', '$tanggal', 'Pending')";

  if (mysqli_query($koneksi, $q)) {
    echo "<script>Swal.fire({toast: true, position: 'top-end', icon: 'success', title: 'Laporan berhasil dikirim!', showConfirmButton: false, timer: 1500}).then(() => { window.location='aduan'; });</script>";
  }
}

if (isset($_POST['edit_data_aduan'])) {
  $id = $_POST['id'];
  $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
  $nama_aset = mysqli_real_escape_string($koneksi, $_POST['nama_aset']);
  $lokasi_aset = mysqli_real_escape_string($koneksi, $_POST['lokasi_aset']);
  $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
  $tanggal = $_POST['tanggal'];
  $q = "UPDATE pengaduan SET nama_aset='$nama_aset', lokasi_aset='$lokasi_aset', nama_pelapor='$nama', deskripsi='$deskripsi', tanggal_lapor='$tanggal' WHERE id='$id'";
  if (mysqli_query($koneksi, $q)) {
    echo "<script>Swal.fire({toast: true, position: 'top-end', icon: 'success', title: 'Data laporan diperbarui!', showConfirmButton: false, timer: 1500}).then(() => { window.location='aduan'; });</script>";
  }
}

if (isset($_POST['update_status'])) {
  $id = $_POST['id'];
  $status = $_POST['status'];
  $solusi = mysqli_real_escape_string($koneksi, $_POST['solusi']);
  $waktu_update = date('Y-m-d H:i:s');
  mysqli_query($koneksi, "UPDATE pengaduan SET status='$status', solusi='$solusi', tanggal_update='$waktu_update' WHERE id='$id'");
  echo "<script>Swal.fire({toast: true, position: 'top-end', icon: 'success', title: 'Status & Solusi disimpan!', showConfirmButton: false, timer: 1500}).then(() => { window.location='aduan'; });</script>";
}

if (isset($_GET['hapus'])) {
  if ($_SESSION['role'] !== 'admin') {
    echo "<script>Swal.fire('Akses Ditolak!', 'Hanya Admin yang bisa menghapus.', 'error');</script>";
  } else {
    $id = $_GET['hapus'];
    if (mysqli_query($koneksi, "DELETE FROM pengaduan WHERE id='$id'")) {
      echo "<script>Swal.fire({toast: true, position: 'top-end', icon: 'success', title: 'Laporan dihapus!', showConfirmButton: false, timer: 1500}).then(() => { window.location='aduan'; });</script>";
    }
  }
}

// --- FILTER ---
$tgl_awal = $_GET['tgl_awal'] ?? "";
$tgl_akhir = $_GET['tgl_akhir'] ?? "";
$is_filtered = false;
$where_clause = "";
if (isset($_GET['filter']) && !empty($tgl_awal) && !empty($tgl_akhir)) {
  $is_filtered = true;
  $where_clause = "WHERE DATE(p.tanggal_lapor) BETWEEN '$tgl_awal' AND '$tgl_akhir'";
}

$title = "Kelola Pengaduan";
include 'components/navbar.php';
?>

<style>
  /* CSS Tetap Sesuai Permintaan */
  .bg-soft-danger {
    background-color: rgba(220, 53, 69, 0.1);
    color: #dc3545;
    border: 1px solid rgba(220, 53, 69, 0.2);
  }

  .bg-soft-warning {
    background-color: rgba(255, 193, 7, 0.1);
    color: #856404;
    border: 1px solid rgba(255, 193, 7, 0.2);
  }

  .bg-soft-success {
    background-color: rgba(25, 135, 84, 0.1);
    color: #198754;
    border: 1px solid rgba(25, 135, 84, 0.2);
  }

  .print-header,
  .print-solusi {
    display: none;
  }

  @media print {

    .no-print,
    .navbar,
    .btn,
    .modal,
    form,
    .input-group,
    footer {
      display: none !important;
    }

    .print-header {
      display: block !important;
      text-align: center;
      margin-bottom: 20px;
      border-bottom: 2px solid black;
      padding-bottom: 10px;
    }

    .table th,
    .table td {
      border: 1px solid #000 !important;
    }
  }
</style>

<div class="mt-4 container-fluid">
  <div class="print-header">
    <h4 class="text-uppercase fw-bold mb-0">Laporan Rekapitulasi Pengaduan</h4>
    <small>Periode: <?= $is_filtered ? tgl_indo($tgl_awal) . ' s/d ' . tgl_indo($tgl_akhir) : 'Semua Data'; ?></small>
  </div>

  <div class="d-flex justify-content-between align-items-center mb-4 no-print">
    <div>
      <h4 class="fw-bold text-dark mb-0"><i class="bi bi-inbox-fill text-primary me-2"></i> Kelola Pengaduan</h4>
      <p class="text-muted small mb-0 ms-1">Pantau laporan kerusakan dan tindak lanjut.</p>
    </div>
    <button class="btn btn-success btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
      <i class="bi bi-plus-lg"></i> Buat Laporan
    </button>
  </div>

  <div class="card shadow-sm border-0 mb-4 no-print">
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
          <div class="d-flex gap-2">
            <button type="submit" name="filter" class="btn btn-primary btn-sm"><i class="bi bi-filter"></i> Filter</button>
            <a href="aduan" class="btn btn-outline-secondary btn-sm">Reset</a>
            <button type="button" onclick="window.print()" class="btn btn-dark btn-sm ms-auto"><i class="bi bi-printer"></i> Cetak PDF</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <div class="card shadow-sm border-0 mb-5">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover table-striped align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th class="ps-4" style="width: 20%;">Tgl & Pelapor</th>
              <th style="width: 25%;">Masalah & Aset</th>
              <th class="text-center" style="width: 15%;">Status</th>
              <th style="width: 30%;">Tindak Lanjut / Solusi</th>
              <th class="text-center col-aksi no-print" style="width: 10%;">Aksi</th>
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
                $badgeClass = match ($row['status']) {
                  'Pending' => 'bg-soft-danger',
                  'Sedang Diperbaiki' => 'bg-soft-warning',
                  'Selesai' => 'bg-soft-success',
                  default => 'bg-secondary'
                };
                $tampil_aset = !empty($row['nama_barang']) ? $row['nama_barang'] : $row['nama_aset'];
                $tampil_lokasi = !empty($row['lokasi']) ? $row['lokasi'] : $row['lokasi_aset'];

                // Escape JS strings
                $js_pelapor = addslashes($row['nama_pelapor']);
                $js_aset = addslashes($tampil_aset);
                $js_lokasi = addslashes($tampil_lokasi);
                $js_deskripsi = addslashes($row['deskripsi']);
            ?>
                <tr>
                  <td class="ps-4">
                    <div class="fw-bold text-dark"><?= $row['nama_pelapor']; ?></div>
                    <small class="text-muted">
                      <i class="bi bi-clock"></i> <?= date('d/m/Y H:i', strtotime($row['tanggal_lapor'])); ?>
                    </small>
                  </td>
                  <td>
                    <div class="fw-bold text-primary"><?= $tampil_aset; ?></div>
                    <small class="text-muted"><i class="bi bi-geo-alt"></i> <?= $tampil_lokasi; ?></small>
                    <div class="small text-secondary fst-italic mt-1">"<?= $row['deskripsi']; ?>"</div>
                  </td>
                  <td class="text-center">
                    <span class="badge <?= $badgeClass; ?> rounded-pill px-3 py-2 text-uppercase fw-bold" style="font-size: 0.7rem;">
                      <?= $row['status']; ?>
                    </span>
                    <?php if (!empty($row['tanggal_update']) && $row['tanggal_update'] != '0000-00-00 00:00:00'): ?>
                      <div class="small text-muted fst-italic mt-1" style="font-size: 0.65rem;">
                        Update: <?= date('d/m H:i', strtotime($row['tanggal_update'])); ?>
                      </div>
                    <?php endif; ?>
                  </td>
                  <td>
                    <form method="POST" class="form-solusi no-print">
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
                    <div class="btn-group">
                      <button class="btn btn-sm text-warning" data-bs-toggle="modal" data-bs-target="#modalEdit"
                        onclick="isiModalEdit('<?= $row['id']; ?>', '<?= $js_pelapor; ?>', '<?= $js_aset; ?>', '<?= $js_lokasi; ?>', '<?= $js_deskripsi; ?>', '<?= $row['tanggal_lapor']; ?>')">
                        <i class="bi bi-pencil-square"></i>
                      </button>
                      <?php if ($_SESSION['role'] == 'admin'): ?>
                        <a href="javascript:void(0)" onclick="tanya('aduan?hapus=<?= $row['id']; ?>')" class="btn btn-sm text-danger">
                          <i class="bi bi-trash"></i>
                        </a>
                      <?php endif; ?>
                    </div>
                  </td>
                </tr>
            <?php }
            } else {
              echo "<tr><td colspan='5' class='text-center py-5 text-muted'>Tidak ada data.</td></tr>";
            } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Tambah Laporan</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST">
        <div class="modal-body">
          <div class="mb-3"><label class="form-label small fw-bold">Tanggal</label><input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d'); ?>" required></div>
          <div class="mb-3"><label class="form-label small fw-bold">Pelapor</label><input type="text" name="nama" class="form-control" required></div>
          <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label small fw-bold">Aset</label><input type="text" name="nama_aset" class="form-control" required></div>
            <div class="col-md-6 mb-3"><label class="form-label small fw-bold">Lokasi</label><input type="text" name="lokasi_aset" class="form-control" required></div>
          </div>
          <div class="mb-3"><label class="form-label small fw-bold">Deskripsi</label><textarea name="deskripsi" class="form-control" rows="3" required></textarea></div>
        </div>
        <div class="modal-footer"><button type="submit" name="simpan_aduan" class="btn btn-success w-100">Simpan</button></div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-warning">
        <h5 class="modal-title fw-bold">Edit Laporan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST">
        <div class="modal-body">
          <input type="hidden" name="id" id="edit_id">
          <div class="mb-3"><label class="form-label small fw-bold">Waktu Lapor</label><input type="datetime-local" step="1" name="tanggal" id="edit_tanggal" class="form-control" required></div>
          <div class="mb-3"><label class="form-label small fw-bold">Pelapor</label><input type="text" name="nama" id="edit_nama" class="form-control" required></div>
          <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label small fw-bold">Aset</label><input type="text" name="nama_aset" id="edit_nama_aset" class="form-control" required></div>
            <div class="col-md-6 mb-3"><label class="form-label small fw-bold">Lokasi</label><input type="text" name="lokasi_aset" id="edit_lokasi_aset" class="form-control" required></div>
          </div>
          <div class="mb-3"><label class="form-label small fw-bold">Deskripsi</label><textarea name="deskripsi" id="edit_deskripsi" class="form-control" rows="3" required></textarea></div>
        </div>
        <div class="modal-footer"><button type="submit" name="edit_data_aduan" class="btn btn-warning w-100">Update</button></div>
      </form>
    </div>
  </div>
</div>

<?php include 'components/footer.php'; ?>

<script>
  function isiModalEdit(id, nama, aset, lokasi, deskripsi, tanggal) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_nama_aset').value = aset;
    document.getElementById('edit_lokasi_aset').value = lokasi;
    document.getElementById('edit_deskripsi').value = deskripsi;
    document.getElementById('edit_tanggal').value = tanggal.replace(" ", "T");
  }

  function tanya(url) {
    Swal.fire({
      title: 'Hapus data?',
      text: "Data tidak bisa dikembalikan!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      confirmButtonText: 'Ya, Hapus!'
    }).then((result) => {
      if (result.isConfirmed) window.location.href = url;
    })
  }
</script>