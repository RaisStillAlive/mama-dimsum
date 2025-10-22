<?php
require 'function.php';

// 🧭 PENCARIAN PRODUK
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// 📄 PAGINATION SETUP
$limit = 6; // tampilkan 6 produk per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// 🧮 HITUNG TOTAL PRODUK
$where = $search ? "WHERE pr.nama_produk LIKE '%$search%' OR pr.deskripsi LIKE '%$search%'" : "";
$total_produk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM produk pr $where"))['total'];
$total_halaman = ceil($total_produk / $limit);

// 🛍️ AMBIL PRODUK DARI DATABASE
$produk = mysqli_query($conn, "
  SELECT 
    pr.*, 
    COALESCE(ROUND(AVG(r.rating), 1), 0) AS avg_rating,
    COUNT(r.rating) AS total_rating
  FROM produk pr
  LEFT JOIN pemesanan_detail d ON pr.id_produk = d.id_produk
  LEFT JOIN pemesanan p ON d.id_pemesanan = p.id_pemesanan
  LEFT JOIN riwayat_pemesanan r ON p.id_pemesanan = r.id_pemesanan
  $where
  GROUP BY pr.id_produk
  ORDER BY pr.id_produk DESC
  LIMIT $limit OFFSET $offset
");

?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Mama Dimsum</title>
  <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
  <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
  <link href="css/styles_index.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    header.masthead {
      background-color: #a40e1b;
      padding: 120px 0 80px;
      text-align: center;
      color: white;
    }
    .card {
      border: none;
      transition: all 0.3s ease;
      border-radius: 10px;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 16px rgba(0,0,0,0.15);
    }
    .review-box {
      background-color: #f8f9fa;
      border-left: 3px solid #ffc107;
      border-radius: 5px;
      padding: 8px 10px;
      margin-bottom: 8px;
      text-align: left;
    }
    .pagination .page-link {
      color: #a40e1b;
      font-weight: 600;
    }
    .pagination .page-item.active .page-link {
      background-color: #a40e1b;
      border-color: #a40e1b;
      color: white;
    }
    
    /* Biar deskripsi modal rata kiri */
  .modal-body p {
    text-align: left;
    white-space: pre-line; /* biar baris baru tetap tampil */
  }

  /* Biar isi modal bisa discroll kalau terlalu tinggi */
  .modal-body {
    max-height: 70vh; /* batasi tinggi modal */
    overflow-y: auto; /* aktifkan scroll vertikal */
    text-align: left;
  }
   /* Box deskripsi di modal */
  .desc-box {
    border: 1px solid #ddd;
    border-radius: 8px;
    background-color: #fafafa;
    padding: 10px 14px;
    text-align: left;
    max-height: 120px; /* tinggi box deskripsi */
    overflow-y: auto;  /* scroll hanya untuk teks deskripsi */
    font-size: 0.95rem;
    line-height: 1.5;
  }

  .desc-box::-webkit-scrollbar {
    width: 6px;
  }

  .desc-box::-webkit-scrollbar-thumb {
    background-color: #ccc;
    border-radius: 10px;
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
          <li class="nav-item"><a class="nav-link active" href="index.php">Beranda</a></li>
          <li class="nav-item"><a class="nav-link" href="pemesanan.php">Keranjang</a></li>
          <li class="nav-item"><a class="nav-link" href="pesanan.php">Pesanan</a></li>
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

  <!-- Header -->
  <header class="masthead">
    <div class="container">
      <h2 class="fw-bold">Kami menyediakan berbagai dimsum lezat</h2>
      <p class="text-light small">Hangat, lembut, dan siap memanjakan lidahmu 🍜</p>
    </div>
  </header>

  <!-- Produk -->
  <section class="page-section bg-light py-5">
    <div class="container">

      <!-- 🔍 PENCARIAN PRODUK -->
      <form method="get" class="mb-5 text-center">
        <div class="input-group w-50 mx-auto">
          <input type="text" name="search" class="form-control" placeholder="Cari dimsum favoritmu..." value="<?= htmlspecialchars($search); ?>">
          <button class="btn btn-danger" type="submit"><i class="bi bi-search"></i> Cari</button>
        </div>
      </form>

      <div class="text-center mb-5">
        <h2 class="fw-bold text-dark">Menu Dimsum Kami</h2>
        <p class="text-muted"><?= $search ? "Hasil pencarian untuk '<b>$search</b>'" : "Pilih menu favoritmu dan pesan sekarang!"; ?></p>
      </div>

      <div class="row justify-content-center">
        <?php if (mysqli_num_rows($produk) > 0): ?>
          <?php while ($p = mysqli_fetch_assoc($produk)) { ?>
            <div class="col-lg-4 col-md-6 mb-4">
  <div class="card h-100 shadow-sm">
    <img src="uploads/<?= $p['gambar_produk'] ?>" class="card-img-top rounded-top" alt="<?= $p['nama_produk'] ?>" style="max-height:250px; object-fit:cover;">
    <div class="card-body d-flex flex-column">
      <h5 class="card-title mb-1"><?= htmlspecialchars($p['nama_produk']); ?></h5>

      <p class="mb-1">
        <?php if ($p['avg_rating'] > 0): ?>
          <span class="text-warning">
            <?php for ($i = 1; $i <= 5; $i++): ?>
              <?= $i <= round($p['avg_rating']) ? '⭐' : '☆'; ?>
            <?php endfor; ?>
          </span>
          <small class="text-muted">(<?= $p['avg_rating']; ?>/5)</small>
        <?php else: ?>
          <small class="text-muted">Belum ada rating</small>
        <?php endif; ?>
      </p>

      <hr>
      <p class="text-muted small mb-1"><strong>Harga:</strong> Rp <?= number_format($p['harga'], 0, ',', '.'); ?></p>
      <p class="text-muted small mb-2"><strong>Stok:</strong> <?= $p['stok'] > 0 ? $p['stok'] : '<span class="text-danger">Habis</span>'; ?></p>
      <p class="text-truncate small"><?= htmlspecialchars($p['deskripsi']); ?></p>
      <small class="text-muted">(<?= $p['avg_rating']; ?>/5 dari <?= $p['total_rating']; ?> ulasan)</small>
          <br>
      <div class="mt-auto d-flex justify-content-between align-items-center">
        <?php if ($p['stok'] > 0): ?>
          <button class="btn btn-primary btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#beliModal<?= $p['id_produk'] ?>">
            <i class="bi bi-cart"></i>
          </button>
        <?php else: ?>
          <button class="btn btn-secondary btn-sm fw-semibold" disabled>Stok Habis</button>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- Modal Pembelian Produk -->
<div class="modal fade" id="beliModal<?= $p['id_produk'] ?>" tabindex="-1" aria-labelledby="beliLabel<?= $p['id_produk'] ?>" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><?= htmlspecialchars($p['nama_produk']); ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body text-center">
        <img src="uploads/<?= $p['gambar_produk'] ?>" class="img-fluid mb-3 rounded" alt="<?= $p['nama_produk'] ?>" style="max-height:400px; object-fit:cover;">
        <div class="desc-box"><?= nl2br(htmlspecialchars($p['deskripsi'])); ?></div>
        
        <p><strong>Harga:</strong> Rp <?= number_format($p['harga'], 0, ',', '.'); ?></p>
        <p><strong>Stok Tersedia:</strong> <?= $p['stok']; ?></p>
        <hr>

        <div class="d-flex justify-content-center align-items-center gap-3 mb-4">
          <label class="fw-semibold">Jumlah:</label>
          <input type="number" id="jumlah<?= $p['id_produk'] ?>" class="form-control text-center" style="width:80px;" min="1" max="<?= $p['stok']; ?>" value="1">
        </div>

        <h6 class="fw-bold text-start">Ulasan Pelanggan</h6>
        <?php
        $ulasan = mysqli_query($conn, "
          SELECT r.komentar, r.rating, u.nama_pembeli
          FROM riwayat_pemesanan r
          JOIN pemesanan pm ON r.id_pemesanan = pm.id_pemesanan
          JOIN pemesanan_detail d ON pm.id_pemesanan = d.id_pemesanan
          JOIN user_pembeli u ON r.id_pembeli = u.id_pembeli
          WHERE d.id_produk = '{$p['id_produk']}' 
            AND r.komentar <> ''
          ORDER BY r.tanggal_selesai DESC
        ");
        if (mysqli_num_rows($ulasan) > 0):
        ?>
          <div id="carouselUlasan<?= $p['id_produk'] ?>" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
            <div class="carousel-inner">
              <?php
              $active = 'active';
              while ($u = mysqli_fetch_assoc($ulasan)) {
              ?>
                <div class="carousel-item <?= $active ?>">
                  <div class="review-box mx-4">
                    <small class="fw-semibold"><?= htmlspecialchars($u['nama_pembeli']); ?></small><br>
                    <span class="text-warning">
                      <?php for ($i = 1; $i <= 5; $i++): ?>
                        <?= $i <= $u['rating'] ? '⭐' : '☆'; ?>
                      <?php endfor; ?>
                    </span><br>
                    <small class="fst-italic text-muted">"<?= htmlspecialchars($u['komentar']); ?>"</small>
                  </div>
                  <small class="text-muted">(<?= $p['avg_rating']; ?>/5 dari <?= $p['total_rating']; ?> ulasan)</small>
                </div>
              <?php
                $active = '';
              }
              ?>
            </div>
          </div>
        <?php else: ?>
          <p class="text-muted small">Belum ada ulasan.</p>
        <?php endif; ?>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        <button type="button" class="btn btn-primary fw-semibold" onclick="tambahKeranjang(<?= $p['id_produk'] ?>, <?= $p['stok'] ?>)">
          <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
        </button>
      </div>
    </div>
  </div>
</div>


            <!-- Modal Detail Produk -->
            <div class="modal fade" id="produk<?= $p['id_produk'] ?>" tabindex="-1" aria-labelledby="produkLabel<?= $p['id_produk'] ?>" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title"><?= htmlspecialchars($p['nama_produk']); ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body text-center">
                    <img src="uploads/<?= $p['gambar_produk'] ?>" class="img-fluid mb-3 rounded" alt="<?= $p['nama_produk'] ?>" style="max-height:400px; object-fit:cover;">
                    <p><?= htmlspecialchars($p['deskripsi']); ?></p>
                    <p><strong>Harga:</strong> Rp <?= number_format($p['harga'], 0, ',', '.'); ?></p>
                    <p><strong>Stok:</strong> <?= $p['stok'] > 0 ? $p['stok'] : '<span class="text-danger">Habis</span>'; ?></p>
                    <hr>
                    <h6 class="fw-bold text-start">Ulasan Pelanggan</h6>

                    <?php
                    $ulasan = mysqli_query($conn, "
  SELECT r.komentar, r.rating, u.nama_pembeli
  FROM riwayat_pemesanan r
  JOIN pemesanan pm ON r.id_pemesanan = pm.id_pemesanan
  JOIN pemesanan_detail d ON pm.id_pemesanan = d.id_pemesanan
  JOIN user_pembeli u ON r.id_pembeli = u.id_pembeli
  WHERE d.id_produk = '{$p['id_produk']}' 
    AND r.komentar <> ''
  ORDER BY r.tanggal_selesai DESC
");

                    if (mysqli_num_rows($ulasan) > 0):
                    ?>
                      <div id="carouselUlasan<?= $p['id_produk'] ?>" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
                        <div class="carousel-inner">
                          <?php
                          $active = 'active';
                          while ($u = mysqli_fetch_assoc($ulasan)) {
                          ?>
                            <div class="carousel-item <?= $active ?>">
                              <div class="review-box mx-4">
                                <small class="fw-semibold"><?= htmlspecialchars($u['nama_pembeli']); ?></small><br>
                                <span class="text-warning">
                                  <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <?= $i <= $u['rating'] ? '⭐' : '☆'; ?>
                                  <?php endfor; ?>
                                </span><br>
                                <small class="fst-italic text-muted">"<?= htmlspecialchars($u['komentar']); ?>"</small>
                              </div>
                            </div>
                          <?php
                            $active = '';
                          }
                          ?>
                        </div>
                      </div>
                    <?php else: ?>
                      <p class="text-muted small">Belum ada ulasan.</p>
                    <?php endif; ?>
                  </div>
                  <div class="modal-footer">
                  <?php if ($p['stok'] > 0): ?>
                  <form method="get" action="pemesanan.php" class="d-flex align-items-center gap-2">
                  <input type="hidden" name="id_produk" value="<?= $p['id_produk']; ?>">
                  <input type="number" name="jumlah" class="form-control form-control-sm text-center" value="1" min="1" max="<?= $p['stok']; ?>" style="width:80px;">
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-cart"></i> Beli
      </button>
    </form>
  <?php else: ?>
    <button class="btn btn-secondary" disabled>Stok Habis</button>
  <?php endif; ?>
  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
</div>

                </div>
              </div>
            </div>
          <?php } ?>
        <?php else: ?>
          <p class="text-center text-muted">Tidak ada produk ditemukan.</p>
        <?php endif; ?>
      </div>

      <!-- 📄 PAGINATION -->
      <?php if ($total_halaman > 1): ?>
      <div class="d-flex justify-content-center mt-4">
        <nav>
          <ul class="pagination">
            <?php if ($page > 1): ?>
              <li class="page-item">
                <a class="page-link" href="?page=<?= $page - 1; ?>&search=<?= urlencode($search); ?>">« Sebelumnya</a>
              </li>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $total_halaman; $i++): ?>
              <li class="page-item <?= ($i == $page) ? 'active' : ''; ?>">
                <a class="page-link" href="?page=<?= $i; ?>&search=<?= urlencode($search); ?>"><?= $i; ?></a>
              </li>
            <?php endfor; ?>

            <?php if ($page < $total_halaman): ?>
              <li class="page-item">
                <a class="page-link" href="?page=<?= $page + 1; ?>&search=<?= urlencode($search); ?>">Berikutnya »</a>
              </li>
            <?php endif; ?>
          </ul>
        </nav>
      </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- ========== FOOTER ========== -->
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

      <div class="col-lg-4 col-md-6">
        
      </div>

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
  <script>
function tambahKeranjang(id_produk, stok) {
  const input = document.getElementById('jumlah' + id_produk);
  let jumlah = parseInt(input.value);

  if (isNaN(jumlah) || jumlah < 1) jumlah = 1;
  if (jumlah > stok) {
    alert('⚠️ Jumlah melebihi stok yang tersedia!');
    jumlah = stok;
    input.value = stok;
    return;
  }

  window.location.href = `pemesanan.php?id_produk=${id_produk}&jumlah=${jumlah}`;
}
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
