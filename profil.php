<?php
include 'config/koneksi.php';

// Cek Login
if (!isset($_SESSION['login'])) {
  header("Location: login");
  exit;
}

$id_user = $_SESSION['user_id'];

// --- LOGIKA UPDATE PROFIL ---
if (isset($_POST['simpan_profil'])) {
  $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
  $username     = mysqli_real_escape_string($koneksi, $_POST['username']);

  // 1. Cek Upload Foto
  $foto_query = ""; // Default kosong jika tidak ada upload

  if ($_FILES['foto']['name']) {
    $nama_file = $_FILES['foto']['name'];
    $tmp_name  = $_FILES['foto']['tmp_name'];

    // Cek ekstensi
    $ekstensi_valid = ['jpg', 'jpeg', 'png'];
    $x = explode('.', $nama_file);
    $ekstensi = strtolower(end($x));

    if (!in_array($ekstensi, $ekstensi_valid)) {
      echo "<script>alert('Yang anda upload bukan gambar!');</script>";
    } else {
      // Generate nama baru agar tidak bentrok
      $nama_file_baru = uniqid() . '.' . $ekstensi;
      // Pindahkan file
      move_uploaded_file($tmp_name, 'assets/img/profil/' . $nama_file_baru);

      // Siapkan query update foto
      $foto_query = ", foto='$nama_file_baru'";
    }
  }

  // 2. Cek Update Password
  $pass_query = "";
  if (!empty($_POST['password'])) {
    $password = md5($_POST['password']);
    $pass_query = ", password='$password'";
  }

  // 3. Eksekusi Query Utama
  $query = "UPDATE users SET 
              nama_lengkap='$nama_lengkap', 
              username='$username' 
              $foto_query 
              $pass_query 
              WHERE id='$id_user'";

  if (mysqli_query($koneksi, $query)) {
    // Update Session Username jika berubah
    $_SESSION['user'] = $username;
    echo "<script>alert('Profil berhasil diperbarui!'); window.location='profil';</script>";
  } else {
    echo "<script>alert('Gagal update: " . mysqli_error($koneksi) . "');</script>";
  }
}

// Ambil Data User Terbaru
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM users WHERE id='$id_user'"));
?>

<?php
$title = "Profil Saya";
include 'components/header.php';
include 'components/navbar.php';
?>

<div class="mt-4">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow-sm border-0 mb-5">
        <div class="card-header bg-white py-3">
          <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-person-circle"></i> Edit Profil</h5>
        </div>
        <div class="card-body">
          <form method="POST" enctype="multipart/form-data">

            <div class="row mb-4 align-items-center">
              <div class="col-md-3 text-center">
                <?php
                $foto = 'assets/img/profil/' . $data['foto'];
                // Cek jika file tidak ada, pakai default
                if (!file_exists($foto) || empty($data['foto'])) {
                  $foto = "https://ui-avatars.com/api/?name=" . urlencode($data['username']) . "&background=random";
                }
                ?>
                <img src="<?= $foto; ?>" class="rounded-circle img-thumbnail shadow-sm" style="width: 120px; height: 120px; object-fit: cover;">
              </div>
              <div class="col-md-9">
                <label class="form-label small fw-bold">Ganti Foto Profil</label>
                <input type="file" name="foto" class="form-control">
                <small class="text-muted">Format: JPG, JPEG, PNG. Maksimal 2MB.</small>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Nama Lengkap</label>
              <input type="text" name="nama_lengkap" class="form-control" value="<?= $data['nama_lengkap']; ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Username (Login)</label>
              <input type="text" name="username" class="form-control bg-light" value="<?= $data['username']; ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label text-danger fw-bold">Ganti Password</label>
              <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengganti password">
            </div>

            <div class="mt-4 text-end">
              <button type="submit" name="simpan_profil" class="btn btn-primary">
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