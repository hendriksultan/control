<?php
include 'config/koneksi.php';

// Cek Login
if (!isset($_SESSION['login'])) {
  header("Location: login");
  exit;
}
?>

<?php
$title = "Dashboard";
include 'components/header.php';
include 'components/navbar.php';
?>

<style>
  /* --- CSS BARU UNTUK CARD DASHBOARD --- */
  .card-stat {
    border: none;
    border-radius: 15px;
    /* Sudut lebih membulat */
    position: relative;
    overflow: hidden;
    /* Agar ikon background tidak keluar card */
    transition: transform 0.3s ease;
    color: white;
  }

  .card-stat:hover {
    transform: translateY(-5px);
    /* Efek melayang saat dihover */
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15) !important;
  }

  /* Warna Gradasi Modern */
  .bg-gradient-blue {
    background: linear-gradient(45deg, #4e54c8, #8f94fb);
  }

  .bg-gradient-purple {
    background: linear-gradient(45deg, #6a11cb, #2575fc);
  }

  .bg-gradient-orange {
    background: linear-gradient(45deg, #ff9966, #ff5e62);
  }

  .bg-gradient-green {
    background: linear-gradient(45deg, #11998e, #38ef7d);
  }

  /* Ikon Besar di Background */
  .card-icon-bg {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 4rem;
    opacity: 0.2;
    /* Transparan */
    color: white;
  }

  .stat-label {
    font-size: 0.85rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    opacity: 0.9;
  }

  .stat-value {
    font-size: 2.5rem;
    font-weight: 700;
  }
</style>

<div class="mt-4 container-fluid">

  <div class="d-flex align-items-center mb-4">
    <div>
      <h4 class="fw-bold mb-0 text-dark">Dashboard Overview</h4>
      <p class="text-muted small mb-0">Ringkasan data aset dan status pemeliharaan.</p>
    </div>
  </div>

  <div class="row g-4 mb-5">

    <div class="col-md-6 col-lg-3">
      <div class="card card-stat bg-gradient-purple h-100 shadow-sm">
        <div class="card-body position-relative">
          <div class="stat-label">Total Aset</div>
          <div class="stat-value">
            <?= mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM aset")); ?>
          </div>
          <i class="bi bi-box-seam card-icon-bg"></i>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-3">
      <div class="card card-stat bg-gradient-blue h-100 shadow-sm">
        <div class="card-body position-relative">
          <div class="stat-label">Total Jadwal</div>
          <div class="stat-value">
            <?= mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM jadwal")); ?>
          </div>
          <i class="bi bi-calendar-event card-icon-bg"></i>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-3">
      <div class="card card-stat bg-gradient-orange h-100 shadow-sm">
        <div class="card-body position-relative">
          <div class="stat-label">Perlu Perbaikan</div>
          <div class="stat-value">
            <?= mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM jadwal WHERE status='Perlu Perbaikan'")); ?>
          </div>
          <i class="bi bi-exclamation-triangle card-icon-bg"></i>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-3">
      <div class="card card-stat bg-gradient-green h-100 shadow-sm">
        <div class="card-body position-relative">
          <div class="stat-label">Selesai (Aman)</div>
          <div class="stat-value">
            <?= mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM jadwal WHERE status='Selesai'")); ?>
          </div>
          <i class="bi bi-check-circle card-icon-bg"></i>
        </div>
      </div>
    </div>

  </div>

  <div class="card border-0 shadow-sm rounded-4 bg-white">
    <div class="card-body p-4 d-flex align-items-center">
      <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3 text-primary">
        <i class="bi bi-info-circle-fill fs-4"></i>
      </div>
      <div>
        <h5 class="fw-bold text-dark mb-1">Selamat Datang, Admin!</h5>
        <p class="text-muted mb-0 small">
          Anda berada di halaman Dashboard. Untuk melihat detail jadwal dan melakukan update status pengecekan, silakan buka menu
          <a href="jadwal" class="text-decoration-none fw-bold text-primary">Jadwal Kontrol</a>.
        </p>
      </div>
    </div>
  </div>

</div>
<br><br>
<?php
include 'components/footer.php';
?>