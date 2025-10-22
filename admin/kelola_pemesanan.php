<?php
require '../function.php';

// === Aksi utama ===

// Ubah status pemesanan
if (isset($_POST['update_status'])) {
    $id_pemesanan = $_POST['id_pemesanan'];
    $status_pemesanan = $_POST['status_pemesanan'];

    // Ambil data pesanan
    $cek = mysqli_query($conn, "SELECT * FROM pemesanan WHERE id_pemesanan='$id_pemesanan'");
    $pemesanan = mysqli_fetch_assoc($cek);

    // Update status pesanan
    mysqli_query($conn, "UPDATE pemesanan SET status_pemesanan='$status_pemesanan' WHERE id_pemesanan='$id_pemesanan'");

    // Jika status menjadi "Dikirim", masukkan ke tabel pengiriman
    if ($status_pemesanan == 'Dikirim') {
        $cek_pengiriman = mysqli_query($conn, "SELECT id_pemesanan FROM pengiriman WHERE id_pemesanan='$id_pemesanan'");
        if (mysqli_num_rows($cek_pengiriman) == 0) {
            mysqli_query($conn, "
                INSERT INTO pengiriman (id_pemesanan, status_pengiriman, tanggal_pengiriman)
                VALUES ('$id_pemesanan', 'Dalam Pengiriman', NOW())
            ");
        }
    }

    // Jika status diubah jadi 'Selesai', hapus dari tabel pengiriman
    if ($status_pemesanan == 'Selesai') {
        mysqli_query($conn, "DELETE FROM pengiriman WHERE id_pemesanan='$id_pemesanan'");
    }

    echo "<script>alert('Status pemesanan berhasil diperbarui!'); window.location='kelola_pemesanan.php';</script>";
    exit;
}

// Verifikasi pembayaran (khusus pembayaran manual)
if (isset($_POST['verifikasi_pembayaran'])) {
    $id_pemesanan = $_POST['id_pemesanan'];
    $aksi = $_POST['verifikasi_pembayaran'];
    $status = ($aksi == "terima") ? "Sudah Bayar" : "Ditolak";
    mysqli_query($conn, "UPDATE pemesanan SET status_pembayaran='$status' WHERE id_pemesanan='$id_pemesanan'");
    echo "<script>alert('Status pembayaran berhasil diperbarui!'); window.location='kelola_pemesanan.php';</script>";
    exit;
}

// Hapus pemesanan
if (isset($_POST['hapus_pemesanan'])) {
    $id_pemesanan = $_POST['id_pemesanan'];
    mysqli_query($conn, "DELETE FROM pemesanan_detail WHERE id_pemesanan='$id_pemesanan'");
    mysqli_query($conn, "DELETE FROM pengiriman WHERE id_pemesanan='$id_pemesanan'");
    mysqli_query($conn, "DELETE FROM pemesanan WHERE id_pemesanan='$id_pemesanan'");
    echo "<script>alert('Pemesanan berhasil dihapus!'); window.location='kelola_pemesanan.php';</script>";
    exit;
}

// === Filter & Pagination ===
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$where = "WHERE p.status_pemesanan NOT IN ('Selesai','Dikirim')";
if ($search != '') {
    $where .= " AND (p.kode_pemesanan LIKE '%$search%' 
                OR p.nama_pemesan LIKE '%$search%' 
                OR p.metode_pembayaran LIKE '%$search%' 
                OR pr.nama_produk LIKE '%$search%')";
}
if ($filter_status != '') {
    $where .= " AND p.status_pemesanan = '$filter_status'";
}

$total_query = mysqli_query($conn, "
    SELECT COUNT(DISTINCT p.id_pemesanan) as total
    FROM pemesanan p
    LEFT JOIN pemesanan_detail d ON p.id_pemesanan = d.id_pemesanan
    LEFT JOIN produk pr ON d.id_produk = pr.id_produk
    $where
");
$total_data = mysqli_fetch_assoc($total_query)['total'];
$total_page = ceil($total_data / $limit);

$pemesanan = mysqli_query($conn, "
    SELECT 
        p.*, 
        GROUP_CONCAT(CONCAT(pr.nama_produk, ' (', d.jumlah, 'x) - Rp ', FORMAT(d.subtotal, 0)) SEPARATOR '<br>') AS daftar_produk
    FROM pemesanan p
    LEFT JOIN pemesanan_detail d ON p.id_pemesanan = d.id_pemesanan
    LEFT JOIN produk pr ON d.id_produk = pr.id_produk
    $where
    GROUP BY p.id_pemesanan
    ORDER BY p.tanggal_pemesanan DESC
    LIMIT $limit OFFSET $offset
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Kelola Pemesanan</title>
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
<link href="../css/styles_admin.css" rel="stylesheet" />
<script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
<style>
.table-sm td, .table-sm th { padding: 6px 8px !important; vertical-align: middle; }
.table img { border-radius: 6px; object-fit: cover; }
.btn-sm { padding: 3px 8px !important; font-size: 0.85rem !important; }
.modal-content { border-radius: 12px; }
.modal-body label { font-weight: 600; }
.pagination { justify-content: center; margin-top: 15px; }
</style>
</head>

<body class="sb-nav-fixed">
<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
  <a class="navbar-brand ps-3" href="index.php">Mama Dimsum Office</a>
  <button class="btn btn-link btn-sm order-1 order-lg-0 me-4" id="sidebarToggle">
    <i class="fas fa-bars"></i>
  </button>
</nav>

<div id="layoutSidenav">
  <div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
      <div class="sb-sidenav-menu">
        <div class="nav">

          <a class="nav-link" href="index.php">
            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
            Dashboard
          </a>

          <a class="nav-link" href="kelola_produk.php">
            <div class="sb-nav-link-icon"><i class="fas fa-box"></i></div>
            Kelola Produk
          </a>

          <a class="nav-link active" href="kelola_pemesanan.php">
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
    <main class="p-4">
      <h3 class="mb-4">Kelola Pemesanan</h3>

      <!-- Filter -->
      <form method="get" class="row g-2 mb-3">
        <div class="col-md-4">
          <input type="text" name="search" value="<?= htmlspecialchars($search); ?>" class="form-control" placeholder="Cari nama, kode, atau produk...">
        </div>
        <div class="col-md-3">
          <select name="status" class="form-select">
            <option value="">Semua Status</option>
            <?php
            $status_list = ['Menunggu Konfirmasi','Diproses','Dikirim','Selesai','Dibatalkan'];
            foreach ($status_list as $st) {
                $selected = ($filter_status == $st) ? 'selected' : '';
                echo "<option value='$st' $selected>$st</option>";
            }
            ?>
          </select>
        </div>
        <div class="col-md-2">
          <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i> Filter</button>
        </div>
        <div class="col-md-2">
          <a href="kelola_pemesanan.php" class="btn btn-secondary w-100"><i class="fas fa-rotate-left"></i> Reset</a>
        </div>
      </form>

      <!-- Tabel -->
      <div class="table-responsive shadow-sm rounded-3">
        <table class="table table-bordered table-striped table-sm align-middle text-center mb-0">
          <thead class="text-white" style="background-color:#343a40;">
            <tr>
              <th>No</th>
              <th>Kode Pesanan</th>
              <th>Nama Pemesan</th>
              <th>Daftar Produk</th>
              <th>Total Harga</th>
              <th>Metode Pembayaran</th>
              <th>Status Pembayaran</th>
              <th>Bukti / Info</th>
              <th>Status Pemesanan</th>
              <th>Tanggal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            $no = $offset + 1;
            if (mysqli_num_rows($pemesanan) == 0) {
                echo "<tr><td colspan='11' class='text-center text-muted'>Tidak ada data</td></tr>";
            } else {
              while ($p = mysqli_fetch_assoc($pemesanan)) { ?>
              <tr>
                <td><?= $no++; ?></td>
                <td><strong><?= htmlspecialchars($p['kode_pemesanan']); ?></strong></td>
                <td><?= htmlspecialchars($p['nama_pemesan']); ?></td>
                <td class="text-start"><?= $p['daftar_produk']; ?></td>
                <td class="text-end fw-bold text-success">Rp <?= number_format($p['total_harga'], 0, ',', '.'); ?></td>
                <td><?= htmlspecialchars($p['metode_pembayaran']); ?></td>
                <td>
                  <?php
                  $badge = [
                    'Menunggu Verifikasi'=>'bg-warning text-dark',
                    'Sudah Bayar'=>'bg-success',
                    'Ditolak'=>'bg-danger',
                    'Belum Bayar'=>'bg-secondary'
                  ];
                  $warna = $badge[$p['status_pembayaran']] ?? 'bg-secondary';
                  ?>
                  <span class="badge <?= $warna; ?>"><?= htmlspecialchars($p['status_pembayaran']); ?></span>
                </td>
                <td>
                  <?php if (in_array($p['metode_pembayaran'], ['QRIS', 'BCA'])): ?>
                    <span class="text-muted small">Otomatis (Midtrans)</span>
                  <?php elseif (!empty($p['bukti_pembayaran'])): ?>
                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#lihatBukti<?= $p['id_pemesanan']; ?>">Lihat</button>
                  <?php else: ?>
                    <span class="text-muted small">Tidak ada</span>
                  <?php endif; ?>
                </td>
                <td>
                  <span class="badge 
                  <?= $p['status_pemesanan']=='Menunggu Konfirmasi'?'bg-warning':
                    ($p['status_pemesanan']=='Diproses'?'bg-primary':
                    ($p['status_pemesanan']=='Dikirim'?'bg-info text-dark':
                    ($p['status_pemesanan']=='Selesai'?'bg-success':'bg-secondary'))); ?>">
                  <?= htmlspecialchars($p['status_pemesanan']); ?></span>
                </td>
                <td><?= date('d/m/Y', strtotime($p['tanggal_pemesanan'])); ?></td>
                <td>
                  <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editStatus<?= $p['id_pemesanan']; ?>">Ubah</button>
                  <form method="post" style="display:inline;" onsubmit="return confirm('Yakin hapus pesanan ini?');">
                    <input type="hidden" name="id_pemesanan" value="<?= $p['id_pemesanan']; ?>">
                    <button type="submit" name="hapus_pemesanan" class="btn btn-sm btn-danger">Hapus</button>
                  </form>
                </td>
              </tr>

              <!-- Modal: Lihat Bukti -->
              <div class="modal fade" id="lihatBukti<?= $p['id_pemesanan']; ?>" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title">Bukti Pembayaran</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center">
                      <?php if (!empty($p['bukti_pembayaran'])) { ?>
                        <img src="../<?= $p['bukti_pembayaran']; ?>" class="img-fluid rounded mb-3">
                        <form method="post">
                          <input type="hidden" name="id_pemesanan" value="<?= $p['id_pemesanan']; ?>">
                          <button type="submit" name="verifikasi_pembayaran" value="terima" class="btn btn-success">Terima</button>
                          <button type="submit" name="verifikasi_pembayaran" value="tolak" class="btn btn-danger">Tolak</button>
                        </form>
                      <?php } ?>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Modal: Ubah Status -->
              <div class="modal fade" id="editStatus<?= $p['id_pemesanan']; ?>" tabindex="-1">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <form method="post">
                      <div class="modal-header">
                        <h5 class="modal-title">Ubah Status Pesanan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <input type="hidden" name="id_pemesanan" value="<?= $p['id_pemesanan']; ?>">
                        <label>Status Pemesanan</label>
                        <select name="status_pemesanan" class="form-select" required>
                          <?php
                          $opt = ['Menunggu Konfirmasi','Diproses','Dikirim','Selesai','Dibatalkan'];
                          foreach ($opt as $st) {
                            $sel = ($p['status_pemesanan']==$st)?'selected':''; 
                            echo "<option value='$st' $sel>$st</option>";
                          }
                          ?>
                        </select>
                      </div>
                      <div class="modal-footer">
                        <button type="submit" name="update_status" class="btn btn-primary">Simpan</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            <?php } } ?>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <nav>
        <ul class="pagination mt-3">
          <?php for ($i=1; $i<=$total_page; $i++): ?>
            <li class="page-item <?= ($i==$page)?'active':''; ?>">
              <a class="page-link" href="?page=<?= $i; ?>&search=<?= urlencode($search); ?>&status=<?= urlencode($filter_status); ?>"><?= $i; ?></a>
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
