</div> <?php if (!isset($sembunyikan_copyright)): ?>
  <footer class="py-4 bg-light mt-auto border-top d-none d-md-block">
    <div class="container-fluid px-4">
      <div class="d-flex align-items-center justify-content-between small">
        <div class="text-muted">Copyright &copy; SICA <?= date('Y'); ?></div>
        <div>
          <a href="#" class="text-decoration-none text-muted">Privacy Policy</a>
          &middot;
          <a href="#" class="text-decoration-none text-muted">Terms &amp; Conditions</a>
        </div>
      </div>
    </div>
  </footer>
<?php endif; ?>


<style>
  /* Container Navigasi: Putih Bersih dengan Shadow Halus */
  .mobile-nav-container {
    background: rgba(255, 255, 255, 0.95);
    /* Sedikit transparan */
    backdrop-filter: blur(10px);
    /* Efek blur di belakang */
    border-top: 1px solid rgba(0, 0, 0, 0.05);
    /* Garis batas tipis */
    box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.08);
    /* Bayangan lembut */
    padding-bottom: env(safe-area-inset-bottom);
    /* Support iPhone X+ */
    height: 70px;
    z-index: 1050;
  }

  /* Style Link/Item Menu */
  .nav-item-link {
    color: #adb5bd;
    /* Warna default abu-abu soft */
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    padding: 5px 0;
  }

  /* State Aktif (Saat menu dipilih) */
  .nav-item-link.active {
    color: #0d6efd;
    /* Biru Primary */
  }

  /* Animasi Bounce Halus pada Ikon */
  @keyframes bounceIcon {
    0% {
      transform: scale(1);
    }

    50% {
      transform: scale(1.2);
    }

    100% {
      transform: scale(1);
    }
  }

  .nav-item-link:active i {
    animation: bounceIcon 0.3s ease;
  }

  /* Tombol Tengah (Floating Action Button) */
  .center-fab {
    width: 56px;
    height: 56px;
    /* Gradient Biru Premium */
    background: linear-gradient(135deg, #0d6efd 0%, #0056b3 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    /* Bayangan Biru agar terlihat melayang */
    box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
    margin-top: -30px;
    /* Tarik ke atas agar menonjol */
    border: 5px solid #fff;
    /* Cincin putih tebal */
    transition: transform 0.2s cubic-bezier(0.68, -0.55, 0.265, 1.55);
  }

  .center-fab:active {
    transform: scale(0.90) translateY(2px);
    /* Efek tekan */
  }

  .center-fab i {
    font-size: 1.5rem;
    filter: drop-shadow(0 2px 2px rgba(0, 0, 0, 0.1));
  }

  /* Typography Label */
  .nav-label {
    font-size: 10px;
    font-weight: 600;
    margin-top: 3px;
    display: block;
    letter-spacing: 0.3px;
  }
</style>


<nav class="navbar fixed-bottom d-md-none mobile-nav-container no-print">
  <div class="container-fluid h-100">
    <div class="row w-100 mx-0 h-100 align-items-center text-center">

      <?php $pg = basename($_SERVER['PHP_SELF']); ?>

      <div class="col px-0">
        <a href="jadwal" class="text-decoration-none nav-item-link <?= ($pg == 'jadwal.php') ? 'active' : ''; ?>">
          <i class="bi <?= ($pg == 'jadwal.php') ? 'bi-calendar2-check-fill' : 'bi-calendar2-check'; ?> fs-4"></i>
          <span class="nav-label">Jadwal</span>
        </a>
      </div>

      <div class="col px-0">
        <a href="asset" class="text-decoration-none nav-item-link <?= ($pg == 'asset.php') ? 'active' : ''; ?>">
          <i class="bi <?= ($pg == 'asset.php') ? 'bi-box-seam-fill' : 'bi-box-seam'; ?> fs-4"></i>
          <span class="nav-label">Aset</span>
        </a>
      </div>

      <div class="col px-0 d-flex justify-content-center position-relative">
        <a href="helpdesk" class="center-fab text-decoration-none">
          <i class="bi bi-plus-lg"></i>
        </a>
      </div>

      <div class="col px-0">
        <a href="aduan" class="text-decoration-none nav-item-link <?= ($pg == 'aduan.php' || $pg == 'helpdesk.php') ? 'active' : ''; ?>">
          <i class="bi <?= ($pg == 'aduan.php' || $pg == 'helpdesk.php') ? 'bi-chat-right-text-fill' : 'bi-chat-right-text'; ?> fs-4"></i>
          <span class="nav-label">Aduan</span>
        </a>
      </div>

      <div class="col px-0">
        <a href="profil" class="text-decoration-none nav-item-link <?= ($pg == 'profil.php') ? 'active' : ''; ?>">
          <i class="bi <?= ($pg == 'profil.php') ? 'bi-person-circle' : 'bi-person-circle'; ?> fs-4"></i>
          <span class="nav-label">Akun</span>
        </a>
      </div>

    </div>
  </div>
</nav>

<div class="d-block d-md-none" style="height: 90px;"></div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://npmcdn.com/flatpickr/dist/l10n/id.js"></script>

<script>
  window.addEventListener('DOMContentLoaded', event => {
    // Logic Toggle Sidebar (Desktop)
    const sidebarToggle = document.body.querySelector('#sidebarToggle');
    if (sidebarToggle) {
      sidebarToggle.addEventListener('click', event => {
        event.preventDefault();
        document.body.classList.toggle('sb-sidenav-toggled');
      });
    }

    // Auto Hide Sidebar di Mobile saat klik luar
    document.addEventListener('click', event => {
      const sidebarWrapper = document.getElementById('sidebar-wrapper');
      const toggleButton = document.getElementById('sidebarToggle');
      const isMobile = window.innerWidth < 768;
      const isOpened = document.body.classList.contains('sb-sidenav-toggled');

      if (isMobile && isOpened) {
        if (sidebarWrapper && !sidebarWrapper.contains(event.target) && toggleButton && !toggleButton.contains(event.target)) {
          document.body.classList.remove('sb-sidenav-toggled');
        }
      }
    });
  });

  // Inisialisasi Datepicker Global
  if (document.querySelector(".datepicker") || document.querySelector("input[type='date']")) {
    flatpickr("input[type='date'], .datepicker", {
      dateFormat: "Y-m-d",
      altInput: true,
      altFormat: "j F Y",
      locale: "id",
    });
  }
</script>

</body>

</html>