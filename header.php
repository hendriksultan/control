<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title><?= isset($title) ? $title : 'Sistem Aset'; ?></title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="assets/css/style.css">

  <style>
    /* CSS Global kecil bisa ditaruh sini atau dipindah ke style.css */
    body {
      font-family: 'Inter', sans-serif;
      background-color: #f4f6f9;
    }

    .navbar-brand {
      font-weight: bold;
      letter-spacing: 1px;
    }
  </style>
</head>

<body class="bg-light">