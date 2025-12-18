<?php
include 'config/koneksi.php';
include 'components/header.php';

// Load SweetAlert (Wajib ada di header/awal)
echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';

// Cek Login
if (!isset($_SESSION['login'])) {
  header("Location: login");
  exit;
}

// 1. LOGIKA UPDATE STATUS
if (isset($_POST['update_status'])) {
  $id_jadwal = $_POST['id'];
  $status_baru = $_POST['status'];
  $catatan = $_POST['catatan'];

  $query = "UPDATE jadwal SET status='$status_baru', catatan='$catatan' WHERE id='$id_jadwal'";
  mysqli_query($koneksi, $query);

  // Ganti redirect biasa dengan SweetAlert agar lebih halus
  echo "<script>
      Swal.fire({
          toast: true,
          position: 'top-end',
          icon: 'success',
          title: 'Status diperbarui!',
          showConfirmButton: false,
          timer: 1500
      }).then(() => { window.location='jadwal'; });
  </script>";
}

// 2. LOGIKA HAPUS JADWAL (HANYA ADMIN)
if (isset($_GET['hapus'])) {
  if ($_SESSION['role'] !== 'admin') {
    echo "<script>Swal.fire('Akses Ditolak!', 'Hanya Admin yang boleh menghapus.', 'error');</script>";
    exit;
  }

  $id_hapus = $_GET['hapus'];
  if (mysqli_query($koneksi, "DELETE FROM jadwal WHERE id='$id_hapus'")) {
    echo "<script>
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: 'Jadwal dihapus!',
            showConfirmButton: false,
            timer: 1500
        }).then(() => { window.location='jadwal'; });
    </script>";
  }
}
?>

<?php
$title = "Kelola Jadwal Kontrol";
include 'components/navbar.php';
?>

<div class="mt-4 container-fluid">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold"><i class="bi bi-calendar-check text-primary me-2"></i> Jadwal Pengecekan</h4>
    <a href="asset" class="btn btn-sm btn-success shadow-sm"><i class="bi bi-plus-lg"></i> Jadwal Baru</a>
  </div>

  <div class="card shadow-sm border-0 mb-5">
    <div class="card-header bg-white py-3">
      <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-table me-2"></i> Data Jadwal Terkini</h5>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover table-striped align-middle mb-0 text-nowrap">
          <thead class="table-light text-center">
            <tr>
              <th style="width: 15%">Tanggal</th>
              <th style="width: 20%">Aset & Lokasi</th>
              <th style="width: 10%">Status</th>
              <th style="width: 40%">Aksi & Update Laporan</th>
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
              echo "<tr><td colspan='4' class='text-center py-5 text-muted'>Belum ada jadwal pengecekan.</td></tr>";
            }

            while ($row = mysqli_fetch_assoc($result)) {
              $warna_status = match ($row['status']) {
                'Selesai' => 'bg-success',
                'Perlu Perbaikan' => 'bg-danger',
                'Sedang Dicek' => 'bg-info text-dark',
                default => 'bg-secondary'
              };
            ?>
              <tr>
                <td class="text-center">
                  <strong><?= hari_indo($row['tanggal_cek']); ?></strong>
                </td>
                <td>
                  <div class="fw-bold text-wrap" style="max-width: 200px;"><?= $row['nama_barang']; ?></div>
                  <small class="text-muted"><i class="bi bi-geo-alt"></i> <?= $row['lokasi']; ?></small>
                </td>
                <td class="text-center">
                  <span class="badge <?= $warna_status; ?> rounded-pill px-3"><?= $row['status']; ?></span>
                </td>
                <td>
                  <div class="d-flex gap-2">
                    <form method="POST" class="d-flex gap-2 flex-grow-1">
                      <input type="hidden" name="id" value="<?= $row['id']; ?>">

                      <input type="text" name="catatan" class="form-control form-control-sm"
                        placeholder="Catatan..." value="<?= $row['catatan']; ?>" style="min-width: 140px;">

                      <select name="status" class="form-select form-select-sm" style="width: 130px;">
                        <option value="Belum Dicek" <?= $row['status'] == 'Belum Dicek' ? 'selected' : ''; ?>>Pending</option>
                        <option value="Sedang Dicek" <?= $row['status'] == 'Sedang Dicek' ? 'selected' : ''; ?>>Proses</option>
                        <option value="Selesai" <?= $row['status'] == 'Selesai' ? 'selected' : ''; ?>>Aman</option>
                        <option value="Perlu Perbaikan" <?= $row['status'] == 'Perlu Perbaikan' ? 'selected' : ''; ?>>Rusak</option>
                      </select>

                      <button type="submit" name="update_status" class="btn btn-primary btn-sm" title="Simpan">
                        <i class="bi bi-save"></i>
                      </button>
                    </form>

                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                      <a href="javascript:void(0)"
                        onclick="tanya('jadwal?hapus=<?= $row['id']; ?>')"
                        class="btn btn-danger btn-sm"
                        title="Hapus">
                        <i class="bi bi-trash"></i>
                      </a>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include 'components/footer.php'; ?>

<script>
  function tanya(url) {
    Swal.fire({
      title: 'Yakin hapus?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      confirmButtonText: 'Ya',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = url;
      }
    })
  }
</script>