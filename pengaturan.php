<?php
include 'config/koneksi.php';

// Cek Login & Role Admin
if (!isset($_SESSION['login'])) {
  header("Location: login");
  exit;
}
if ($_SESSION['role'] != 'admin') {
  header("Location: index");
  exit;
}

// LOGIKA UPDATE
if (isset($_POST['simpan_pengaturan'])) {
  $nama_baru = mysqli_real_escape_string($koneksi, $_POST['nama_aplikasi']);

  // Siapkan Query Awal
  $update_logo = "";
  $update_fav  = "";

  // 1. Upload Logo
  if ($_FILES['logo']['name']) {
    $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
    if (in_array($ext, ['png', 'jpg', 'jpeg'])) {
      $file_logo = 'logo_' . time() . '.' . $ext;
      move_uploaded_file($_FILES['logo']['tmp_name'], 'assets/img/app/' . $file_logo);
      $update_logo = ", logo='$file_logo'";
    }
  }

  // 2. Upload Favicon
  if ($_FILES['favicon']['name']) {
    $ext = strtolower(pathinfo($_FILES['favicon']['name'], PATHINFO_EXTENSION));
    if (in_array($ext, ['png', 'ico'])) {
      $file_fav = 'favicon_' . time() . '.' . $ext;
      move_uploaded_file($_FILES['favicon']['tmp_name'], 'assets/img/app/' . $file_fav);
      $update_fav = ", favicon='$file_fav'";
    }
  }

  // 3. Update Database
  $q = "UPDATE pengaturan SET nama_aplikasi='$nama_baru' $update_logo $update_fav WHERE id=1";

  if (mysqli_query($koneksi, $q)) {
    echo "<script>alert('Pengaturan berhasil disimpan!'); window.location='pengaturan';</script>";
  } else {
    echo "<script>alert('Gagal simpan!');</script>";
  }
}
?>

<?php
$title = "Pengaturan Aplikasi";
include 'components/header.php';
include 'components/navbar.php';
?>

<div class="mt-4">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow-sm border-0 mb-5">
        <div class="card-header bg-white py-3 border-bottom border-3 border-primary">
          <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-gear-fill"></i> Pengaturan Aplikasi</h5>
        </div>
        <div class="card-body p-4">

          <form method="POST" enctype="multipart/form-data">

            <div class="mb-4">
              <label class="form-label fw-bold">Nama Aplikasi</label>
              <input type="text" name="nama_aplikasi" class="form-control form-control-lg" value="<?= $app_name; ?>" required>
              <div class="form-text">Nama ini akan muncul di Judul Tab dan Navbar.</div>
            </div>

            <hr>

            <div class="row mb-4 align-items-center">
              <div class="col-md-3 text-center">
                <label class="form-label d-block small fw-bold">Logo Saat Ini</label>
                <?php if ($app_logo): ?>
                  <img src="<?= $app_logo; ?>" class="img-fluid" style="max-height: 80px;">
                <?php else: ?>
                  <span class="text-muted small fst-italic">Belum ada logo</span>
                <?php endif; ?>
              </div>
              <div class="col-md-9">
                <label class="form-label fw-bold">Upload Logo Baru</label>
                <input type="file" name="logo" class="form-control">
                <div class="form-text">Format: PNG/JPG (Transparan lebih baik). Disarankan tinggi maks 100px.</div>
              </div>
            </div>

            <hr>

            <div class="row mb-4 align-items-center">
              <div class="col-md-3 text-center">
                <label class="form-label d-block small fw-bold">Favicon Saat Ini</label>
                <?php if ($app_favicon): ?>
                  <img src="<?= $app_favicon; ?>" class="img-fluid" style="max-height: 32px;">
                <?php else: ?>
                  <span class="text-muted small fst-italic">-</span>
                <?php endif; ?>
              </div>
              <div class="col-md-9">
                <label class="form-label fw-bold">Upload Favicon Baru</label>
                <input type="file" name="favicon" class="form-control">
                <div class="form-text">Ikon kecil di tab browser. Format: ICO/PNG (32x32 px).</div>
              </div>
            </div>

            <div class="d-grid mt-5">
              <button type="submit" name="simpan_pengaturan" class="btn btn-primary btn-lg">
                <i class="bi bi-save"></i> Simpan Perubahan
              </button>
            </div>

          </form>

        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'components/footer.php'; ?>