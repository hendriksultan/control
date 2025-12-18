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

// --- LOGIKA CRUD (TIDAK BERUBAH) ---
if (isset($_POST['simpan_aset'])) {
  $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
  $lokasi = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
  $jenis = $_POST['jenis'];

  if (!empty($_POST['id_edit'])) {
    $id = $_POST['id_edit'];
    $q = "UPDATE aset SET nama_barang='$nama', lokasi='$lokasi', jenis='$jenis' WHERE id='$id'";
    $pesan_sukses = "Data aset berhasil diperbarui!";
  } else {
    $q = "INSERT INTO aset (nama_barang, lokasi, jenis) VALUES ('$nama', '$lokasi', '$jenis')";
    $pesan_sukses = "Aset baru berhasil ditambahkan!";
  }

  if (mysqli_query($koneksi, $q)) {
    echo "<script>Swal.fire({toast: true, position: 'top-end', icon: 'success', title: '$pesan_sukses', showConfirmButton: false, timer: 1500}).then(() => { window.location = 'asset'; });</script>";
  } else {
    echo "<script>Swal.fire('Gagal', 'Terjadi kesalahan sistem.', 'error');</script>";
  }
}

if (isset($_GET['hapus'])) {
  if ($_SESSION['role'] !== 'admin') {
    echo "<script>Swal.fire('Akses Ditolak!', 'Hanya Admin yang boleh menghapus.', 'error');</script>";
    exit;
  }
  $id = $_GET['hapus'];
  if (mysqli_query($koneksi, "DELETE FROM aset WHERE id='$id'")) {
    echo "<script>Swal.fire({toast: true, position: 'top-end', icon: 'success', title: 'Aset berhasil dihapus!', showConfirmButton: false, timer: 1500}).then(() => { window.location = 'asset'; });</script>";
  }
}

$edit_data = null;
if (isset($_GET['edit'])) {
  $id = $_GET['edit'];
  $sql_edit = mysqli_query($koneksi, "SELECT * FROM aset WHERE id='$id'");
  $edit_data = mysqli_fetch_assoc($sql_edit);
}

if (isset($_POST['buat_jadwal'])) {
  $id_aset = $_POST['id_aset'];
  $tanggal = $_POST['tanggal'];
  if (mysqli_query($koneksi, "INSERT INTO jadwal (id_aset, tanggal_cek, status) VALUES ('$id_aset', '$tanggal', 'Belum Dicek')")) {
    echo "<script>Swal.fire({toast: true, position: 'top-end', icon: 'success', title: 'Jadwal berhasil dibuat!', showConfirmButton: false, timer: 1500}).then(() => { window.location = 'asset'; });</script>";
  }
}
?>

<?php
$title = "Kelola Aset";
include 'components/navbar.php';
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<style>
  .bg-soft-primary {
    background-color: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
    border: 1px solid rgba(13, 110, 253, 0.2);
  }

  .bg-soft-success {
    background-color: rgba(25, 135, 84, 0.1);
    color: #198754;
    border: 1px solid rgba(25, 135, 84, 0.2);
  }

  .bg-soft-info {
    background-color: rgba(13, 202, 240, 0.1);
    color: #0dcaf0;
    border: 1px solid rgba(13, 202, 240, 0.2);
  }

  .bg-soft-warning {
    background-color: rgba(255, 193, 7, 0.1);
    color: #856404;
    border: 1px solid rgba(255, 193, 7, 0.2);
  }
</style>

<div class="mt-4 container-fluid">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="fw-bold text-dark mb-0"><i class="bi bi-box-seam-fill text-primary me-2"></i> Manajemen Aset</h4>
      <p class="text-muted small mb-0 ms-1">Kelola inventaris dan jadwalkan pengecekan.</p>
    </div>
  </div>

  <div class="row g-4 mb-5">
    <div class="col-lg-6">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-header bg-white pt-3 pb-2 border-bottom-0">
          <h5 class="fw-bold text-primary mb-0">
            <i class="bi bi-pencil-square me-1"></i> <?= $edit_data ? 'Edit Data Aset' : 'Input Aset Baru'; ?>
          </h5>
        </div>
        <div class="card-body">
          <form method="POST">
            <input type="hidden" name="id_edit" value="<?= $edit_data['id'] ?? ''; ?>">
            <div class="mb-3">
              <label class="form-label text-muted small fw-bold">Nama Barang</label>
              <input type="text" name="nama" class="form-control" placeholder="Contoh: Laptop Guru 01" value="<?= $edit_data['nama_barang'] ?? ''; ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label text-muted small fw-bold">Lokasi Penempatan</label>
              <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Lab Komputer 1" value="<?= $edit_data['lokasi'] ?? ''; ?>" required>
            </div>
            <div class="mb-4">
              <label class="form-label text-muted small fw-bold">Jenis / Kategori</label>
              <select name="jenis" class="form-select">
                <?php
                $opts = ['Komputer/Laptop', 'Jaringan (Router/Switch)', 'Printer/Scanner', 'Elektronik Lain'];
                foreach ($opts as $o) {
                  $selected = ($edit_data && $edit_data['jenis'] == $o) ? 'selected' : '';
                  echo "<option $selected>$o</option>";
                }
                ?>
              </select>
            </div>
            <div class="d-grid gap-2">
              <button type="submit" name="simpan_aset" class="btn btn-primary fw-bold">
                <i class="bi bi-save me-1"></i> <?= $edit_data ? 'Simpan Perubahan' : 'Simpan Aset'; ?>
              </button>
              <?php if ($edit_data): ?>
                <a href="asset" class="btn btn-light border text-secondary">Batal Edit</a>
              <?php endif; ?>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-header bg-white pt-3 pb-2 border-bottom-0">
          <h5 class="fw-bold text-success mb-0">
            <i class="bi bi-calendar-plus me-1"></i> Jadwalkan Kontrol
          </h5>
        </div>
        <div class="card-body">
          <form method="POST">
            <div class="mb-3">
              <label class="form-label text-muted small fw-bold">Pilih Aset</label>
              <select name="id_aset" class="form-select" required>
                <option value="" disabled selected>-- Cari Aset --</option>
                <?php
                $aset = mysqli_query($koneksi, "SELECT * FROM aset ORDER BY nama_barang ASC");
                while ($a = mysqli_fetch_assoc($aset)) {
                  echo "<option value='" . $a['id'] . "'>" . $a['nama_barang'] . " (" . $a['lokasi'] . ")</option>";
                }
                ?>
              </select>
            </div>
            <div class="mb-4">
              <label class="form-label text-muted small fw-bold">Rencana Tanggal Cek</label>
              <div class="input-group">
                <span class="input-group-text bg-white text-secondary"><i class="bi bi-calendar-event"></i></span>
                <input type="text" name="tanggal" id="datepicker" class="form-control" placeholder="Pilih Tanggal..." required>
              </div>
            </div>
            <div class="d-grid">
              <button type="submit" name="buat_jadwal" class="btn btn-success fw-bold">
                <i class="bi bi-calendar-check me-1"></i> Simpan Jadwal
              </button>
            </div>
          </form>
          <div class="alert alert-light border mt-4 mb-0 small text-muted d-flex align-items-center">
            <i class="bi bi-info-circle-fill text-info fs-5 me-2"></i>
            <div>Jadwal baru akan berstatus <b>"Belum Dicek"</b>.</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="card shadow-sm border-0 mb-5">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
      <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-table me-2"></i>Daftar Inventaris</h5>
      <span class="badge bg-secondary rounded-pill px-3">
        Total: <?php echo mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM aset")); ?>
      </span>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover table-striped align-middle mb-0 text-nowrap">
          <thead class="table-light">
            <tr>
              <th class="ps-4 py-3" style="width: 30%;">Nama Barang</th>
              <th class="py-3" style="width: 25%;">Lokasi</th>
              <th class="py-3" style="width: 25%;">Jenis</th>
              <th class="text-center py-3" style="width: 20%;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $list = mysqli_query($koneksi, "SELECT * FROM aset ORDER BY id DESC");
            if (mysqli_num_rows($list) > 0) {
              while ($data = mysqli_fetch_assoc($list)) {
                $badgeJenis = 'bg-soft-info';
                if (strpos($data['jenis'], 'Jaringan') !== false) $badgeJenis = 'bg-soft-warning';
                if (strpos($data['jenis'], 'Printer') !== false) $badgeJenis = 'bg-soft-success';
            ?>
                <tr>
                  <td class="ps-4">
                    <div class="fw-bold text-dark"><?= $data['nama_barang']; ?></div>
                  </td>
                  <td>
                    <small class="text-muted"><i class="bi bi-geo-alt me-1"></i> <?= $data['lokasi']; ?></small>
                  </td>
                  <td>
                    <span class="badge <?= $badgeJenis; ?> rounded-pill px-3 fw-normal text-uppercase" style="font-size: 0.75rem;">
                      <?= $data['jenis']; ?>
                    </span>
                  </td>
                  <td class="text-center">
                    <a href="asset?edit=<?= $data['id']; ?>" class="btn btn-primary btn-sm me-1" title="Edit">
                      <i class="bi bi-pencil-square"></i>
                    </a>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                      <a href="javascript:void(0)" onclick="tanya('asset?hapus=<?= $data['id']; ?>')" class="btn btn-danger btn-sm" title="Hapus">
                        <i class="bi bi-trash"></i>
                      </a>
                    <?php endif; ?>
                  </td>
                </tr>
            <?php
              }
            } else {
              echo "<tr><td colspan='4' class='text-center py-5 text-muted'>Belum ada data aset.</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include 'components/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://npmcdn.com/flatpickr/dist/l10n/id.js"></script>

<script>
  flatpickr("#datepicker", {
    dateFormat: "Y-m-d",
    altInput: true,
    altFormat: "j F Y",
    locale: "id",
    minDate: "today",
    allowInput: true
  });

  function tanya(url) {
    Swal.fire({
      title: 'Hapus Aset Ini?',
      text: "Data yang dihapus tidak bisa dikembalikan!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      confirmButtonText: 'Ya, Hapus!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) window.location.href = url;
    })
  }
</script>