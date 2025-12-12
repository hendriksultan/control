<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Laporan Aset Sekolah</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* CSS ini hanya berlaku saat dicetak */
    @media print {
      .no-print {
        display: none;
      }

      /* Hilangkan tombol saat print */
      body {
        background-color: white !important;
      }
    }
  </style>
</head>

<body class="bg-white">

  <div class="container mt-4">
    <div class="text-center mb-4">
      <h3>LAPORAN KONTROL ASET TEKNOLOGI</h3>
      <h5>Sekolah Menengah Kejuruan (Contoh)</h5>
      <p class="text-muted">Dicetak pada: <?= date('d F Y'); ?></p>
    </div>

    <div class="mb-3 no-print">
      <button onclick="window.print()" class="btn btn-primary">🖨️ Cetak / Simpan PDF</button>
      <a href="index.php" class="btn btn-secondary">Kembali</a>
    </div>

    <table class="table table-bordered">
      <thead class="table-light">
        <tr>
          <th>No</th>
          <th>Tanggal Cek</th>
          <th>Nama Aset</th>
          <th>Lokasi</th>
          <th>Status</th>
          <th>Catatan Teknisi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        // Mengambil data jadwal yang sudah dicek (Status bukan 'Belum Dicek') atau Semua data
        // Di sini kita ambil semua data diurutkan tanggal terbaru
        $sql = "SELECT jadwal.*, aset.nama_barang, aset.lokasi 
                    FROM jadwal 
                    JOIN aset ON jadwal.id_aset = aset.id 
                    ORDER BY jadwal.tanggal_cek DESC";

        $result = mysqli_query($koneksi, $sql);
        $no = 1;

        while ($row = mysqli_fetch_assoc($result)) {
          // Logika warna teks status agar mudah dibaca di kertas hitam putih/warna
          $status_label = $row['status'];
        ?>
          <tr>
            <td><?= $no++; ?></td>
            <td><?= date('d/m/Y', strtotime($row['tanggal_cek'])); ?></td>
            <td><?= $row['nama_barang']; ?></td>
            <td><?= $row['lokasi']; ?></td>
            <td>
              <b><?= $status_label; ?></b>
            </td>
            <td><?= empty($row['catatan']) ? '-' : $row['catatan']; ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>

    <div class="mt-5 d-flex justify-content-end">
      <div class="text-center" style="width: 200px;">
        <p>Mengetahui,</p>
        <br><br><br>
        <p>___________________<br>Kepala Lab. Komputer</p>
      </div>
    </div>
  </div>

  <script>
    // Opsional: Otomatis muncul pop-up print saat halaman dibuka
    // window.print(); 
  </script>

</body>

</html>