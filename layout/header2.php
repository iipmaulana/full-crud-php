<?php
include 'config/app.php';

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- DataTables CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">

  <title><?= $title; ?></title>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">CRUD PHP</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">

        <?php if ($_SESSION['level'] == 1 || $_SESSION['level'] == 2): ?>
        <li class="nav-item">
          <a class="nav-link" href="index.php">Barang</a>
        </li>
        <?php endif; ?>

        <?php if ($_SESSION['level'] == 1 || $_SESSION['level'] == 3): ?>
        <li class="nav-item">
          <a class="nav-link" href="mahasiswa.php">Mahasiswa</a>
        </li>
        <?php endif; ?>

        <li class="nav-item">
          <a class="nav-link" href="crud-modal.php">Akun</a>
        </li>
      </ul>

      <span class="navbar-text text-white me-3">
        <?= $_SESSION['nama']; ?>
      </span>
      <a class="btn btn-danger btn-sm" href="logout.php" onclick="return confirm('Yakin ingin keluar.');">Logout</a>

    </div>
  </div>
</nav>
