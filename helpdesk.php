<?php
include 'config/koneksi.php';

// --- KONFIGURASI API WHATSAPP ---
$api_token = "MASUKKAN_TOKEN_API_ANDA_DISINI";
$target_teknisi = "081234567890";

// --- FUNGSI KIRIM WA ---
function kirimWhatsAppAPI($target, $pesan, $token)
{
  $curl = curl_init();
  curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://api.fonnte.com/send',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => array(
      'target' => $target,
      'message' => $pesan,
      'countryCode' => '62',
    ),
    CURLOPT_HTTPHEADER => array("Authorization: $token"),
  ));
  $response = curl_exec($curl);
  curl_close($curl);
  return $response;
}

// --- LOGIKA SIMPAN LAPORAN ---
if (isset($_POST['kirim_laporan'])) {
  $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
  $id_aset = $_POST['id_aset'];
  $lokasi_input = mysqli_real_escape_string($koneksi, $_POST['lokasi_aset']);
  $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

  $cek_aset = mysqli_query($koneksi, "SELECT nama_barang FROM aset WHERE id='$id_aset'");
  $data_aset = mysqli_fetch_assoc($cek_aset);
  $nama_aset_db = $data_aset['nama_barang'];

  $tgl_input = $_POST['tanggal_kejadian'];
  $waktu_sekarang = date('H:i:s');
  $datetime_final = $tgl_input . ' ' . $waktu_sekarang;

  $q = "INSERT INTO pengaduan (id_aset, nama_aset, lokasi_aset, nama_pelapor, deskripsi, tanggal_lapor, status) 
          VALUES ('$id_aset', '$nama_aset_db', '$lokasi_input', '$nama', '$deskripsi', '$datetime_final', 'Pending')";

  if (mysqli_query($koneksi, $q)) {
    $pesan_wa = "*LAPORAN HELPDESK BARU* 🚨\n\n";
    $pesan_wa .= "👤 *Pelapor:* $nama\n";
    $pesan_wa .= "📅 *Waktu:* " . date('d-m-Y H:i', strtotime($datetime_final)) . "\n";
    $pesan_wa .= "💻 *Aset:* $nama_aset_db\n";
    $pesan_wa .= "📍 *Lokasi:* $lokasi_input\n\n";
    $pesan_wa .= "📝 *Keluhan:*\n$deskripsi\n\n";
    $pesan_wa .= "Mohon segera dicek di Dashboard.";

    kirimWhatsAppAPI($target_teknisi, $pesan_wa, $api_token);

    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
    echo "<script>
                setTimeout(function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Laporan Terkirim!',
                        text: 'Notifikasi WhatsApp sudah dikirim ke teknisi.',
                        confirmButtonColor: '#2a5298'
                    }).then(() => { window.location='helpdesk'; });
                }, 100);
            </script>";
  }
}
?>

<?php
$title = "Helpdesk IT & Aset";
include 'components/header.php';
$sembunyikan_copyright = true;
?>

<style>
  body {
    background-color: #f4f6f9 !important;
    font-family: 'Inter', sans-serif;
  }

  .navbar {
    background: linear-gradient(90deg, #1e3c72 0%, #2a5298 100%);
  }

  .card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    overflow: hidden;
  }

  .card-header {
    background: #fff;
    border-bottom: 1px solid #eee;
    padding: 20px;
    font-weight: 600;
    color: #333;
  }

  .btn-primary-custom {
    background: linear-gradient(90deg, #d53369 0%, #daae51 100%);
    border: none;
    color: white;
    font-weight: 600;
  }

  /* Soft Badge Styles */
  .bg-soft-danger {
    background-color: rgba(220, 53, 69, 0.1);
    color: #dc3545;
    border: 1px solid rgba(220, 53, 69, 0.2);
  }

  .bg-soft-warning {
    background-color: rgba(255, 193, 7, 0.1);
    color: #856404;
    border: 1px solid rgba(255, 193, 7, 0.2);
  }

  .bg-soft-success {
    background-color: rgba(25, 135, 84, 0.1);
    color: #198754;
    border: 1px solid rgba(25, 135, 84, 0.2);
  }

  /* Ukuran Badge Status */
  .status-badge {
    font-size: 0.7rem;
    padding: 5px 12px;
    border-radius: 50px;
    text-transform: uppercase;
    font-weight: bold;
  }

  /* Penyesuaian Tombol Detail agar seukuran dengan Badge Status */
  .btn-detail-custom {
    font-size: 0.7rem !important;
    padding: 5px 12px !important;
    text-transform: uppercase;
    font-weight: bold;
    line-height: 1;
    border-radius: 50px !important;
  }

  .solusi-box {
    border-left: 3px solid #198754;
    background-color: #f8fff9;
    padding: 8px 12px;
    margin-top: 10px;
    border-radius: 0 4px 4px 0;
    font-size: 0.85rem;
  }

  /* CSS Timeline Status dalam Popup */
  .timeline-steps {
    position: relative;
    padding-left: 30px;
    list-style: none;
  }

  .timeline-steps::before {
    content: "";
    position: absolute;
    left: 7px;
    top: 5px;
    bottom: 5px;
    width: 2px;
    background: #e9ecef;
  }

  .timeline-step-item {
    position: relative;
    padding-bottom: 20px;
  }

  .timeline-step-dot {
    position: absolute;
    left: -30px;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background: #fff;
    border: 3px solid #dee2e6;
    z-index: 3;
  }

  .step-pending .timeline-step-dot {
    background: #dc3545;
    border-color: #f8d7da;
  }

  .step-process .timeline-step-dot {
    background: #ffc107;
    border-color: #fff3cd;
  }

  .step-success .timeline-step-dot {
    background: #198754;
    border-color: #d1e7dd;
  }

  /* Animasi Pulse (Berdenyut) */
  .pulse-dot {
    position: absolute;
    left: -30px;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    z-index: 2;
  }

  .pulse-dot::after {
    content: "";
    position: absolute;
    width: 100%;
    height: 100%;
    border-radius: 50%;
    background: inherit;
    animation: pulse-animation 1.5s infinite;
    opacity: 0.6;
  }

  @keyframes pulse-animation {
    0% {
      transform: scale(1);
      opacity: 0.6;
    }

    100% {
      transform: scale(2.5);
      opacity: 0;
    }
  }

  .step-pending .pulse-dot {
    background-color: #dc3545;
  }

  .step-process .pulse-dot {
    background-color: #ffc107;
  }

  .step-success .pulse-dot {
    background-color: #198754;
  }
</style>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm mb-4">
  <div class="container">
    <a class="navbar-brand fw-bold" href="public"><i class="bi bi-life-preserver me-2"></i>Helpdesk</a>
    <div class="navbar-nav ms-auto"><a href="login" class="btn btn-light btn-sm fw-bold text-primary shadow-sm"><i class="bi bi-shield-lock me-1"></i> Login</a></div>
  </div>
</nav>

<div class="container pb-5">
  <div class="row mb-4 text-center">
    <div class="col-lg-8 mx-auto">
      <h2 class="fw-bold text-dark mb-1">Pusat Bantuan & Pelaporan</h2>
      <p class="text-muted">Laporan akan otomatis ternotifikasi ke WhatsApp Teknisi.</p>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-lg-4">
      <div class="card h-100">
        <div class="card-header"><i class="bi bi-pencil-square text-primary me-2"></i> Buat Laporan Baru</div>
        <div class="card-body p-4">
          <form method="POST">
            <div class="form-floating mb-3">
              <input type="text" name="tanggal_kejadian" id="tgl_kejadian" class="form-control" required>
              <label>Tanggal Kejadian</label>
            </div>
            <div class="form-floating mb-3">
              <input type="text" name="nama" class="form-control" placeholder="Nama Anda" required>
              <label>Nama Pelapor</label>
            </div>
            <div class="form-floating mb-3">
              <select name="id_aset" class="form-select" id="pilihAset" required>
                <option value="" disabled selected>Pilih aset...</option>
                <?php
                $aset = mysqli_query($koneksi, "SELECT * FROM aset ORDER BY nama_barang ASC");
                while ($a = mysqli_fetch_assoc($aset)) {
                  echo "<option value='" . $a['id'] . "' data-lokasi='" . $a['lokasi'] . "'>" . $a['nama_barang'] . "</option>";
                }
                ?>
              </select>
              <label>Aset yang Bermasalah</label>
            </div>
            <div class="form-floating mb-3">
              <input type="text" name="lokasi_aset" id="lokasiAset" class="form-control" placeholder="Lokasi Kejadian" required>
              <label>Lokasi Kejadian</label>
            </div>
            <div class="form-floating mb-4">
              <textarea name="deskripsi" class="form-control" style="height: 120px" required></textarea>
              <label>Deskripsi Kerusakan</label>
            </div>
            <button type="submit" name="kirim_laporan" class="btn btn-primary-custom w-100 py-3 rounded-3 shadow-sm">
              <i class="bi bi-whatsapp me-2"></i> Kirim Laporan
            </button>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-8">
      <div class="card h-100">
        <div class="card-header d-flex justify-content-between align-items-center">
          <span><i class="bi bi-clock-history text-info me-2"></i> Riwayat (30 Hari Terakhir)</span>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light text-secondary small text-uppercase">
                <tr>
                  <th class="ps-4" width="20%">Tgl & Pelapor</th>
                  <th width="35%">Masalah & Aset</th>
                  <th class="text-center" width="20%">Status</th>
                  <th class="text-center" width="25%">Detail Alur</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $previous_30_days = date('Y-m-d', strtotime('-30 days'));
                $sql = "SELECT p.*, a.nama_barang, a.lokasi 
                                        FROM pengaduan p 
                                        LEFT JOIN aset a ON p.id_aset = a.id 
                                        WHERE p.tanggal_lapor >= '$previous_30_days'
                                        ORDER BY p.id DESC LIMIT 10";

                $result = mysqli_query($koneksi, $sql);

                if (mysqli_num_rows($result) > 0) {
                  while ($row = mysqli_fetch_assoc($result)) {
                    $badgeClass = match ($row['status']) {
                      'Pending' => 'bg-soft-danger',
                      'Sedang Diperbaiki' => 'bg-soft-warning',
                      'Selesai' => 'bg-soft-success',
                      default => 'bg-secondary'
                    };
                    $tampil_aset = !empty($row['nama_barang']) ? $row['nama_barang'] : $row['nama_aset'];
                    $tampil_lokasi = !empty($row['lokasi_aset']) ? $row['lokasi_aset'] : $row['lokasi'];
                ?>
                    <tr>
                      <td class="ps-4">
                        <div class="fw-bold text-dark"><?= $row['nama_pelapor']; ?></div>
                        <small class="text-muted"><?= date('d/m H:i', strtotime($row['tanggal_lapor'])); ?></small>
                      </td>
                      <td>
                        <div class="fw-bold text-primary small"><?= $tampil_aset; ?></div>
                        <div class="small text-secondary text-truncate" style="max-width: 200px;">"<?= $row['deskripsi']; ?>"</div>
                      </td>
                      <td class="text-center">
                        <span class="badge <?= $badgeClass; ?> status-badge"><?= $row['status']; ?></span>
                      </td>
                      <td class="text-center">
                        <button type="button" class="btn btn-outline-primary btn-detail-custom" data-bs-toggle="modal" data-bs-target="#modalStatus<?= $row['id']; ?>">
                          <i class="bi bi-eye-fill"></i> Detail
                        </button>

                        <div class="modal fade" id="modalStatus<?= $row['id']; ?>" tabindex="-1" aria-hidden="true">
                          <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                              <div class="modal-header border-0 pb-0 text-start">
                                <h6 class="modal-title fw-bold">Tracking Laporan #LAP-<?= $row['id']; ?></h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                              </div>
                              <div class="modal-body text-start">
                                <div class="mb-4 bg-light p-2 rounded">
                                  <small class="text-muted d-block text-start">Informasi Laporan:</small>
                                  <span class="fw-bold text-dark d-block text-start"><?= $tampil_aset; ?></span>
                                  <div class="text-muted small text-start"><?= $tampil_lokasi; ?> | Pelapor: <?= $row['nama_pelapor']; ?></div>
                                </div>

                                <div class="timeline-steps">
                                  <div class="timeline-step-item step-pending">
                                    <?php if ($row['status'] == 'Pending') echo '<div class="pulse-dot"></div>'; ?>
                                    <div class="timeline-step-dot"></div>
                                    <div class="timeline-content">
                                      <div class="fw-bold small text-dark text-start">Laporan Diterima</div>
                                      <small class="text-muted d-block text-start"><?= date('d M Y, H:i', strtotime($row['tanggal_lapor'])); ?> WIB</small>
                                      <p class="text-secondary small mt-1">Keluhan telah berhasil dikirim ke teknisi.</p>
                                    </div>
                                  </div>

                                  <?php if ($row['status'] != 'Pending'): ?>
                                    <div class="timeline-step-item step-process">
                                      <?php if ($row['status'] == 'Sedang Diperbaiki') echo '<div class="pulse-dot"></div>'; ?>
                                      <div class="timeline-step-dot"></div>
                                      <div class="timeline-content">
                                        <div class="fw-bold small text-dark text-start">Sedang Ditangani</div>
                                        <small class="text-muted d-block text-start"><?= date('d M Y, H:i', strtotime($row['tanggal_update'])); ?> WIB</small>
                                        <p class="text-secondary small mt-1">Teknisi sedang melakukan pengecekan/perbaikan aset.</p>
                                      </div>
                                    </div>
                                  <?php endif; ?>

                                  <?php if ($row['status'] == 'Selesai'): ?>
                                    <div class="timeline-step-item step-success">
                                      <div class="pulse-dot"></div>
                                      <div class="timeline-step-dot"></div>
                                      <div class="timeline-content">
                                        <div class="fw-bold small text-success text-start">Selesai</div>
                                        <small class="text-muted d-block text-start"><?= date('d M Y, H:i', strtotime($row['tanggal_update'])); ?> WIB</small>
                                        <?php if (!empty($row['solusi'])): ?>
                                          <div class="solusi-box text-start">
                                            <div class="fw-bold text-success small mb-1">Catatan Teknisi:</div>
                                            <div class="text-dark small text-start"><?= nl2br($row['solusi']); ?></div>
                                          </div>
                                        <?php endif; ?>
                                      </div>
                                    </div>
                                  <?php endif; ?>
                                </div>
                              </div>
                              <div class="modal-footer border-0 pt-0">
                                <button type="button" class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Tutup</button>
                              </div>
                            </div>
                          </div>
                        </div>
                      </td>
                    </tr>
                <?php
                  }
                } else {
                  echo "<tr><td colspan='4' class='text-center py-5 text-muted fst-italic'>Belum ada laporan dalam 30 hari terakhir.</td></tr>";
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'components/footer.php'; ?>

<script>
  document.getElementById('pilihAset').addEventListener('change', function() {
    var selectedOption = this.options[this.selectedIndex];
    var lokasi = selectedOption.getAttribute('data-lokasi');
    document.getElementById('lokasiAset').value = lokasi;
  });

  if (typeof flatpickr !== 'undefined') {
    flatpickr("#tgl_kejadian", {
      dateFormat: "Y-m-d",
      altInput: true,
      altFormat: "l, j F Y",
      defaultDate: "today",
      locale: "id",
      maxDate: "today"
    });
  }
</script>