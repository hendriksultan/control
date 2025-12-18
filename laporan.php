<?php
include 'config/koneksi.php';
include 'components/header.php';

// Cek Login
if (!isset($_SESSION['login'])) {
  header("Location: login");
  exit;
}

// --- LOGIKA FILTER ---
$tgl_awal = "";
$tgl_akhir = "";

if (isset($_GET['filter']) && !empty($_GET['tgl_awal']) && !empty($_GET['tgl_akhir'])) {
  $tgl_awal = $_GET['tgl_awal'];
  $tgl_akhir = $_GET['tgl_akhir'];

  $sql = "SELECT jadwal.*, aset.nama_barang, aset.lokasi 
            FROM jadwal 
            JOIN aset ON jadwal.id_aset = aset.id 
            WHERE jadwal.tanggal_cek BETWEEN '$tgl_awal' AND '$tgl_akhir'
            ORDER BY jadwal.tanggal_cek ASC, aset.nama_barang ASC";
} else {
  $sql = "SELECT jadwal.*, aset.nama_barang, aset.lokasi 
            FROM jadwal 
            JOIN aset ON jadwal.id_aset = aset.id 
            ORDER BY jadwal.tanggal_cek DESC";
}
?>

<?php
$title = "Laporan Aset Sekolah";
include 'components/navbar.php';
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<style>
  .flatpickr-input {
    background-color: white !important;
    cursor: pointer;
  }

  /* --- CSS KHUSUS CETAK (PRINT) --- */
  @media print {
    @page {
      size: auto;
      margin: 10mm;
    }

    /* Margin kertas */

    /* Sembunyikan elemen navigasi saat print */
    .no-print,
    .navbar,
    .btn,
    form,
    #sidebar-wrapper,
    footer {
      display: none !important;
    }

    /* Reset Layout agar full width di kertas */
    body,
    #page-content-wrapper,
    .container-fluid,
    .card,
    .card-body {
      width: 100% !important;
      margin: 0 !important;
      padding: 0 !important;
      background-color: white !important;
      border: none !important;
      box-shadow: none !important;
    }

    /* Tabel Hitam Putih untuk Print */
    .table-responsive {
      overflow: visible !important;
      display: block !important;
    }

    .table {
      width: 100% !important;
      border-collapse: collapse !important;
      font-size: 11pt;
      color: #000 !important;
    }

    .table th,
    .table td {
      border: 1px solid #000 !important;
      padding: 6px !important;
    }

    thead {
      display: table-header-group;
    }

    tr {
      page-break-inside: avoid;
    }

    /* Header Laporan Khusus Print */
    .header-laporan {
      margin-bottom: 20px;
      border-bottom: 2px solid #000;
      padding-bottom: 10px;
    }
  }
</style>

<div class="mt-4 container-fluid">

  <div class="text-center mb-4 header-laporan">
    <h4 class="fw-bold text-uppercase mb-1">Laporan Kontrol Aset Teknologi</h4>
    <h5 class="fw-normal mb-1">SD Muhammad Al-Unaizy</h5>

    <?php if (!empty($tgl_awal) && !empty($tgl_akhir)): ?>
      <p class="mb-0">Periode: <b><?= tgl_indo($tgl_awal); ?></b> s/d <b><?= tgl_indo($tgl_akhir); ?></b></p>
    <?php else: ?>
      <p class="mb-0">Periode: <b>Semua Riwayat Data</b></p>
    <?php endif; ?>

    <p class="text-muted small fst-italic mb-0 no-print">Dicetak pada: <?= tgl_indo(date('Y-m-d')); ?> Pukul <?= date('H:i'); ?> WIB</p>
  </div>

  <div class="card shadow-sm mb-4 no-print border-0">
    <div class="card-body bg-white rounded py-3">
      <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-3">
          <label class="form-label small fw-bold text-secondary">Dari Tanggal</label>
          <div class="input-group input-group-sm">
            <span class="input-group-text bg-white text-primary border-end-0"><i class="bi bi-calendar-event"></i></span>
            <input type="text" name="tgl_awal" class="form-control datepicker border-start-0 ps-0" placeholder="Pilih Tanggal..." value="<?= $tgl_awal; ?>" required>
          </div>
        </div>
        <div class="col-md-3">
          <label class="form-label small fw-bold text-secondary">Sampai Tanggal</label>
          <div class="input-group input-group-sm">
            <span class="input-group-text bg-white text-primary border-end-0"><i class="bi bi-calendar-check"></i></span>
            <input type="text" name="tgl_akhir" class="form-control datepicker border-start-0 ps-0" placeholder="Pilih Tanggal..." value="<?= $tgl_akhir; ?>" required>
          </div>
        </div>

        <div class="col-md-6 d-flex gap-2 flex-wrap">
          <button type="submit" name="filter" class="btn btn-primary btn-sm px-3"> <i class="bi bi-filter"></i> Tampilkan </button>

          <a href="laporan" class="btn btn-outline-secondary btn-sm">Reset</a>

          <button type="button" onclick="window.print()" class="btn btn-dark btn-sm ms-auto"><i class="bi bi-printer"></i> Cetak PDF</button>
        </div>
      </form>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table table-bordered border-dark align-middle w-100">
      <thead class="table-light text-center border-dark" style="background-color: #f8f9fa !important;">
        <tr>
          <th width="5%">No</th>
          <th width="15%">Tanggal Cek</th>
          <th>Nama Aset</th>
          <th>Lokasi</th>
          <th width="15%">Status</th>
          <th>Catatan / Keterangan</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $result = mysqli_query($koneksi, $sql);
        $no = 1;
        if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
            $status = $row['status'];
            // Styling status sederhana untuk layar (bukan print)
            $badgeClass = match ($status) {
              'Selesai' => 'text-success',
              'Perlu Perbaikan' => 'text-danger',
              'Sedang Dicek' => 'text-info',
              default => 'text-dark'
            };
        ?>
            <tr>
              <td class="text-center"><?= $no++; ?></td>
              <td class="text-center"><?= tgl_indo($row['tanggal_cek']); ?></td>
              <td class="fw-bold"><?= $row['nama_barang']; ?></td>
              <td><?= $row['lokasi']; ?></td>
              <td class="text-center fw-bold <?= $badgeClass; ?>">
                <?= $status; ?>
              </td>
              <td class="text-wrap" style="min-width: 200px;">
                <?= empty($row['catatan']) ? '-' : $row['catatan']; ?>
              </td>
            </tr>
        <?php
          }
        } else {
          echo "<tr><td colspan='6' class='text-center py-4 text-muted fst-italic'>Tidak ada data pada periode ini.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>

  <div class="mt-5 d-flex justify-content-end" style="page-break-inside: avoid;">
    <div class="text-center" style="width: 250px;">
      <p class="mb-5">Mengetahui,<br>Kasie IT</p> <br>
      <p class="fw-bold text-decoration-underline mb-0">_______________________</p>
    </div>
  </div>
</div>

<?php
// Opsi: Sembunyikan footer copyright saat di halaman laporan agar print bersih
$sembunyikan_copyright = true;
include 'components/footer.php';
?>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://npmcdn.com/flatpickr/dist/l10n/id.js"></script>

<script>
  flatpickr(".datepicker", {
    dateFormat: "Y-m-d",
    altInput: true,
    altFormat: "j F Y",
    locale: "id",
    allowInput: true
  });
</script>