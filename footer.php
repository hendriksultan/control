<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://npmcdn.com/flatpickr/dist/l10n/id.js"></script>

<script>
  // Cek jika elemen datepicker ada di halaman, baru jalankan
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