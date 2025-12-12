<?php include 'koneksi.php';

// Tambah Aset Baru
if (isset($_POST['tambah_aset'])) {
  $nama = $_POST['nama'];
  $lokasi = $_POST['lokasi'];
  $jenis = $_POST['jenis'];
  mysqli_query($koneksi, "INSERT INTO aset (nama_barang, lokasi, jenis) VALUES ('$nama', '$lokasi', '$jenis')");
}

// Buat Jadwal Baru
if (isset($_POST['buat_jadwal'])) {
  $id_aset = $_POST['id_aset'];
  $tanggal = $_POST['tanggal'];
  mysqli_query($koneksi, "INSERT INTO jadwal (id_aset, tanggal_cek) VALUES ('$id_aset', '$tanggal')");
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Kelola Aset</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

  <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
      <a class="navbar-brand" href="#">Sistem Aset Sekolah</a>
      <div class="navbar-nav">
        <a class="nav-link" href="index.php">Jadwal Kontrol</a>
        <a class="nav-link active" href="aset.php">Kelola Aset</a>
        <a class="nav-link active" href="laporan.php">Laporan</a>
      </div>
    </div>
  </nav>

  <div class="container">
    <div class="row">
      <div class="col-md-6">
        <div class="card shadow-sm mb-4">
          <div class="card-header bg-secondary text-white">Tambah Aset Baru</div>
          <div class="card-body">
            <form method="POST">
              <div class="mb-2">
                <label>Nama Barang</label>
                <input type="text" name="nama" class="form-control" required>
              </div>
              <div class="mb-2">
                <label>Lokasi</label>
                <input type="text" name="lokasi" class="form-control" placeholder="Cth: Lab 1" required>
              </div>
              <div class="mb-3">
                <label>Jenis</label>
                <select name="jenis" class="form-select">
                  <option>Komputer/Laptop</option>
                  <option>Jaringan (Router/Switch)</option>
                  <option>Elektronik Lain</option>
                </select>
              </div>
              <button type="submit" name="tambah_aset" class="btn btn-success">Simpan Aset</button>
            </form>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card shadow-sm">
          <div class="card-header bg-info text-white">Buat Jadwal Kontrol</div>
          <div class="card-body">
            <form method="POST">
              <div class="mb-2">
                <label>Pilih Aset</label>
                <select name="id_aset" class="form-select">
                  <?php
                  $aset = mysqli_query($koneksi, "SELECT * FROM aset");
                  while ($a = mysqli_fetch_assoc($aset)) {
                    echo "<option value='" . $a['id'] . "'>" . $a['nama_barang'] . " - " . $a['lokasi'] . "</option>";
                  }
                  ?>
                </select>
              </div>
              <div class="mb-3">
                <label>Tanggal Pengecekan</label>
                <input type="date" name="tanggal" class="form-control" required>
              </div>
              <button type="submit" name="buat_jadwal" class="btn btn-primary">Simpan Jadwal</button>
            </form>
          </div>
        </div>
      </div>
    </div>

    <h4 class="mt-4">Daftar Semua Aset</h4>
    <table class="table table-bordered bg-white">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nama Barang</th>
          <th>Lokasi</th>
          <th>Jenis</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $list = mysqli_query($koneksi, "SELECT * FROM aset ORDER BY id DESC");
        while ($data = mysqli_fetch_assoc($list)) {
          echo "<tr>
                    <td>{$data['id']}</td>
                    <td>{$data['nama_barang']}</td>
                    <td>{$data['lokasi']}</td>
                    <td>{$data['jenis']}</td>
                </tr>";
        }
        ?>
      </tbody>
    </table>
  </div>

</body>

</html>