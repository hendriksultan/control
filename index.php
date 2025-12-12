<?php include 'koneksi.php';

// Logika Update Status jika tombol ditekan
if (isset($_POST['update_status'])) {
  $id_jadwal = $_POST['id'];
  $status_baru = $_POST['status'];
  $catatan = $_POST['catatan'];

  $query = "UPDATE jadwal SET status='$status_baru', catatan='$catatan' WHERE id='$id_jadwal'";
  mysqli_query($koneksi, $query);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Jadwal Kontrol Aset Sekolah</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

  <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
      <a class="navbar-brand" href="#">Sistem Aset Sekolah</a>
      <div class="navbar-nav">
        <a class="nav-link active" href="index.php">Jadwal Kontrol</a>
        <a class="nav-link" href="asset.php">Kelola Aset</a>
        <a class="nav-link" href="laporan.php">Laporan</a>
      </div>
    </div>
  </nav>

  <div class="container">
    <h3 class="mb-4">📅 Jadwal Pengecekan Rutin</h3>

    <div class="card shadow-sm">
      <div class="card-body">
        <table class="table table-bordered table-striped">
          <thead class="table-dark">
            <tr>
              <th>Tanggal Jadwal</th>
              <th>Nama Aset</th>
              <th>Lokasi</th>
              <th>Status</th>
              <th>Catatan</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            // Join tabel jadwal dan aset untuk mengambil nama barang
            $sql = "SELECT jadwal.*, aset.nama_barang, aset.lokasi 
                            FROM jadwal 
                            JOIN aset ON jadwal.id_aset = aset.id 
                            ORDER BY jadwal.tanggal_cek ASC";
            $result = mysqli_query($koneksi, $sql);

            while ($row = mysqli_fetch_assoc($result)) {
              $warna_status = ($row['status'] == 'Selesai') ? 'bg-success' : (($row['status'] == 'Perlu Perbaikan') ? 'bg-danger' : 'bg-warning text-dark');
            ?>
              <tr>
                <td><?= date('d M Y', strtotime($row['tanggal_cek'])); ?></td>
                <td><?= $row['nama_barang']; ?></td>
                <td><?= $row['lokasi']; ?></td>
                <td><span class="badge <?= $warna_status; ?>"><?= $row['status']; ?></span></td>
                <td>
                  <form method="POST">
                    <input type="hidden" name="id" value="<?= $row['id']; ?>">
                    <input type="text" name="catatan" class="form-control form-control-sm mb-1" placeholder="Catatan teknisi..." value="<?= $row['catatan']; ?>">
                </td>
                <td>
                  <select name="status" class="form-select form-select-sm mb-1">
                    <option value="Belum Dicek">Pending</option>
                    <option value="Selesai">Selesai</option>
                    <option value="Perlu Perbaikan">Rusak</option>
                  </select>
                  <button type="submit" name="update_status" class="btn btn-primary btn-sm w-100">Update</button>
                  </form>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</body>

</html>