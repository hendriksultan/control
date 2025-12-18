<?php
include 'config/koneksi.php';
include 'components/header.php';

// Load Library SweetAlert di awal agar bisa dipanggil oleh PHP di bawah
echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';

// 1. Cek Login & Cek Role
if (!isset($_SESSION['login'])) {
  echo "<script>window.location='login';</script>";
  exit;
}

// Jika bukan Admin, tolak akses dengan SweetAlert
if ($_SESSION['role'] != 'admin') {
  echo "
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Akses Ditolak!',
            text: 'Halaman ini hanya untuk Admin.',
            showConfirmButton: false,
            timer: 2000
        }).then(() => {
            window.location = 'index'; // Redirect ke dashboard/index
        });
    </script>";
  exit;
}

// --- LOGIKA CRUD ---

// A. Tambah User
if (isset($_POST['simpan_user'])) {
  $username = mysqli_real_escape_string($koneksi, $_POST['username']);
  $role = $_POST['role'];
  $password = md5($_POST['password']);

  // Cek username kembar
  $cek = mysqli_query($koneksi, "SELECT username FROM users WHERE username = '$username'");
  if (mysqli_num_rows($cek) > 0) {
    echo "
        <script>
            Swal.fire({
                icon: 'warning',
                title: 'Username Terpakai!',
                text: 'Silakan gunakan username lain.',
            });
        </script>";
  } else {
    $q = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
    $simpan = mysqli_query($koneksi, $q);

    if ($simpan) {
      echo "
            <script>
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'User baru berhasil ditambahkan!',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    window.location = 'users';
                });
            </script>";
    }
  }
}

// B. Edit User
if (isset($_POST['update_user'])) {
  $id = $_POST['id'];
  $username = mysqli_real_escape_string($koneksi, $_POST['username']);
  $role = $_POST['role'];

  if (!empty($_POST['password'])) {
    $password = md5($_POST['password']);
    $q = "UPDATE users SET username='$username', password='$password', role='$role' WHERE id='$id'";
  } else {
    $q = "UPDATE users SET username='$username', role='$role' WHERE id='$id'";
  }

  $update = mysqli_query($koneksi, $q);
  if ($update) {
    echo "
        <script>
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Data user berhasil diperbarui!',
                showConfirmButton: false,
                timer: 1500
            }).then(() => {
                window.location = 'users';
            });
        </script>";
  }
}

// C. Hapus User
if (isset($_GET['hapus'])) {
  $id = $_GET['hapus'];

  // Cegah hapus diri sendiri
  if ($id == $_SESSION['user_id']) {
    echo "
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Tindakan Ilegal',
                text: 'Anda tidak bisa menghapus akun yang sedang digunakan!',
            }).then(() => {
                window.location = 'users';
            });
        </script>";
  } else {
    $hapus = mysqli_query($koneksi, "DELETE FROM users WHERE id='$id'");
    if ($hapus) {
      echo "
            <script>
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'User berhasil dihapus!',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    window.location = 'users';
                });
            </script>";
    }
  }
}
?>

<?php
$title = "Manajemen User";
include 'components/navbar.php';
?>

<div class="mt-4 container-fluid">

  <div class="row mb-4 align-items-center">
    <div class="col-md-6">
      <h4 class="fw-bold text-dark mb-0">
        <i class="bi bi-people-fill text-primary me-2"></i> Manajemen Pengguna
      </h4>
      <p class="text-muted small mb-0 ms-1">Kelola akses admin dan teknisi.</p>
    </div>
    <div class="col-md-6 text-md-end mt-3 mt-md-0">
      <button class="btn btn-primary rounded-pill px-3 btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-person-plus-fill me-2"></i> Tambah User
      </button>
    </div>
  </div>

  <div class="card shadow border-0 rounded-3">
    <div class="card-body p-0">
      <div class="table-responsive rounded-3">
        <table class="table table-hover align-middle mb-0" style="min-width: 600px;">
          <thead class="bg-light">
            <tr>
              <th width="5%" class="text-center py-3 text-secondary">No</th>
              <th class="py-3 text-secondary">Username</th>
              <th class="py-3 text-secondary">Role / Jabatan</th>
              <th class="text-center py-3 text-secondary" width="15%">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            $sql = mysqli_query($koneksi, "SELECT * FROM users ORDER BY role ASC, username ASC");

            if (mysqli_num_rows($sql) > 0) {
              while ($row = mysqli_fetch_assoc($sql)) {
                // Styling Badge agar lebih modern (Soft Badge)
                if ($row['role'] == 'admin') {
                  $badgeClass = 'bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25';
                  $iconRole = 'bi-shield-lock-fill';
                } else {
                  $badgeClass = 'bg-info bg-opacity-10 text-info border border-info border-opacity-25';
                  $iconRole = 'bi-wrench-adjustable';
                }
            ?>
                <tr>
                  <td class="text-center text-muted fw-bold"><?= $no++; ?></td>
                  <td>
                    <div class="d-flex align-items-center">
                      <div class="bg-light rounded-circle d-flex justify-content-center align-items-center me-3 border" style="width: 40px; height: 40px;">
                        <i class="bi bi-person text-secondary fs-5"></i>
                      </div>
                      <div>
                        <div class="fw-bold text-dark"><?= $row['username']; ?></div>
                        <?php if ($row['id'] == $_SESSION['user_id']) echo '<span class="badge bg-success py-1" style="font-size: 0.6rem;">It\'s You</span>'; ?>
                      </div>
                    </div>
                  </td>
                  <td>
                    <span class="badge rounded-pill <?= $badgeClass; ?> px-2 py-1">
                      <i class="bi <?= $iconRole; ?> me-1"></i> <?= ucfirst($row['role']); ?>
                    </span>
                  </td>
                  <td class="text-center">
                    <div class="btn-group shadow-sm rounded-3" role="group">
                      <button class="btn btn-light border btn-sm text-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#modalEdit<?= $row['id']; ?>"
                        title="Edit User">
                        <i class="bi bi-pencil-square"></i>
                      </button>

                      <?php if ($row['id'] != $_SESSION['user_id']): ?>
                        <a href="javascript:void(0)"
                          onclick="tanya('users?hapus=<?= $row['id']; ?>')"
                          class="btn btn-light border btn-sm text-danger"
                          title="Hapus User">
                          <i class="bi bi-trash"></i>
                        </a>
                      <?php else: ?>
                        <button class="btn btn-light border btn-sm text-muted" disabled title="Tidak bisa hapus akun sendiri">
                          <i class="bi bi-trash"></i>
                        </button>
                      <?php endif; ?>
                    </div>
                  </td>
                </tr>

                <div class="modal fade" id="modalEdit<?= $row['id']; ?>" tabindex="-1">
                  <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow">
                      <div class="modal-header bg-warning bg-gradient text-white">
                        <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square"></i> Edit User</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                      </div>
                      <form method="POST">
                        <div class="modal-body p-4">
                          <input type="hidden" name="id" value="<?= $row['id']; ?>">

                          <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Username</label>
                            <div class="input-group">
                              <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                              <input type="text" name="username" class="form-control" value="<?= $row['username']; ?>" required>
                            </div>
                          </div>

                          <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Role / Jabatan</label>
                            <select name="role" class="form-select">
                              <option value="admin" <?= $row['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                              <option value="teknisi" <?= $row['role'] == 'teknisi' ? 'selected' : ''; ?>>Teknisi</option>
                            </select>
                          </div>

                          <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Password Baru</label>
                            <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah password">
                          </div>
                        </div>
                        <div class="modal-footer bg-light">
                          <button type="button" class="btn btn-link btn-sm text-secondary text-decoration-none" data-bs-dismiss="modal">Batal</button>
                          <button type="submit" name="update_user" class="btn btn-warning btn-sm text-dark fw-bold px-3">Simpan Perubahan</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>

            <?php
              }
            } else {
              echo '<tr><td colspan="4" class="text-center py-5 text-muted">Belum ada data user.</td></tr>';
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-primary bg-gradient text-white">
        <h5 class="modal-title fw-bold"><i class="bi bi-person-plus"></i> Tambah User Baru</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST">
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label text-muted small fw-bold">Username</label>
            <div class="input-group">
              <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
              <input type="text" name="username" class="form-control" placeholder="Contoh: admin2" required>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label text-muted small fw-bold">Password</label>
            <div class="input-group">
              <span class="input-group-text bg-light"><i class="bi bi-key"></i></span>
              <input type="password" name="password" class="form-control" placeholder="***" required>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label text-muted small fw-bold">Role / Jabatan</label>
            <select name="role" class="form-select">
              <option value="teknisi">Teknisi</option>
              <option value="admin">Admin</option>
            </select>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-link text-secondary text-decoration-none" data-bs-dismiss="modal">Batal</button>
          <button type="submit" name="simpan_user" class="btn btn-primary px-4 fw-bold">Simpan User</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  function tanya(url) {
    Swal.fire({
      title: 'Hapus User ini?',
      text: "User yang dihapus tidak bisa login kembali.",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: 'Ya, Hapus!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = url;
      }
    })
  }
</script>
<br><br>
<?php include 'components/footer.php'; ?>