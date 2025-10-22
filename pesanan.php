<?php
require 'function.php';

// Pastikan session user
if (!isset($_SESSION['id_pembeli'])) {
    header("Location: login.php");
    exit;
}
$id_pembeli = $_SESSION['id_pembeli'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Pesanan - Mama Dimsum</title>
  <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
  <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
  <link href="css/styles_index.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.css" rel="stylesheet" />
</head>
<body>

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
        <li class="nav-item"><a class="nav-link active" href="pesanan.php">Pesanan</a></li>
        <li class="nav-item"><a class="nav-link" href="pengiriman.php">Pengiriman</a></li>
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

<!-- HEADER -->
<section style="background-color:#a40e1b; padding-top:100px; padding-bottom:40px;">
  <div class="container text-center text-white">
    <h2 class="fw-bold mb-2">Pesanan Kamu</h2>
    <p class="text-light">Lihat dan pantau status pesananmu di bawah ini 👇</p>
  </div>
</section>

<section>
<div style="background-color:#fff; padding:60px 0;">
  <div class="container">
    <div class="bg-white rounded-4 shadow p-4">
      <div class="table-responsive">
        <table id="tabelPesanan" class="table table-bordered table-hover align-middle text-center mb-0">
          <thead class="text-white" style="background-color:#343a40;">
            <tr>
              <th>No</th>
              <th>Kode Pesanan</th>
              <th>Nama</th>
              <th>No HP</th>
              <th>Pesanan</th>
              <th>Total</th>
              <th>Metode</th>
              <th>Alamat</th>
              <th>Catatan</th>
              <th>Tanggal</th>
              <th>Status Pembayaran</th>
              <th>Status Pemesanan</th>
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
                AND p.status_pemesanan NOT IN ('Selesai', 'Dikirim')
              GROUP BY p.id_pemesanan
              ORDER BY p.tanggal_pemesanan DESC
            ");
            $no = 1;
            $modals = '';
            if (mysqli_num_rows($q) == 0) {
              echo '<tr><td colspan="12" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>';
            } else {
              while ($row = mysqli_fetch_assoc($q)) {
                $id_p = $row['id_pemesanan'];
            ?>
              <tr>
                <td><?= $no++; ?></td>
                <td><strong><?= htmlspecialchars($row['kode_pemesanan']); ?></strong></td>
                <td><?= htmlspecialchars($row['nama_pemesan']); ?></td>
                <td><?= htmlspecialchars($row['nomor_telepon']); ?></td>
                <td><?= $row['daftar_produk']; ?></td>
                <td class="text-end fw-bold text-success">Rp <?= number_format($row['total_harga'],0,',','.'); ?></td>
                <td><?= htmlspecialchars($row['metode_pembayaran']); ?></td>
                <td><?= htmlspecialchars($row['alamat']); ?></td>
                <td><?= htmlspecialchars($row['catatan']); ?></td>
                <td><?= date('d/m/Y', strtotime($row['tanggal_pemesanan'])); ?></td>
                <td>
                  <?php
                  if ($row['status_pembayaran'] === 'Belum Bayar' && $row['metode_pembayaran'] !== 'Bayar di Tempat') {
                    echo '<button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#tagihanModal'.$id_p.'">Bayar Sekarang</button>';
                    ob_start(); ?>
                    <div class="modal fade" id="tagihanModal<?= $id_p; ?>" tabindex="-1" aria-labelledby="tagihanLabel<?= $id_p; ?>" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content" style="border-radius:12px;">
                          <div class="modal-header bg-dark text-white">
                            <h5 class="modal-title">Bayar Pesanan #<?= htmlspecialchars($row['kode_pemesanan']); ?></h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                          </div>
                          <div class="modal-body">
                            <p><strong>Nama Produk:</strong> <?= htmlspecialchars($row['daftar_produk']); ?></p>
                            <p><strong>Total:</strong> 
                              <span class="text-success fw-bold">Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></span>
                            </p>
                            <p><strong>Metode:</strong> <?= htmlspecialchars($row['metode_pembayaran']); ?></p>
                            <hr>

                            <!-- Tombol Bayar via Midtrans -->
                            <button type="button" 
                              class="btn btn-sm btn-outline-primary w-100 fw-semibold"
                              onclick="bayarMidtrans('<?= $row['kode_pemesanan']; ?>', <?= $row['total_harga']; ?>, '<?= $row['metode_pembayaran']; ?>')">
                              <i class="bi bi-credit-card"></i> Bayar Sekarang
                            </button>

                          </div>
                        </div>
                      </div>
                    </div>
                    <?php
                    $modals .= ob_get_clean();
                  } elseif ($row['status_pembayaran'] === 'Sudah Bayar') {
                    echo '<span class="badge bg-success">Sudah Bayar</span>';
                  } elseif ($row['metode_pembayaran'] === 'Bayar di Tempat') {
                    echo '<span class="badge bg-info text-dark">COD</span>';
                  } else {
                    echo '<span class="badge bg-secondary">Belum di Cek Admin</span>';
                  }
                  ?>
                </td>
                <td>
                  <?php
                  switch ($row['status_pemesanan']) {
                    case 'Menunggu Konfirmasi':
                      echo '<span class="badge bg-warning text-dark">Menunggu</span>'; break;
                    case 'Diproses':
                      echo '<span class="badge bg-primary">Diproses</span>'; break;
                    case 'Dikirim':
                      echo '<span class="badge bg-info text-dark">Dikirim</span>'; break;
                    case 'Selesai':
                      echo '<span class="badge bg-success">Selesai</span>'; break;
                    default:
                      echo '<span class="badge bg-secondary">Belum Cek</span>';
                  }
                  ?>
                </td>
              </tr>
            <?php } } ?>
          </tbody>
        </table>
      </div>
      <?= $modals; ?>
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

<script>
new simpleDatatables.DataTable("#tabelPesanan", {
  perPage: 10,
  perPageSelect: false,
  searchable: true,
  fixedHeight: true
});
</script>

<!-- MIDTRANS -->
<script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="Mid-client-XXXXXXX"></script>
<script>
function bayarMidtrans(kodePesanan, total, metode) {
  fetch('bayar_midtrans.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({ kodePesanan: kodePesanan, total: total, metode: metode })
  })
  .then(res => res.json())
  .then(data => {
    if (data.snapToken) {
      snap.pay(data.snapToken, {
        onSuccess: function(result){ 
  alert('Pembayaran sukses!');
  // Tunggu callback Midtrans selesai masuk
  setTimeout(() => {
    location.reload();
  }, 3000); // reload setelah 3 detik
},
        onPending: function(result){ alert('Menunggu konfirmasi pembayaran.'); },
        onError: function(result){ alert('Terjadi kesalahan saat pembayaran.'); }
      });
    } else {
      alert('Gagal mendapatkan token pembayaran: ' + (data.error || 'Tidak diketahui'));
    }
  })
  .catch(err => alert('Koneksi gagal: ' + err.message));
}
</script>

</body>
</html>
