<?php
require 'function.php';

// Pastikan user login
if (!isset($_SESSION['id_pembeli'])) {
    header("Location: login.php");
    exit;
}

$id_pembeli = $_SESSION['id_pembeli'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Pengiriman - Mama Dimsum</title>
  <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
  <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
  <link href="css/styles_index.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.css" rel="stylesheet" />
</head>

<body id="page-top">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">Mama Dimsum</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarResponsive">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="pemesanan.php">Keranjang</a></li>
        <li class="nav-item"><a class="nav-link" href="pesanan.php">Pesanan</a></li>
        <li class="nav-item"><a class="nav-link active" href="pengiriman.php">Pengiriman</a></li>
        <li class="nav-item"><a class="nav-link" href="riwayat_pemesanan.php">Riwayat</a></li>
        <li class="nav-item"><a class="nav-link" href="tentangkami.php">Tentang Kami</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="userDropdown" data-bs-toggle="dropdown">Akun</a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
            <li><a class="dropdown-item" href="profil.php">Profil</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="logout.php">Log Out</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Header -->
<section style="background-color:#a40e1b; padding-top:100px; padding-bottom:40px;">
  <div class="container text-center text-white">
    <h2 class="fw-bold mb-2">Status Pengiriman</h2>
    <p class="text-light">Lacak pesananmu yang sedang dikirim 📦</p>
  </div>
</section>

<section>
<!-- Konten -->
<div style="background-color:#fff; padding:60px 0;">
  <div class="container">
    <div class="bg-white rounded-4 shadow p-4">
      <div class="table-responsive">
        <table id="tabelPengiriman" class="table table-bordered table-hover align-middle text-center mb-0">
          <thead class="text-white" style="background-color:#343a40;">
            <tr>
              <th>No</th>
              <th>Kode Pesanan</th>
              <th>Nama Pemesan</th>
              <th>Produk</th>
              <th>Alamat</th>
              <th>Total Harga</th>
              <th>Status Pengiriman</th>
              <th>Tanggal Pemesanan</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $q = mysqli_query($conn, "
              SELECT 
                p.*, 
                GROUP_CONCAT(CONCAT(pr.nama_produk, ' (', d.jumlah, 'x)') SEPARATOR '<br>') AS daftar_produk
              FROM pemesanan p
              LEFT JOIN pemesanan_detail d ON p.id_pemesanan = d.id_pemesanan
              LEFT JOIN produk pr ON d.id_produk = pr.id_produk
              WHERE p.id_pembeli = '$id_pembeli' 
                AND p.status_pemesanan = 'Dikirim'
              GROUP BY p.id_pemesanan
              ORDER BY p.tanggal_pemesanan DESC
            ");
            $no = 1;
            if (mysqli_num_rows($q) == 0) {
              echo '<tr><td colspan="8" class="text-center text-muted py-4">Belum ada pengiriman aktif.</td></tr>';
            } else {
              while ($row = mysqli_fetch_assoc($q)) {
            ?>
              <tr>
                <td><?= $no++; ?></td>
                <td><strong><?= htmlspecialchars($row['kode_pemesanan']); ?></strong></td>
                <td><?= htmlspecialchars($row['nama_pemesan']); ?></td>
                <td><?= $row['daftar_produk']; ?></td>
                <td><?= htmlspecialchars($row['alamat']); ?></td>
                <td class="text-end fw-bold text-success">Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                <td>
                  <?php
                  if ($row['status_pemesanan'] === 'Diproses') {
                    echo '<span class="badge bg-warning text-dark">Sedang Diproses</span>';
                  } elseif ($row['status_pemesanan'] === 'Dikirim') {
                    echo '<span class="badge bg-info text-dark">Sedang Dikirim</span>';
                  } else {
                    echo '<span class="badge bg-secondary">-</span>';
                  }
                  ?>
                </td>
                <td><?= date('d/m/Y', strtotime($row['tanggal_pemesanan'])); ?></td>
              </tr>
            <?php } } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
</section>

<!-- FOOTER -->
<footer class="text-white mt-5" style="background: linear-gradient(180deg, #1b1b1b, #111);">
  <div class="container py-5">
    <div class="row gy-4">
      <div class="col-lg-4 col-md-6">
        <h4 class="fw-bold mb-3" style="color: #ffcc00;">
          <i class="bi bi-cup-hot-fill me-2"></i>Mama Dimsum
        </h4>
        <p class="text-light small">
          Nikmati dimsum hangat dan lembut setiap hari.  
          Pesan dengan mudah, bayar fleksibel, dan rasakan sensasi oriental yang otentik!
        </p>
      </div>
      <div class="col-lg-4 col-md-6"></div>
      <div class="col-lg-4 col-md-12">
        <h5 class="fw-bold mb-3" style="color: #ffcc00;">Hubungi Kami</h5>
        <ul class="list-unstyled text-light small">
          <li class="mb-2"><i class="bi bi-geo-alt-fill text-warning me-2"></i> Cijeruk, Kab. Bogor, Jawa Barat</li>
          <li><i class="bi bi-envelope-fill text-warning me-2"></i> support@mamadimsum.id</li>
        </ul>
        <a href="https://wa.me/6285890079809" target="_blank" class="btn btn-outline-success mt-3 w-100 fw-semibold">
          <i class="fab fa-whatsapp"></i> Hubungi via WhatsApp
        </a>
      </div>
    </div>
  </div>
  <div class="text-center py-3 mt-4 border-top border-secondary" style="background-color:#0d0d0d;">
    <small>© <?= date('Y'); ?> <strong style="color:#ffcc00;">Mama Dimsum</strong> • All Rights Reserved</small>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>

<!-- 🟢 Aktifkan fitur Search & Pagination -->
<script>
new simpleDatatables.DataTable("#tabelPengiriman", {
  perPage: 10,
  perPageSelect: false,
  searchable: true,
  fixedHeight: true
});
</script>

<script src="https://www.gstatic.com/dialogflow-console/fast/messenger/bootstrap.js?v=1"></script>
<df-messenger
  intent="WELCOME"
  chat-title="Bot Mama Dimsum"
  agent-id="13dda92a-cdd9-4430-b225-e1c0ef1ddf74"
  language-code="en"
></df-messenger>

</body>
</html>
