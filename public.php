<?php
// Hubungkan ke database
include 'config/koneksi.php';
?>

<?php
$title = "Monitor Status Aset";
include 'components/header.php';
$sembunyikan_copyright = true;
?>

<style>
  /* Background halaman abu-abu sangat muda agar mata nyaman */
  body {
    background-color: #f8f9fa !important;
    font-family: 'Inter', sans-serif;
    color: #212529;
  }

  /* Navbar Gradient - Tetap dipertahankan sebagai identitas header */
  .navbar-custom {
    background: linear-gradient(90deg, #1e3c72 0%, #2a5298 100%);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
  }

  /* --- STYLE TABEL PROFESIONAL --- */
  .card-table {
    border: 1px solid #e9ecef;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    border-radius: 8px;
  }

  .table {
    margin-bottom: 0;
    /* Hapus margin bawah default */
  }

  /* Header Tabel: Abu-abu muda, Teks tebal & kapital kecil */
  .table thead th {
    background-color: #f9fafb;
    color: #6c757d;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 2px solid #eaecf0;
    padding: 1rem 1.5rem;
  }

  /* Isi Tabel */
  .table tbody td {
    padding: 1rem 1.5rem;
    vertical-align: middle;
    border-bottom: 1px solid #eaecf0;
    font-size: 0.9rem;
    color: #344054;
  }

  /* Efek Hover Baris */
  .table tbody tr:hover {
    background-color: #f8f9fa;
  }

  /* --- INDIKATOR STATUS (DOT STYLE) --- */
  /* Ini membuat tampilan status lebih bersih/profesional dibanding tombol */
  .status-wrapper {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-weight: 500;
    font-size: 0.85rem;
    padding: 4px 10px;
    border-radius: 16px;
  }

  .status-dot {
    height: 8px;
    width: 8px;
    border-radius: 50%;
    display: inline-block;
  }

  /* Variasi Warna Status (Soft) */
  .status-selesai {
    background-color: #ecfdf3;
    color: #027a48;
  }

  .dot-selesai {
    background-color: #12b76a;
  }

  .status-rusak {
    background-color: #fef3f2;
    color: #b42318;
  }

  .dot-rusak {
    background-color: #f04438;
  }

  .status-proses {
    background-color: #eff8ff;
    color: #175cd3;
  }

  .dot-proses {
    background-color: #2e90fa;
  }

  .status-pending {
    background-color: #f2f4f7;
    color: #344054;
  }

  .dot-pending {
    background-color: #667085;
  }

  /* Typography Helper */
  .text-primary-dark {
    color: #101828;
    font-weight: 600;
  }

  .text-secondary-light {
    color: #667085;
    font-size: 0.85rem;
  }
</style>

<nav class="navbar navbar-dark navbar-custom sticky-top">
  <div class="container">
    <span class="navbar-brand mb-0 h1 fw-bold" style="letter-spacing: 0.5px;">
      <i class="bi bi-activity me-2"></i> MONITOR ASET
    </span>
    <a href="login" class="btn btn-light btn-sm fw-bold text-primary shadow-sm">
      <i class="bi bi-shield-lock me-1"></i> Login
    </a>
  </div>
</nav>

<div class="container mt-5">

  <div class="d-flex justify-content-between align-items-end mb-3">
    <div>
      <h4 class="fw-bold text-dark mb-1" style="color: #101828;">Data Pengecekan Aset</h4>
      <p class="text-secondary-light mb-0">
        Rekapitulasi data monitoring 30 hari terakhir.
      </p>
    </div>
    <div class="text-end">
      <span class="badge bg-white text-secondary border shadow-sm fw-normal">
        <i class="bi bi-clock me-1"></i> <span id="clock">--:--:--</span>
      </span>
    </div>
  </div>

  <div class="card card-table bg-white overflow-hidden mb-5">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th width="20%">Waktu Pengecekan</th>
            <th width="25%">Detail Aset</th>
            <th width="20%">Lokasi</th>
            <th width="15%">Status</th>
            <th width="20%">Keterangan</th>
          </tr>
        </thead>
        <tbody>
          <?php
          // Query Data 30 Hari
          $sql = "SELECT jadwal.*, aset.nama_barang, aset.lokasi 
                  FROM jadwal 
                  JOIN aset ON jadwal.id_aset = aset.id 
                  WHERE jadwal.tanggal_cek >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                  ORDER BY jadwal.tanggal_cek DESC, jadwal.id DESC";

          $result = mysqli_query($koneksi, $sql);

          if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {

              // Tentukan Style Status (Dot & Background)
              // Menggunakan match expression PHP 8
              $style = match ($row['status']) {
                'Selesai' => ['class' => 'status-selesai', 'dot' => 'dot-selesai', 'label' => 'Selesai'],
                'Perlu Perbaikan' => ['class' => 'status-rusak', 'dot' => 'dot-rusak', 'label' => 'Perlu Perbaikan'],
                'Sedang Dicek' => ['class' => 'status-proses', 'dot' => 'dot-proses', 'label' => 'Sedang Dicek'],
                default => ['class' => 'status-pending', 'dot' => 'dot-pending', 'label' => 'Pending']
              };
          ?>
              <tr>
                <td>
                  <div class="text-primary-dark"><?= tgl_indo($row['tanggal_cek']); ?></div>
                </td>

                <td>
                  <div class="text-primary-dark"><?= $row['nama_barang']; ?></div>
                  <div class="text-secondary-light" style="font-size: 0.75rem;">ID: #<?= $row['id_aset']; ?></div>
                </td>

                <td>
                  <span class="text-secondary-light">
                    <i class="bi bi-geo-alt me-1"></i> <?= $row['lokasi']; ?>
                  </span>
                </td>

                <td>
                  <div class="status-wrapper <?= $style['class']; ?>">
                    <span class="status-dot <?= $style['dot']; ?>"></span>
                    <?= $style['label']; ?>
                  </div>
                </td>

                <td>
                  <?php if (empty($row['catatan'])): ?>
                    <span class="text-muted small">-</span>
                  <?php else: ?>
                    <span class="text-dark small fst-italic">
                      <?= $row['catatan']; ?>
                    </span>
                  <?php endif; ?>
                </td>
              </tr>
          <?php
            }
          } else {
            // Tampilan Kosong yang Rapi
            echo '<tr><td colspan="5" class="text-center py-5 text-muted">
                    <i class="bi bi-folder2-open fs-1 d-block mb-2 text-secondary-light"></i>
                    Belum ada data tersedia dalam periode ini.
                  </td></tr>';
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="text-center mt-4 mb-5 border-top pt-4">
    <p class="text-secondary-light small mb-0">
      &copy; <?= date('Y'); ?> Sistem Informasi Manajemen Aset Sekolah. All rights reserved.
    </p>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
  function updateClock() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('id-ID', {
      hour: '2-digit',
      minute: '2-digit',
      second: '2-digit'
    });
    document.getElementById('clock').innerText = timeString + " WIB";
  }

  setInterval(updateClock, 1000);
  updateClock();

  // Auto Refresh 30 Detik
  setTimeout(function() {
    window.location.reload();
  }, 30000);
</script>

</body>

</html>