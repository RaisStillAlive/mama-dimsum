<?php
require 'function.php';

// pastikan login
if (!isset($_SESSION['log'])) {
  $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
  header("Location: login.php");
  exit;
}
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
  <title>Riwayat Pemesanan - Mama Dimsum</title>
  <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
  <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
  <link href="css/styles_index.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.css" rel="stylesheet" />
  <style>
    .star-rating {
  direction: rtl; /* kanan ke kiri */
  display: inline-flex;
  justify-content: center;
  width: 100%;
  text-align: center;
  gap: 5px; /* kasih jarak antar bintang biar rapi */
}

.star-rating input {
  display: none;
}

.star-rating label {
  font-size: 25px;
  color: #ccc;
  cursor: pointer;
  transition: 0.2s;
}

/* Warna bintang aktif */
.star-rating input:checked ~ label {
  color: #ffcc00;
}

/* Hover dari kanan ke kiri */
.star-rating label:hover,
.star-rating label:hover ~ label {
  color: #ffcc00;
}

  </style>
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
        <li class="nav-item"><a class="nav-link" href="pengiriman.php">Pengiriman</a></li>
        <li class="nav-item"><a class="nav-link active" href="riwayat_pemesanan.php">Riwayat</a></li>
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
    <h2 class="fw-bold mb-2">Riwayat Pemesanan</h2>
    <p class="text-light">Lihat dan beri ulasan untuk pesananmu 🍜</p>
  </div>
</section>

<section>
<div style="background-color:#fff; padding:60px 0;">
  <div class="container">
    <div class="bg-white rounded-4 shadow p-4">
      <div class="table-responsive">
        <table id="tabelRiwayat" class="table table-bordered table-hover align-middle text-center mb-0">
          <thead class="text-white" style="background-color:#343a40;">
            <tr>
              <th>No</th>
              <th>Kode Pesanan</th>
              <th>Daftar Produk</th>
              <th>Total Harga</th>
              <th>Status</th>
              <th>Tanggal Pemesanan</th>
              <th>Ulasan</th>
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
                AND p.status_pemesanan = 'Selesai'
              GROUP BY p.id_pemesanan
              ORDER BY p.tanggal_pemesanan DESC
            ");
            $no = 1; $modals = '';
            if (mysqli_num_rows($q) == 0) {
              echo '<tr><td colspan="7" class="text-center text-muted py-4">Belum ada riwayat pesanan.</td></tr>';
            } else {
              while ($row = mysqli_fetch_assoc($q)) {
                $idp = $row['id_pemesanan'];
                $cek_all = mysqli_query($conn, "
                  SELECT COUNT(*) AS total_produk,
                         SUM(CASE WHEN r.id_riwayat IS NOT NULL THEN 1 ELSE 0 END) AS sudah_ulasan
                  FROM pemesanan_detail d
                  LEFT JOIN riwayat_pemesanan r 
                    ON r.id_produk = d.id_produk AND r.id_pembeli = '$id_pembeli' AND r.id_pemesanan = '$idp'
                  WHERE d.id_pemesanan = '$idp'
                ");
                $cek = mysqli_fetch_assoc($cek_all);
            ?>
              <tr>
                <td><?= $no++; ?></td>
                <td><strong><?= htmlspecialchars($row['kode_pemesanan']); ?></strong></td>
                <td class="text-start"><?= $row['daftar_produk']; ?></td>
                <td class="text-end text-success fw-bold">Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                <td><span class="badge bg-success">Selesai</span></td>
                <td><?= date('d/m/Y', strtotime($row['tanggal_pemesanan'])); ?></td>
                <td>
                  <?php if ($cek['total_produk'] == $cek['sudah_ulasan']) { ?>
                    <span class="text-success fw-semibold">Sudah diberi ulasan</span>
                  <?php } else { ?>
                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#ulasan<?= $idp; ?>">Beri Ulasan</button>
                  <?php } ?>
                </td>
              </tr>
            <?php
              ob_start(); ?>
              <div class="modal fade" id="ulasan<?= $idp; ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title">Ulasan Pesanan <?= htmlspecialchars($row['kode_pemesanan']); ?></h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                      <?php
                      $produkQ = mysqli_query($conn, "
                        SELECT d.id_produk, pr.nama_produk
                        FROM pemesanan_detail d
                        JOIN produk pr ON d.id_produk = pr.id_produk
                        WHERE d.id_pemesanan = '$idp'
                      ");
                      while ($pr = mysqli_fetch_assoc($produkQ)) {
                        $id_produk = $pr['id_produk'];
                        $cek_r = mysqli_query($conn, "
                          SELECT rating, komentar FROM riwayat_pemesanan 
                          WHERE id_pemesanan='$idp' AND id_produk='$id_produk' AND id_pembeli='$id_pembeli'
                        ");
                        $rated = mysqli_fetch_assoc($cek_r);
                      ?>
                        <form method="post" action="simpan_rating.php" class="mb-4">
                          <input type="hidden" name="id_pemesanan" value="<?= $idp; ?>">
                          <input type="hidden" name="id_produk" value="<?= $id_produk; ?>">
                          <h6><?= htmlspecialchars($pr['nama_produk']); ?></h6>
                          <?php if ($rated) { ?>
                            <div class="alert alert-success py-2 text-center small mb-2">
                              Sudah diberi ulasan<br>
                              Rating: <?= str_repeat("⭐", (int)$rated['rating']); ?><br>
                              <em>"<?= htmlspecialchars($rated['komentar']); ?>"</em>
                            </div>
                          <?php } else { ?>
                            <div class="mb-2 text-center star-rating">
  <?php for ($i = 5; $i >= 1; $i--): ?>
  <input type="radio" id="star<?= $i.'-'.$idp.'-'.$pr['id_produk']; ?>" name="rating" value="<?= $i ?>" required>
  <label for="star<?= $i.'-'.$idp.'-'.$pr['id_produk']; ?>">★</label>
<?php endfor; ?>
</div>

                            <textarea name="komentar" class="form-control mb-2" placeholder="Tulis komentar kamu..." required></textarea>
                            <div class="text-end">
                              <button type="submit" class="btn btn-primary btn-sm">Kirim</button>
                            </div>
                          <?php } ?>
                        </form>
                      <?php } ?>
                    </div>
                  </div>
                </div>
              </div>
              <?php $modals .= ob_get_clean();
            } } ?>
          </tbody>
        </table>
      </div>
      <?= $modals; ?>
    </div>
  </div>
</div>
</section>

<!-- Footer -->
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
<script>
new simpleDatatables.DataTable("#tabelRiwayat", {
  perPage: 10,
  perPageSelect: false,
  searchable: true,
  fixedHeight: true
});
</script>
</body>
</html>
