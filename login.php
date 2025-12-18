<?php
include 'config/koneksi.php'; // 1. Path koneksi disesuaikan ke folder config

// Jika user sudah login, lempar langsung ke Dashboard (URL Bersih)
if (isset($_SESSION['login'])) {
  header("Location: ./"); // [UBAH DISINI] Pakai ./ agar URL bersih
  exit;
}

// Logika Login
if (isset($_POST['login'])) {
  $username = mysqli_real_escape_string($koneksi, $_POST['username']);
  $password = md5($_POST['password']);

  $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");

  if (mysqli_num_rows($cek) > 0) {
    $data = mysqli_fetch_assoc($cek);

    // Set Session Standar
    $_SESSION['login'] = true;
    $_SESSION['user'] = $username;

    // Simpan Role dan ID User ke Session
    $_SESSION['role'] = $data['role'];
    $_SESSION['user_id'] = $data['id'];

    // [UBAH DISINI] Redirect ke Dashboard dengan URL Bersih
    header("Location: ./");
    exit;
  } else {
    $error = "Username atau Password salah!";
  }
}
?>

<?php
// 3. Panggil Komponen Header
$app_title = isset($app_name) ? $app_name : 'Sistem Aset';
$title = "Login Petugas - " . $app_title;
include 'components/header.php';
?>

<style>
  /* Kita timpa style body bawaan header.php khusus untuk halaman ini */
  body {
    background: linear-gradient(135deg, #f5f7fa 0%, #2a5298 100%) !important;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1rem;
  }

  .card-login {
    border: none;
    border-radius: 15px;
    overflow: hidden;
  }

  .card-header-login {
    background-color: #2a5298;
    color: white;
    padding: 30px 20px;
    text-align: center;
  }

  /* --- STYLE BARU UNTUK TOMBOL --- */
  .btn-login {
    background-color: #2a5298;
    border-color: #2a5298;
    color: white;
    transition: all 0.3s;
  }

  .btn-login:hover {
    background-color: #1e3b6e;
    /* Warna lebih gelap untuk efek hover */
    border-color: #1e3b6e;
    color: white;
  }

  /* --- STYLE BARU UNTUK INPUT (SAAT DIKLIK/FOKUS) --- */
  .form-control:focus {
    border-color: #2a5298;
    box-shadow: 0 0 0 0.25rem rgba(42, 82, 152, 0.25);
    /* Efek glow warna biru tema */
  }

  .btn-toggle-password {
    cursor: pointer;
    background: white;
    border-left: none;
    color: #2a5298;
  }

  .btn-toggle-password:hover {
    color: #1e3b6e;
  }

  .input-group-text {
    background-color: #f8f9fa;
    color: #2a5298;
    /* Mengubah warna ikon di dalam input group */
    border-right: none;
    /* Agar menyatu dengan input */
  }

  /* Memastikan border input kiri menyatu dengan ikon */
  .form-control {
    border-left: none;
  }

  /* Memastikan border group utuh */
  .input-group>.input-group-text {
    border: 1px solid #ced4da;
    border-right: none;
  }

  .input-group>.form-control {
    border: 1px solid #ced4da;
    border-left: none;
  }

  /* Perbaikan border saat fokus agar tidak aneh */
  .input-group:focus-within .input-group-text {
    border-color: #2a5298;
  }
</style>

<div class="card card-login shadow-lg" style="width: 100%; max-width: 400px;">

  <div class="card-header-login">
    <div class="mb-3">
      <?php if (!empty($app_logo)): ?>
        <img src="<?= $app_logo; ?>" style="height: 60px; object-fit: contain;">
      <?php else: ?>
        <i class="bi bi-shield-lock-fill" style="font-size: 3rem;"></i>
      <?php endif; ?>
    </div>

    <h4 class="fw-bold mb-0"><?= $app_title; ?></h4>
    <p class="small text-white-50 mb-0">Silakan masuk untuk mengelola aset</p>
  </div>

  <div class="card-body p-4 pt-5">

    <?php if (isset($error)): ?>
      <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
        <i class="bi bi-exclamation-circle-fill me-2"></i>
        <div><?= $error; ?></div>
      </div>
    <?php endif; ?>

    <form method="POST">

      <div class="mb-4">
        <label class="form-label text-secondary small fw-bold">USERNAME</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
          <input type="text" name="username" class="form-control py-2" placeholder="Masukkan username" required autofocus>
        </div>
      </div>

      <div class="mb-4">
        <label class="form-label text-secondary small fw-bold">PASSWORD</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
          <input type="password" name="password" id="passwordInput" class="form-control py-2" placeholder="Masukkan password" required>
          <span class="input-group-text btn-toggle-password" onclick="togglePassword()">
            <i class="bi bi-eye-slash" id="toggleIcon"></i>
          </span>
        </div>
      </div>

      <div class="d-grid gap-2 mt-5">
        <button type="submit" name="login" class="btn btn-login btn-lg shadow-sm">
          Masuk Sekarang <i class="bi bi-arrow-right-short"></i>
        </button>
      </div>
    </form>
  </div>

  <div class="card-footer bg-white text-center py-3 border-0">
    <small class="text-muted">&copy; <?= date('Y'); ?> <?= $app_title; ?></small>
    <br>
    <a href="public" class="text-decoration-none small" style="color: #2a5298;">Realtime Monitoring</a>
  </div>
</div>

<script>
  function togglePassword() {
    var passwordInput = document.getElementById("passwordInput");
    var icon = document.getElementById("toggleIcon");
    if (passwordInput.type === "password") {
      passwordInput.type = "text";
      icon.classList.remove("bi-eye-slash");
      icon.classList.add("bi-eye");
    } else {
      passwordInput.type = "password";
      icon.classList.remove("bi-eye");
      icon.classList.add("bi-eye-slash");
    }
  }
</script>