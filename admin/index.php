<?php
require '../function.php';
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="../css/styles_admin.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
  </head>
  <body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
      <!-- Navbar Brand-->
      <a class="navbar-brand ps-3" href="index.php">Mama Dimsum Office</a>
      <!-- Sidebar Toggle-->
      <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle">
        <i class="fas fa-bars"></i>
      </button>

      <!-- Navbar-->
      
    </nav>

    <div id="layoutSidenav">
      <div id="layoutSidenav_nav">
        <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
          <div class="sb-sidenav-menu">
            <div class="nav">

              <a class="nav-link active" href="index.php">
                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                Dashboard
              </a>

              <a class="nav-link" href="kelola_produk.php">
                <div class="sb-nav-link-icon"><i class="fas fa-box"></i></div>
                Kelola Produk
              </a>

              <a class="nav-link" href="kelola_pemesanan.php">
                <div class="sb-nav-link-icon"><i class="fas fa-bag-shopping"></i></div>
                Kelola Pemesanan
              </a>

              <a class="nav-link" href="kelola_pengiriman.php">
                <div class="sb-nav-link-icon"><i class="fas fa-truck"></i></div>
                Kelola Pengiriman
              </a>

              <a class="nav-link" href="kelola_riwayat.php">
                <div class="sb-nav-link-icon"><i class="fas fa-clock-rotate-left"></i></div>
                Daftar Riwayat Pemesanan
              </a>

              <a class="nav-link" href="rekap_penghasilan.php">
                <div class="sb-nav-link-icon"><i class="fas fa-chart-line"></i></div>
                Rekap Penghasilan
              </a>

              <div class="sb-sidenav-menu-heading">Lainnya</div>
              <a class="nav-link" href="logout_admin.php">
                <div class="sb-nav-link-icon"><i class="fas fa-sign-out-alt"></i></div>
                Logout
              </a>
            </div>
          </div>
          <div class="sb-sidenav-footer">
            <div class="small">Login sebagai:</div>
            Admin Mama Dimsum
          </div>
        </nav>
      </div>

      <div id="layoutSidenav_content">
        <main class="container-fluid px-4 mt-4">
          <h1 class="mt-4">Dashboard</h1>
          <p class="text-muted">Selamat datang di halaman admin Mama Dimsum!</p>

          <!-- Tambahkan konten dashboard kamu di sini -->
        </main>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="../js/scripts_admin.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="../assets/demo/chart-area-demo.js"></script>
    <script src="../assets/demo/chart-bar-demo.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
    <script src="../js/datatables-simple-demo.js"></script>
  </body>
</html>
