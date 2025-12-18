<?php
// Ambil data user (Logika tetap sama)
if (isset($_SESSION['user_id'])) {
  $id_nav = $_SESSION['user_id'];
  $q_nav  = mysqli_query($koneksi, "SELECT nama_lengkap, foto, username FROM users WHERE id='$id_nav'");
  $d_nav  = mysqli_fetch_assoc($q_nav);

  $foto_path = 'assets/img/profil/' . $d_nav['foto'];
  if (file_exists($foto_path) && !empty($d_nav['foto'])) {
    $foto_profil = $foto_path;
  } else {
    $foto_profil = "https://ui-avatars.com/api/?name=" . urlencode($d_nav['username']) . "&background=random&color=fff";
  }
  $nama_tampil = !empty($d_nav['nama_lengkap']) ? $d_nav['nama_lengkap'] : $d_nav['username'];
} else {
  $foto_profil = "";
  $nama_tampil = "Tamu";
}

// LOGIKA HITUNG NOTIFIKASI PENGADUAN
$jml_aduan = 0;
$q_aduan = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pengaduan WHERE status = 'Pending'");
if ($q_aduan) {
  $d_aduan = mysqli_fetch_assoc($q_aduan);
  $jml_aduan = $d_aduan['total'];
}

$page = basename($_SERVER['PHP_SELF']);
?>

<div class="d-flex" id="wrapper">

  <div class="border-end" id="sidebar-wrapper">

    <div class="sidebar-heading">
      <?php if (!empty($app_logo)): ?>
        <img src="<?= $app_logo; ?>" alt="Logo" style="height: 30px;">
      <?php else: ?>
        <i class="bi bi-building-gear text-primary"></i>
      <?php endif; ?>

      <div style="line-height: 1.2;">
        <div class="small"><?= isset($app_name) ? $app_name : 'Sistem Aset'; ?></div>
      </div>
    </div>

    <div class="list-group list-group-flush">

      <a href="./" class="list-group-item list-group-item-action <?= ($page == 'index.php') ? 'active' : ''; ?>">
        <i class="bi bi-speedometer2"></i> Dashboard
      </a>

      <a href="jadwal" class="list-group-item list-group-item-action <?= ($page == 'jadwal.php') ? 'active' : ''; ?>">
        <i class="bi bi-calendar-event"></i> Jadwal Kontrol
      </a>

      <a href="asset" class="list-group-item list-group-item-action <?= ($page == 'asset.php') ? 'active' : ''; ?>">
        <i class="bi bi-box-seam"></i> Kelola Aset
      </a>

      <a href="aduan" class="list-group-item list-group-item-action <?= ($page == 'aduan.php') ? 'active' : ''; ?> d-flex justify-content-between align-items-center">
        <span><i class="bi bi-exclamation-circle"></i> Pengaduan</span>

        <?php if ($jml_aduan > 0): ?>
          <span class="badge bg-danger rounded-pill shadow-sm" style="font-size: 0.7rem;">
            <?= $jml_aduan; ?>
          </span>
        <?php endif; ?>
      </a>

      <a href="laporan" class="list-group-item list-group-item-action <?= ($page == 'laporan.php') ? 'active' : ''; ?>">
        <i class="bi bi-file-earmark-pdf"></i> Laporan
      </a>

      <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
        <div class="sidebar-category">Admin Area</div>

        <a href="users" class="list-group-item list-group-item-action <?= ($page == 'users.php') ? 'active' : ''; ?>">
          <i class="bi bi-people"></i> Manajemen User
        </a>
      <?php endif; ?>

      <a href="logout" class="list-group-item list-group-item-action menu-logout">
        <i class="bi bi-power"></i> Logout
      </a>
    </div>
  </div>

  <div id="page-content-wrapper">

    <nav class="navbar navbar-expand navbar-light navbar-dashboard border-bottom px-3 mb-4">
      <div class="container-fluid">

        <button class="btn btn-light border" id="sidebarToggle">
          <i class="bi bi-list fs-5"></i>
        </button>

        <ul class="navbar-nav ms-auto align-items-center">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <div class="text-end me-2 d-none d-lg-block" style="line-height: 1.2;">
                <span class="d-block small fw-bold text-dark"><?= $nama_tampil; ?></span>
                <span class="d-block text-muted" style="font-size: 10px;"><?= isset($_SESSION['role']) ? ucfirst($_SESSION['role']) : 'User'; ?></span>
              </div>
              <img src="<?= $foto_profil; ?>" class="rounded-circle border shadow-sm" style="width: 40px; height: 40px; object-fit: cover;">
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 animate slideIn" aria-labelledby="navbarDropdown">
              <li class="d-md-none px-3 py-2 border-bottom mb-2 bg-light">
                <span class="fw-bold d-block text-dark"><?= substr($nama_tampil, 0, 15); ?></span>
                <small class="text-muted"><?= ucfirst($_SESSION['role']); ?></small>
              </li>

              <li><a class="dropdown-item" href="profil"><i class="bi bi-person me-2"></i> Edit Profil</a></li>
              <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                <li><a class="dropdown-item" href="pengaturan"><i class="bi bi-gear me-2"></i> Setting App</a></li>
              <?php endif; ?>
              <li>
                <hr class="dropdown-divider">
              </li>
              <li><a class="dropdown-item text-danger" href="logout"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </nav>

    <div class="container-fluid px-4">