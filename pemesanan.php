<?php
require 'function.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

// pastikan login
if (!isset($_SESSION['log'])) {
  $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
  header("Location: login.php");
  exit;
}

// inisialisasi keranjang jika belum ada
if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}

// jika user menambahkan produk ke keranjang
if (isset($_GET['id_produk'])) {
  $id_produk = $_GET['id_produk'];
  $jumlah = isset($_GET['jumlah']) ? max(1, (int)$_GET['jumlah']) : 1;

  // ambil produk dari db
  $ambilProduk = mysqli_query($conn, "SELECT id_produk, nama_produk, gambar_produk, harga, stok FROM produk WHERE id_produk='$id_produk'");
  $dataProduk = mysqli_fetch_assoc($ambilProduk);

  if ($dataProduk) {
    $stok_tersedia = (int)$dataProduk['stok'];

    if ($stok_tersedia <= 0) {
      echo "<script>alert('⚠️ Stok produk ini sudah habis!'); window.location='index.php';</script>";
      exit;
    }

    // jika produk sudah di keranjang → update jumlah dengan batas stok
    if (isset($_SESSION['cart'][$id_produk])) {
      $jumlah_baru = $_SESSION['cart'][$id_produk]['jumlah'] + $jumlah;
      if ($jumlah_baru > $stok_tersedia) {
        $_SESSION['cart'][$id_produk]['jumlah'] = $stok_tersedia;
        echo "<script>alert('⚠️ Jumlah melebihi stok. Disesuaikan ke maksimal $stok_tersedia.'); window.location='pemesanan.php';</script>";
      } else {
        $_SESSION['cart'][$id_produk]['jumlah'] = $jumlah_baru;
        echo "<script>alert('Produk ditambahkan ke keranjang!'); window.location='pemesanan.php';</script>";
      }
      exit;
    } else {
      // produk baru → tambahkan dengan jumlah <= stok
      $jumlah = min($jumlah, $stok_tersedia);
      $_SESSION['cart'][$id_produk] = [
        'id_produk' => $dataProduk['id_produk'],
        'nama_produk' => $dataProduk['nama_produk'],
        'gambar_produk' => $dataProduk['gambar_produk'],
        'harga_satuan' => $dataProduk['harga'],
        'stok' => $stok_tersedia,
        'jumlah' => $jumlah
      ];
    }

    echo "<script>alert('Produk ditambahkan ke keranjang!'); window.location='pemesanan.php';</script>";
    exit;
  } else {
    echo "<script>alert('Produk tidak ditemukan!'); window.location='index.php';</script>";
    exit;
  }
}

// hapus item dari keranjang
if (isset($_GET['hapus'])) {
  $hapus = $_GET['hapus'];
  unset($_SESSION['cart'][$hapus]);
  echo "<script>window.location='pemesanan.php';</script>";
  exit;
}

// ubah jumlah produk di keranjang
if (isset($_POST['update_id'])) {
  $id = $_POST['update_id'];
  $jumlah = isset($_POST['jumlah']) ? (int)$_POST['jumlah'] : 1;

  if (isset($_SESSION['cart'][$id])) {
    // ambil stok terbaru dari database
    $stok_query = mysqli_query($conn, "SELECT stok FROM produk WHERE id_produk='$id'");
    $stok_data = mysqli_fetch_assoc($stok_query);
    $stok_terbaru = $stok_data ? (int)$stok_data['stok'] : $_SESSION['cart'][$id]['stok'];

    if (isset($_POST['tambah'])) {
      if ($_SESSION['cart'][$id]['jumlah'] < $stok_terbaru) {
        $_SESSION['cart'][$id]['jumlah']++;
      } else {
        echo "<script>alert('⚠️ Jumlah sudah mencapai stok maksimal ($stok_terbaru)!');</script>";
      }
    } elseif (isset($_POST['kurang'])) {
      $_SESSION['cart'][$id]['jumlah'] = max(1, $_SESSION['cart'][$id]['jumlah'] - 1);
    } else {
      $_SESSION['cart'][$id]['jumlah'] = min(max(1, $jumlah), $stok_terbaru);
    }

    // update stok terkini ke sesi
    $_SESSION['cart'][$id]['stok'] = $stok_terbaru;
  }

  echo "<script>window.location='pemesanan.php';</script>";
  exit;
}

// proses kirim pemesanan (checkout)
if (isset($_POST['kirim_pemesanan'])) {
  $id_pembeli = $_SESSION['id_pembeli'];
  $ambilUser = mysqli_query($conn, "SELECT nama_pembeli, nomor_telepon FROM user_pembeli WHERE id_pembeli='$id_pembeli'");
  $dataUser = mysqli_fetch_assoc($ambilUser);
  $nama_pemesan = $dataUser['nama_pembeli'];
  $nomor_telepon = $dataUser['nomor_telepon'];

  $metode_pembayaran = $_POST['metode_pembayaran'];
  $catatan = $_POST['catatan'];
  $alamat = $_POST['alamat'];

  $total_harga = 0;
  $keranjang = [];
  foreach ($_SESSION['cart'] as $item) {
    // cek stok real-time sebelum checkout
    $stok_query = mysqli_query($conn, "SELECT stok FROM produk WHERE id_produk='{$item['id_produk']}'");
    $stok_data = mysqli_fetch_assoc($stok_query);
    $stok_now = $stok_data ? (int)$stok_data['stok'] : 0;

    if ($stok_now < $item['jumlah']) {
      echo "<script>alert('⚠️ Jumlah {$item['nama_produk']} melebihi stok ($stok_now). Silakan sesuaikan jumlah.'); window.location='pemesanan.php';</script>";
      exit;
    }

    $subtotal = $item['harga_satuan'] * $item['jumlah'];
    $total_harga += $subtotal;
    $keranjang[] = [
      'id_produk' => $item['id_produk'],
      'jumlah' => $item['jumlah'],
      'harga_satuan' => $item['harga_satuan'],
      'subtotal' => $subtotal
    ];
  }

  if (empty($keranjang)) {
    echo "<script>alert('Keranjang masih kosong!'); window.location='index.php';</script>";
    exit;
  }

  if (tambahPemesananMulti(
    $id_pembeli,
    $nama_pemesan,
    $nomor_telepon,
    $metode_pembayaran,
    $catatan,
    $alamat,
    $total_harga,
    $keranjang
  )) {
    unset($_SESSION['cart']);
    echo "<script>alert('✅ Pemesanan berhasil dikirim ke admin!'); window.location='pesanan.php';</script>";
  } else {
    echo "<script>alert('❌ Gagal memproses pemesanan.');</script>";
  }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Pemesanan - Mama Dimsum</title>
  <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
  <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
  <link href="css/styles_index.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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
          <li class="nav-item"><a class="nav-link active" href="pemesanan.php">Keranjang</a></li>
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

<!-- Header Merah -->
<section style="background-color:#a40e1b; padding-top:100px; padding-bottom:40px;">
  <div class="container text-center text-white">
    <h2 class="fw-bold mb-2">Lakukan Pemesanan</h2>
    <p class="text-light">Pilih beberapa produk lalu kirim pesananmu 🍜</p>
  </div>
</section>

<section>
<!-- Daftar Produk dalam Keranjang -->
<div style="background-color:#fff; padding:60px 0;">
  <div class="container">
    <div class="bg-white rounded-4 shadow p-4">

      <?php if (empty($_SESSION['cart'])): ?>
        <p class="text-center text-muted">Keranjang masih kosong. <a href="index.php">Pilih produk dulu</a>.</p>
      <?php else: ?>
        <table class="table table-bordered text-center align-middle">
          <thead class="table-dark">
            <tr>
              <th>No</th>
              <th>Produk</th>
              <th>Harga</th>
              <th>Jumlah</th>
              <th>Subtotal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php 
              $no = 1; 
              $total = 0;
              foreach ($_SESSION['cart'] as $c):
                $subtotal = $c['harga_satuan'] * $c['jumlah'];
                $total += $subtotal;
            ?>
            <tr>
              <td><?= $no++; ?></td>
              <td>
                <img src="uploads/<?= $c['gambar_produk']; ?>" width="70" class="rounded mb-2"><br>
                <?= htmlspecialchars($c['nama_produk']); ?>
              </td>
              <td>Rp <?= number_format($c['harga_satuan'], 0, ',', '.'); ?></td>
              <td>
              <form method="post" action="" class="d-flex justify-content-center align-items-center gap-2">
              <input type="hidden" name="update_id" value="<?= $c['id_produk']; ?>">
              <button type="submit" name="kurang" class="btn btn-sm btn-outline-danger px-2">−</button>
              <input type="number" name="jumlah" value="<?= $c['jumlah']; ?>" min="1" max="<?= $c['stok']; ?>" class="form-control text-center" style="width:60px;">
              <button type="submit" name="tambah" class="btn btn-sm btn-outline-success px-2">+</button>
              </form>
              </td>

              <td>Rp <?= number_format($subtotal, 0, ',', '.'); ?></td>
              <td><a href="?hapus=<?= $c['id_produk']; ?>" class="btn btn-danger btn-sm">Hapus</a></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>

        <h5 class="text-end mt-3">Total: <strong>Rp <?= number_format($total, 0, ',', '.'); ?></strong></h5>
        <hr>

        <form method="post" action="">
          <input type="hidden" name="total_harga" value="<?= $total; ?>">

          <div class="mb-3">
            <label class="form-label fw-semibold">Metode Pembayaran</label>
            <select name="metode_pembayaran" class="form-control" required>
              <option value="">🔽 Pilih Metode</option>
              <option value="QRIS">QRIS</option>
              <option value="BANK BCA">BANK BCA</option>
              <option value="Bayar di Tempat">Bayar di Tempat</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Catatan Tambahan</label>
            <textarea class="form-control" name="catatan" placeholder="Contoh: Jangan pedas"></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Alamat Pengiriman</label>
            <textarea class="form-control" name="alamat" placeholder="Contoh: Jl. Mawar No.10, Bogor" required></textarea>
          </div>

          <button type="submit" name="kirim_pemesanan" class="btn btn-primary w-100 fw-semibold">✅ Kirim Pesanan</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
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

<script src="https://www.gstatic.com/dialogflow-console/fast/messenger/bootstrap.js?v=1"></script>
<df-messenger
  intent="WELCOME"
  chat-title="Bot Mama Dimsum"
  agent-id="13dda92a-cdd9-4430-b225-e1c0ef1ddf74"
  language-code="en"
></df-messenger>

</body>
</html>
