<?php
require '../function.php';

// === Filter ===
$filter_tanggal = $_GET['tanggal'] ?? date('Y-m-d');
$filter_bulan = $_GET['bulan'] ?? date('Y-m');
$tahun_filter = substr($filter_bulan, 0, 4); // ambil tahun dari filter bulan

// === Query Total Pendapatan ===
$q_harian = mysqli_query($conn, "
  SELECT SUM(total_harga) AS total_harian
  FROM pemesanan 
  WHERE DATE(tanggal_pemesanan)='$filter_tanggal' AND status_pemesanan='Selesai'
");
$harian = mysqli_fetch_assoc($q_harian)['total_harian'] ?? 0;

$q_bulanan = mysqli_query($conn, "
  SELECT SUM(total_harga) AS total_bulanan
  FROM pemesanan 
  WHERE DATE_FORMAT(tanggal_pemesanan,'%Y-%m')='$filter_bulan' AND status_pemesanan='Selesai'
");
$bulanan = mysqli_fetch_assoc($q_bulanan)['total_bulanan'] ?? 0;

// === Grafik bulanan (per bulan dalam tahun berjalan / filter) ===
$grafik = [];
$q = mysqli_query($conn, "
  SELECT DATE_FORMAT(tanggal_pemesanan,'%Y-%m') AS label, SUM(total_harga) AS total
  FROM pemesanan 
  WHERE status_pemesanan='Selesai' AND YEAR(tanggal_pemesanan)='$tahun_filter'
  GROUP BY DATE_FORMAT(tanggal_pemesanan,'%Y-%m')
  ORDER BY label ASC
");
while ($row = mysqli_fetch_assoc($q)) $grafik[] = $row;

// === Data Transaksi (batas 10) ===
$q_data = mysqli_query($conn, "
  SELECT * FROM pemesanan 
  WHERE status_pemesanan='Selesai' 
  ORDER BY tanggal_pemesanan DESC 
  LIMIT 10
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Rekap Penghasilan - Admin</title>
<link href="../css/styles_admin.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2" crossorigin="anonymous"></script>
<script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js"></script>
<style>
  canvas { max-height: 250px !important; }
</style>
</head>
<body class="sb-nav-fixed">

<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
  <a class="navbar-brand ps-3 fw-bold" href="index.php">Mama Dimsum Office</a>
  <button class="btn btn-link btn-sm me-4" id="sidebarToggle"><i class="fas fa-bars"></i></button>
</nav>

<div id="layoutSidenav">
  <div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark">
      <div class="sb-sidenav-menu">
        <div class="nav">
          <a class="nav-link" href="index.php"><div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>Dashboard</a>
          <a class="nav-link" href="kelola_produk.php"><div class="sb-nav-link-icon"><i class="fas fa-box"></i></div>Kelola Produk</a>
          <a class="nav-link" href="kelola_pemesanan.php"><div class="sb-nav-link-icon"><i class="fas fa-bag-shopping"></i></div>Kelola Pemesanan</a>
          <a class="nav-link" href="kelola_pengiriman.php"><div class="sb-nav-link-icon"><i class="fas fa-truck"></i></div>Kelola Pengiriman</a>
          <a class="nav-link" href="kelola_riwayat.php"><div class="sb-nav-link-icon"><i class="fas fa-clock-rotate-left"></i></div>Daftar Riwayat Pemesanan</a>
          <a class="nav-link active" href="rekap_penghasilan.php"><div class="sb-nav-link-icon"><i class="fas fa-chart-line"></i></div>Rekap Penghasilan</a>
          <div class="sb-sidenav-menu-heading">Lainnya</div>
          <a class="nav-link" href="logout_admin.php"><div class="sb-nav-link-icon"><i class="fas fa-sign-out-alt"></i></div>Logout</a>
        </div>
      </div>
      <div class="sb-sidenav-footer"><div class="small">Login sebagai:</div>Admin Mama Dimsum</div>
    </nav>
  </div>

  <div id="layoutSidenav_content">
    <main class="container-fluid px-4 mt-4">
      <h3 class="mb-4">💰 Rekap Penghasilan</h3>

      <!-- Filter -->
      <form method="get" class="row g-3 mb-4">
        <div class="col-md-3">
          <label class="form-label fw-bold">Tanggal</label>
          <input type="date" name="tanggal" class="form-control" value="<?= $filter_tanggal; ?>">
        </div>
        <div class="col-md-3">
          <label class="form-label fw-bold">Bulan</label>
          <input type="month" name="bulan" class="form-control" value="<?= $filter_bulan; ?>">
        </div>
        <div class="col-md-3 align-self-end">
          <button class="btn btn-primary w-100">Terapkan Filter</button>
        </div>
      </form>

      <!-- Ringkasan -->
      <div class="row mb-4">
        <div class="col-md-6">
          <div class="card bg-primary text-white shadow-sm">
            <div class="card-body">
              <h6>Pendapatan Hari Ini (<?= date('d M Y', strtotime($filter_tanggal)); ?>)</h6>
              <h4 class="fw-bold">Rp <?= number_format($harian, 0, ',', '.'); ?></h4>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card bg-success text-white shadow-sm">
            <div class="card-body">
              <h6>Pendapatan Bulan Ini (<?= date('F Y', strtotime($filter_bulan.'-01')); ?>)</h6>
              <h4 class="fw-bold">Rp <?= number_format($bulanan, 0, ',', '.'); ?></h4>
            </div>
          </div>
        </div>
      </div>

      <!-- Grafik -->
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-dark text-white fw-bold">Grafik Pendapatan Bulanan (<?= $tahun_filter; ?>)</div>
        <div class="card-body">
          <canvas id="grafikPendapatan"></canvas>
        </div>
      </div>

      <!-- Tabel -->
      <div class="card shadow-sm">
        <div class="card-header bg-dark text-white fw-bold">Detail Transaksi (Maks 10 Data Terbaru)</div>
        <div class="card-body">
          <table id="tabelData" class="table table-striped table-bordered text-center align-middle">
            <thead class="table-dark">
              <tr>
                <th>No</th><th>Kode Pesanan</th><th>Nama Pemesan</th><th>Tanggal</th>
                <th>Jumlah</th><th>Total Harga</th><th>Metode Pembayaran</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no=1;
              if (mysqli_num_rows($q_data)>0) {
                while($r=mysqli_fetch_assoc($q_data)){
                  echo "<tr>
                    <td>{$no}</td>
                    <td>{$r['kode_pemesanan']}</td>
                    <td>{$r['nama_pemesan']}</td>
                    <td>".date('d/m/Y',strtotime($r['tanggal_pemesanan']))."</td>
                    <td>{$r['jumlah']}</td>
                    <td>Rp ".number_format($r['total_harga'],0,',','.')."</td>
                    <td>{$r['metode_pembayaran']}</td>
                  </tr>";
                  $no++;
                }
              } else echo "<tr><td colspan='7' class='text-muted'>Belum ada transaksi selesai.</td></tr>";
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </main>
  </div>
</div>

<!-- Chart.js -->
<script>
const ctx = document.getElementById('grafikPendapatan');
const data = <?= json_encode($grafik); ?>;

new Chart(ctx, {
  type: 'bar',
  data: {
    labels: data.map(d => d.label),
    datasets: [{
      label: 'Total Pendapatan (Rp)',
      data: data.map(d => d.total),
      borderColor: '#007bff',
      backgroundColor: 'rgba(0,123,255,0.4)',
      borderWidth: 2,
      borderRadius: 5
    }]
  },
  options: {
    responsive: true,
    plugins: { legend: { display: false } },
    scales: { y: { beginAtZero: true } }
  }
});
</script>

<!-- Pagination -->
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
<script>
new simpleDatatables.DataTable("#tabelData", {
  perPage: 10,
  perPageSelect: false,
  searchable: false,
  fixedHeight: true
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
