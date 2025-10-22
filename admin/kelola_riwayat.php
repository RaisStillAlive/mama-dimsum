<?php
require '../function.php';

// === Filter & Search ===
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$filter_rating = isset($_GET['rating']) && is_numeric($_GET['rating']) ? (int)$_GET['rating'] : 0;

// === Pagination ===
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// === Query utama ===
$where = "WHERE 1";
if ($search != '') {
  $where .= " AND (
    p.kode_pemesanan LIKE '%$search%' 
    OR u.nama_pembeli LIKE '%$search%' 
    OR pr.nama_produk LIKE '%$search%' 
    OR r.komentar LIKE '%$search%'
  )";
}
if ($filter_rating > 0) {
  $where .= " AND r.rating = '$filter_rating'";
}

// === Hitung total data ===
$total_query = mysqli_query($conn, "
  SELECT COUNT(r.id_riwayat) AS total
  FROM riwayat_pemesanan r
  JOIN pemesanan p ON r.id_pemesanan = p.id_pemesanan
  JOIN produk pr ON r.id_produk = pr.id_produk
  JOIN user_pembeli u ON r.id_pembeli = u.id_pembeli
  $where
");
$total_data = mysqli_fetch_assoc($total_query)['total'] ?? 0;
$total_page = max(1, ceil($total_data / $limit));

// === Ambil data dengan limit ===
$riwayat = mysqli_query($conn, "
  SELECT 
      r.*, 
      p.kode_pemesanan, 
      u.nama_pembeli,
      pr.nama_produk,
      d.harga_satuan,
      d.jumlah,
      (d.harga_satuan * d.jumlah) AS harga_produk,
      p.tanggal_pemesanan
  FROM riwayat_pemesanan r
  JOIN pemesanan p ON r.id_pemesanan = p.id_pemesanan
  JOIN pemesanan_detail d ON d.id_pemesanan = p.id_pemesanan AND d.id_produk = r.id_produk
  JOIN produk pr ON r.id_produk = pr.id_produk
  JOIN user_pembeli u ON r.id_pembeli = u.id_pembeli
  $where
  ORDER BY r.tanggal_selesai DESC
  LIMIT $limit OFFSET $offset
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Kelola Riwayat Pemesanan - Admin</title>
  <link href="../css/styles_admin.css" rel="stylesheet" />
  <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
  <style>
    .table-sm td, .table-sm th { padding: 6px 8px !important; vertical-align: middle; }
    .table img { border-radius: 6px; object-fit: cover; }
    .text-start { text-align: left !important; }
    .pagination { justify-content: center; margin-top: 15px; }
  </style>
</head>

<body class="sb-nav-fixed">

<!-- 🔹 Navbar -->
<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
  <a class="navbar-brand ps-3" href="index.php">Mama Dimsum Office</a>
  <button class="btn btn-link btn-sm order-1 order-lg-0 me-4" id="sidebarToggle">
    <i class="fas fa-bars"></i>
  </button>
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
          <a class="nav-link active" href="kelola_riwayat.php"><div class="sb-nav-link-icon"><i class="fas fa-clock-rotate-left"></i></div>Daftar Riwayat Pemesanan</a>
          <a class="nav-link" href="rekap_penghasilan.php"><div class="sb-nav-link-icon"><i class="fas fa-chart-line"></i></div>Rekap Penghasilan</a>
          <div class="sb-sidenav-menu-heading">Lainnya</div>
          <a class="nav-link" href="logout_admin.php"><div class="sb-nav-link-icon"><i class="fas fa-sign-out-alt"></i></div>Logout</a>
        </div>
      </div>
      <div class="sb-sidenav-footer">
        <div class="small">Login sebagai:</div>Admin Mama Dimsum
      </div>
    </nav>
  </div>

  <div id="layoutSidenav_content">
    <main class="container-fluid px-4 mt-4">
      <h3>Riwayat Pemesanan</h3>
      <p class="text-muted mb-3">Daftar semua pesanan yang telah diselesaikan oleh pembeli.</p>

      <!-- 🔍 Filter dan Search -->
      <form method="get" class="row g-2 mb-3">
        <div class="col-md-5">
          <input type="text" name="search" value="<?= htmlspecialchars($search); ?>" class="form-control" placeholder="Cari nama, produk, kode pesanan, atau komentar...">
        </div>
        <div class="col-md-3">
          <select name="rating" class="form-select">
            <option value="">Semua Rating</option>
            <?php for ($i=5; $i>=1; $i--): ?>
              <option value="<?= $i; ?>" <?= ($filter_rating==$i)?'selected':''; ?>><?= $i; ?> ⭐</option>
            <?php endfor; ?>
          </select>
        </div>
        <div class="col-md-2">
          <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i> Filter</button>
        </div>
        <div class="col-md-2">
          <a href="kelola_riwayat.php" class="btn btn-secondary w-100"><i class="fas fa-rotate-left"></i> Reset</a>
        </div>
      </form>

      <!-- 🔹 Tabel -->
      <div class="table-responsive mt-3 shadow rounded-3 bg-white p-3">
        <table class="table table-bordered table-striped align-middle text-center table-sm">
          <thead class="text-white" style="background-color:#343a40;">
            <tr>
              <th>No</th>
              <th>Kode Pesanan</th>
              <th>Nama Pembeli</th>
              <th>Produk</th>
              <th>Total Harga</th>
              <th>Tanggal Pesan</th>
              <th>Tanggal Selesai</th>
              <th>Rating</th>
              <th>Komentar</th>
            </tr>
          </thead>
          <tbody>
          <?php
          $no = $offset + 1;
          if (mysqli_num_rows($riwayat) === 0) {
              echo '<tr><td colspan="9" class="text-center text-muted py-4">Belum ada riwayat pemesanan.</td></tr>';
          } else {
              while ($r = mysqli_fetch_assoc($riwayat)) {
          ?>
            <tr>
  <td><?= $no++; ?></td>
  <td><strong><?= htmlspecialchars($r['kode_pemesanan']); ?></strong></td>
  <td><?= htmlspecialchars($r['nama_pembeli']); ?></td>
  <td class="text-start"><?= htmlspecialchars($r['nama_produk']); ?></td>
  <td class="text-success fw-bold">
    Rp <?= number_format($r['harga_produk'], 0, ',', '.'); ?> 
    <small class="text-muted">(<?= $r['jumlah']; ?>x)</small>
  </td>
  <td><?= date('d/m/Y H:i', strtotime($r['tanggal_pemesanan'])); ?></td>
  <td><?= !empty($r['tanggal_selesai']) ? date('d/m/Y H:i', strtotime($r['tanggal_selesai'])) : '<span class="text-muted">-</span>'; ?></td>
  <td>
    <?php 
      if (!empty($r['rating'])) {
        for ($i = 1; $i <= 5; $i++) {
          echo $i <= $r['rating'] ? '⭐' : '☆';
        }
      } else {
        echo '<span class="text-muted">Belum ada</span>';
      }
    ?>
  </td>
  <td><?= !empty($r['komentar']) ? htmlspecialchars($r['komentar']) : '<span class="text-muted">-</span>'; ?></td>
</tr>

          <?php } } ?>
          </tbody>
        </table>
      </div>

      <!-- 🔸 Pagination -->
      <nav>
        <ul class="pagination mt-3">
          <?php for ($i=1; $i<=$total_page; $i++): ?>
            <li class="page-item <?= ($i==$page)?'active':''; ?>">
              <a class="page-link" href="?page=<?= $i; ?>&search=<?= urlencode($search); ?>&rating=<?= urlencode($filter_rating); ?>"><?= $i; ?></a>
            </li>
          <?php endfor; ?>
        </ul>
      </nav>
    </main>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../js/scripts_admin.js"></script>
</body>
</html>
