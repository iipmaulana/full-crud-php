<?php
include 'config/app.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CRUD PHP</title>

    <!-- DataTables -->
    <link rel="stylesheet" href="assets-template/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="assets-template/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="assets-template/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">

    <!-- Google Font -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="assets-template/plugins/fontawesome-free/css/all.min.css">

    <!-- Ionicons -->
    <link rel="stylesheet"
        href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">

    <!-- Tempusdominus Bootstrap 4 -->
    <link rel="stylesheet"
        href="assets-template/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">

    <!-- iCheck -->
    <link rel="stylesheet"
        href="assets-template/plugins/icheck-bootstrap/icheck-bootstrap.min.css">

    <!-- JQVMap -->
    <link rel="stylesheet"
        href="assets-template/plugins/jqvmap/jqvmap.min.css">

    <!-- Theme style -->
    <link rel="stylesheet"
        href="assets-template/dist/css/adminlte.min.css">

    <!-- overlayScrollbars -->
    <link rel="stylesheet"
        href="assets-template/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">

    <!-- Daterange picker -->
    <link rel="stylesheet"
        href="assets-template/plugins/daterangepicker/daterangepicker.css">

    <!-- summernote -->
    <link rel="stylesheet"
        href="assets-template/plugins/summernote/summernote-bs4.min.css">

    <!-- DataTables -->
    <link rel="stylesheet" href="assets-template/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="assets-template/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">

    <!-- jQuery -->
<script src="assets-template/plugins/jquery/jquery.min.js"></script>

</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
                </li>
            </ul>
        </nav>


        <!-- Main Sidebar -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <a href="index.php" class="brand-link">
                <img src="assets-template/dist/img/AdminLTELogo.png"
                    class="brand-image img-circle elevation-3">
                <span class="brand-text font-weight-light">CRUD PHP</span>
            </a>

            <div class="sidebar">
                <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                    <div class="image">
                        <img src="assets-template/dist/img/boip.jpg"
                            class="img-circle elevation-2">
                    </div>
                    <div class="info">
                        <a href="#" class="d-block">Boip</a>
                    </div>
                </div>

                <!-- SidebarSearch Form -->
                <div class="form-inline">
                    <div class="input-group" data-widget="sidebar-search">
                    <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
                    <div class="input-group-append">
                        <button class="btn btn-sidebar">
                        <i class="fas fa-search fa-fw"></i>
                        </button>
                    </div>
                    </div>
                </div>

                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column">
                        <li class="nav-header">DAFTAR MENU</li>
                        <li class="nav-item">
                            <a href="index.php" class="nav-link">
                                <i class="nav-icon fas fa-box"></i>
                                <p>Barang</p>
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a href="mahasiswa.php" class="nav-link">
                                <i class="nav-icon fas fa-user-graduate"></i>
                                <p>Mahasiswa</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="pegawai.php" class="nav-link">
                                <i class="nav-icon fas fa-users"></i>
                                <p>Pegawai</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="email.php" class="nav-link">
                                <i class="nav-icon fas fa-envelope"></i>
                                <p>Kirim Email</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="crud-modal.php" class="nav-link">
                                <i class="nav-icon fas fa-user"></i>
                                <p>Akun</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="logout.php" class="nav-link">
                                <i class="nav-icon fas fa-sign-out-alt"></i>
                                <p>Logout</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>






        <!-- 🎨 CUSTOM STYLE SIDEBAR -->
<style>
  /* Background Sidebar */
  .main-sidebar {
    background: linear-gradient(180deg, #0d1b2a, #1b263b);
    transition: width 0.3s ease-in-out;
    overflow-x: hidden;
  }

  /* Brand Link */
  .main-sidebar .brand-link {
    background: #1e3d58;
    color: #00b4d8 !important;
    font-weight: bold;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    transition: all 0.3s ease-in-out;
  }

  /* Menu Link */
  .main-sidebar .nav-link {
    color: #caf0f8;
    border-radius: 12px;
    margin: 5px 8px;
    padding: 10px;
    transition: all 0.3s ease-in-out;
    font-weight: 500;
  }

  /* Hover efek */
  .main-sidebar .nav-link:hover {
    background: #0077b6;
    color: #fff;
    transform: translateX(6px);
    box-shadow: 0 4px 12px rgba(0, 183, 255, 0.4);
  }

  /* Aktif menu */
  .main-sidebar .nav-link.active {
    background: #0096c7 !important;
    color: #fff;
    font-weight: bold;
    box-shadow: 0 0 12px rgba(0, 183, 255, 0.6);
  }

  /* Ikon */
  .main-sidebar .nav-icon {
    color: #00b4d8;
    margin-right: 8px;
    transition: transform 0.3s ease, color 0.3s;
  }

  /* Ikon animasi */
  .main-sidebar .nav-link:hover .nav-icon {
    transform: rotate(15deg) scale(1.2);
    color: #fff;
  }

  /* COLLAPSE MODE */
  .main-sidebar.collapsed {
    width: 70px;
  }
  .main-sidebar.collapsed .nav-link p {
    display: none;
  }
  .main-sidebar.collapsed .brand-link span {
    display: none;
  }
</style>

<!-- 🔁 SCRIPT TOGGLE COLLAPSE -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const sidebar = document.querySelector(".main-sidebar");
    const toggleBtn = document.querySelector("[data-widget='pushmenu']");

    toggleBtn.addEventListener("click", function (e) {
      e.preventDefault();
      sidebar.classList.toggle("collapsed");
    });
 });
</script>