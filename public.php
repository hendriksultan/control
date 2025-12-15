<?php
// Hubungkan ke database (Path disesuaikan)
include 'config/koneksi.php';
// CATATAN: Tidak ada session_start() atau cek login di sini karena ini halaman publik
?>

<?php
// 1. Set Judul & Panggil Header
$title = "Monitor Status Aset";
include 'components/header.php';
?>

<style>
  /* Timpa background bawaan header.php */
  body {
    background-color: #f0f2f5 !important;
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

<nav class="navbar navbar-dark bg-dark shadow-sm">
  <div class="container">
    <span class="navbar-brand mb-0 h1">
      <i class="bi bi-display"></i> Monitor Status Aset
    </span>
    <a href="login" class="btn btn-outline-light btn-sm">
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

<?php
// 4. Panggil Footer
include 'components/footer.php';
?>

<script>
  function updateClock() {
    const now = new Date();
    document.getElementById('clock').innerText = now.toLocaleTimeString('id-ID');
  }

  // Jalankan jam setiap detik
  setInterval(updateClock, 1000);
  updateClock();

  // Auto Refresh Halaman setiap 30 detik (30000 ms)
  setTimeout(function() {
    window.location.reload();
  }, 30000);
</script>