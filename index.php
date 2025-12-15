<?php
// 1. Ubah path koneksi ke folder config
include 'config/koneksi.php';

// Cek Login
if (!isset($_SESSION['login'])) {
  // 2. Hapus ekstensi .php pada redirect
  header("Location: login");
  exit;
}

// Logika Update Status (Tidak ada perubahan, tetap sama)
if (isset($_POST['update_status'])) {
  $id_jadwal = $_POST['id'];
  $status_baru = $_POST['status'];
  $catatan = $_POST['catatan'];

  $query = "UPDATE jadwal SET status='$status_baru', catatan='$catatan' WHERE id='$id_jadwal'";
  mysqli_query($koneksi, $query);
}
?>

<?php
// 3. Set Judul dan Panggil Komponen Header
$title = "Jadwal Kontrol Aset";
include 'components/header.php';

// 4. Panggil Komponen Navbar
include 'components/navbar.php';
?>

<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3>📅 Dashboard Pengecekan</h3>
    <a href="asset" class="btn btn-sm btn-success">+ Jadwal Baru</a>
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

<?php
// 6. Panggil Komponen Footer (Script & Penutup Body)
include 'components/footer.php';
?>