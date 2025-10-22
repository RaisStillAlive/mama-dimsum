<?php
require 'function.php';


// Pastikan sudah login
if (!isset($_SESSION['log'])) {
    header('Location: login.php');
    exit;
}

$id_pembeli = $_SESSION['id_pembeli'];

// Ambil data user dari database
$result = mysqli_query($conn, "SELECT * FROM user_pembeli WHERE id_pembeli='$id_pembeli'");
if (!$result || mysqli_num_rows($result) === 0) {
    echo "<script>alert('Data user tidak ditemukan. Silakan login ulang.'); window.location='login.php';</script>";
    exit;
}
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <title>Profil - Mama Dimsum</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="css/styles_index.css" rel="stylesheet" />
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
<!-- ========== HEADER MERAH ========== -->
<section style="background-color:#a40e1b; padding-top:100px; padding-bottom:40px;">
  <div class="container text-center text-white">
    <h2 class="fw-bold mb-2">Profil Saya</h2>
    <p class="text-light">Kelola informasi akun Mama Dimsum-mu 🍜</p>
  </div>
</section>

<!-- ========== KONTEN PROFIL DI AREA PUTIH ========== -->
<section style="background-color:#fff; padding:60px 0;">
  <div class="container">
    <div class="bg-white rounded-4 shadow p-4 mx-auto" style="max-width: 600px;">
      
      <!-- Header Profil -->
      <div class="d-flex align-items-center bg-primary text-white p-4 rounded-3 mb-4">
        <?php if (!empty($user['foto_profil'])): ?>
          <img src="uploads/profil/<?= htmlspecialchars($user['foto_profil']); ?>" 
               alt="Foto Profil" class="rounded-circle me-3" 
               style="width:70px; height:70px; object-fit:cover;">
        <?php else: ?>
          <div class="avatar bg-white text-primary fw-bold rounded-circle d-flex align-items-center justify-content-center me-3" 
               style="width: 70px; height: 70px; font-size: 1.5rem;">
            <?= strtoupper(substr($user['nama_pembeli'], 0, 1)); ?>
          </div>
        <?php endif; ?>

        <div>
          <h5 class="mb-0"><?= htmlspecialchars($user['nama_pembeli']); ?></h5>
          <small class="text-light"><?= htmlspecialchars($user['nomor_telepon']); ?></small>
        </div>

        <button type="button" class="btn btn-light btn-sm ms-auto" data-bs-toggle="modal" data-bs-target="#editProfileModal">
          <i class="bi bi-pencil-square me-1"></i>Edit
        </button>
      </div>

      <!-- Info Akun -->
      <div class="card-body p-0">
        <h6 class="fw-bold text-muted mb-3">Informasi Akun</h6>
        <div class="mb-3">
          <label class="form-label text-muted">Nama</label>
          <p class="fw-semibold"><?= htmlspecialchars($user['nama_pembeli']); ?></p>
        </div>
        <div class="mb-3">
          <label class="form-label text-muted">Nomor Telepon</label>
          <p class="fw-semibold"><?= htmlspecialchars($user['nomor_telepon']); ?></p>
        </div>
        <hr>
        <div class="text-center">
          <a href="logout.php" class="btn btn-outline-danger px-4 fw-semibold">
            <i class="bi bi-box-arrow-right me-1"></i>Keluar
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== MODAL EDIT PROFIL ========== -->
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="editProfileModalLabel">Edit Profil</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form action="edit_profile.php" method="POST" enctype="multipart/form-data">
        <div class="modal-body">
          <input type="hidden" name="id_pembeli" value="<?= $id_pembeli; ?>">

          <!-- Upload Foto Profil -->
          <div class="mb-3">
            <label for="foto_profil" class="form-label">Foto Profil</label>
            <input type="file" class="form-control" id="foto_profil" name="foto_profil" accept="image/*">
            <?php if (!empty($user['foto_profil'])): ?>
              <img src="uploads/profil/<?= htmlspecialchars($user['foto_profil']); ?>" 
                   alt="Foto Profil" class="rounded-circle mt-2" 
                   style="width: 80px; height: 80px; object-fit: cover;">
            <?php endif; ?>
          </div>

          <div class="mb-3">
            <label for="nama_pembeli" class="form-label">Nama</label>
            <input type="text" class="form-control" id="nama_pembeli" name="nama_pembeli" 
                   value="<?= htmlspecialchars($user['nama_pembeli']); ?>" required>
          </div>

          <div class="mb-3">
            <label for="nomor_telepon" class="form-label">Nomor Telepon</label>
            <input type="text" class="form-control" id="nomor_telepon" name="nomor_telepon" 
                   value="<?= htmlspecialchars($user['nomor_telepon']); ?>" required>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Password Baru</label>
            <input type="password" class="form-control" id="password" name="password" 
                   placeholder="Kosongkan jika tidak ingin diubah">
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary" name="update_profil">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>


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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://www.gstatic.com/dialogflow-console/fast/messenger/bootstrap.js?v=1"></script>
<df-messenger
  intent="WELCOME"
  chat-title="Bot Mama Dimsum"
  agent-id="13dda92a-cdd9-4430-b225-e1c0ef1ddf74"
  language-code="en"
></df-messenger>

</body>
</html>
