<?php
require '../function.php';

// ===============================
// UPDATE STATUS PENGIRIMAN
// ===============================
if (isset($_POST['update_pengiriman'])) {
    $id_pemesanan = (int)$_POST['id_pemesanan'];
    $status_pemesanan = 'Selesai'; // langsung ubah jadi selesai

    // Update status di tabel pemesanan
    mysqli_query($conn, "UPDATE pemesanan SET status_pemesanan='$status_pemesanan' WHERE id_pemesanan='$id_pemesanan'");

    // Tambahkan ke riwayat_pemesanan bila belum ada
    $p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id_pembeli FROM pemesanan WHERE id_pemesanan='$id_pemesanan'"));
    $id_pembeli = $p['id_pembeli'] ?? null;
    if ($id_pembeli) {
        $cek = mysqli_query($conn, "SELECT 1 FROM riwayat_pemesanan WHERE id_pemesanan='$id_pemesanan' LIMIT 1");
        if (mysqli_num_rows($cek) === 0) {
            mysqli_query($conn, "INSERT INTO riwayat_pemesanan (id_pemesanan, id_pembeli, tanggal_selesai) VALUES ('$id_pemesanan', '$id_pembeli', NOW())");
        }
    }

    echo "<script>alert('Pesanan telah selesai dan dipindahkan ke riwayat.'); window.location='kelola_pengiriman.php';</script>";
    exit;
}


// ===============================
// FILTER, SEARCH, DATE, & PAGINATION
// ===============================
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, trim($_GET['search'])) : '';
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$date_from = isset($_GET['date_from']) ? trim($_GET['date_from']) : '';
$date_to = isset($_GET['date_to']) ? trim($_GET['date_to']) : '';
$page_aktif = isset($_GET['page_aktif']) ? max(1, (int)$_GET['page_aktif']) : 1;
$page_selesai = isset($_GET['page_selesai']) ? max(1, (int)$_GET['page_selesai']) : 1;
$limit = 5;

function valid_date($d) {
    if (empty($d)) return false;
    $ts = strtotime($d);
    return $ts && date('Y-m-d', $ts) === $d;
}
$use_date_from = valid_date($date_from);
$use_date_to = valid_date($date_to);

$where_aktif_parts = [];
$where_aktif_parts[] = "p.status_pemesanan = 'Dikirim'";

if ($search !== '') {
    $s = $search;
    $where_aktif_parts[] = "(p.kode_pemesanan LIKE '%$s%' OR p.nama_pemesan LIKE '%$s%' OR pr.nama_produk LIKE '%$s%')";
}
if ($use_date_from) $where_aktif_parts[] = "DATE(p.tanggal_pemesanan) >= '".mysqli_real_escape_string($conn, $date_from)."'";
if ($use_date_to) $where_aktif_parts[] = "DATE(p.tanggal_pemesanan) <= '".mysqli_real_escape_string($conn, $date_to)."'";
$where_aktif = implode(' AND ', $where_aktif_parts);

$where_selesai_parts = ["p.status_pemesanan = 'Selesai'"];
if ($search !== '') {
    $s = $search;
    $where_selesai_parts[] = "(p.kode_pemesanan LIKE '%$s%' OR p.nama_pemesan LIKE '%$s%' OR pr.nama_produk LIKE '%$s%')";
}
if ($use_date_from) $where_selesai_parts[] = "DATE(r.tanggal_selesai) >= '".mysqli_real_escape_string($conn, $date_from)."'";
if ($use_date_to) $where_selesai_parts[] = "DATE(r.tanggal_selesai) <= '".mysqli_real_escape_string($conn, $date_to)."'";
$where_selesai = implode(' AND ', $where_selesai_parts);

$offset_aktif = ($page_aktif - 1) * $limit;
$offset_selesai = ($page_selesai - 1) * $limit;

// data_aktif
$data_aktif = mysqli_query($conn, "
    SELECT 
        p.id_pemesanan,
        p.kode_pemesanan,
        p.nama_pemesan,
        p.alamat,
        p.total_harga,
        p.status_pemesanan,
        GROUP_CONCAT(DISTINCT CONCAT(pr.nama_produk, ' (', d.jumlah, 'x)') SEPARATOR '<br>') AS daftar_produk
    FROM pemesanan p
    LEFT JOIN pemesanan_detail d ON p.id_pemesanan = d.id_pemesanan
    LEFT JOIN produk pr ON d.id_produk = pr.id_produk
    WHERE $where_aktif
    GROUP BY p.id_pemesanan
    ORDER BY p.tanggal_pemesanan DESC
    LIMIT $limit OFFSET $offset_aktif
");

// count_aktif_res
$count_aktif_res = mysqli_query($conn, "
    SELECT COUNT(DISTINCT p.id_pemesanan) AS cnt
    FROM pemesanan p
    LEFT JOIN pemesanan_detail d ON p.id_pemesanan = d.id_pemesanan
    LEFT JOIN produk pr ON d.id_produk = pr.id_produk
    WHERE $where_aktif
");

$total_aktif_row = mysqli_fetch_assoc($count_aktif_res);
$total_aktif = (int)($total_aktif_row['cnt'] ?? 0);
$total_page_aktif = max(1, (int)ceil($total_aktif / $limit));

// data_selesai (revisi)
$data_selesai = mysqli_query($conn, "
    SELECT 
        p.id_pemesanan,
        p.kode_pemesanan,
        p.nama_pemesan,
        p.total_harga,
        p.alamat,
        MAX(r.tanggal_selesai) AS tanggal_selesai,
        GROUP_CONCAT(DISTINCT CONCAT(pr.nama_produk, ' (', d.jumlah, 'x)') SEPARATOR '<br>') AS daftar_produk
    FROM pemesanan p
    LEFT JOIN pemesanan_detail d ON p.id_pemesanan = d.id_pemesanan
    LEFT JOIN produk pr ON d.id_produk = pr.id_produk
    LEFT JOIN riwayat_pemesanan r ON p.id_pemesanan = r.id_pemesanan
    WHERE $where_selesai
    GROUP BY p.id_pemesanan
    ORDER BY tanggal_selesai DESC
    LIMIT $limit OFFSET $offset_selesai
");

// count_selesai_res (pastikan hitung unik pesanan)
$count_selesai_res = mysqli_query($conn, "
    SELECT COUNT(DISTINCT p.id_pemesanan) AS cnt
    FROM pemesanan p
    LEFT JOIN riwayat_pemesanan r ON p.id_pemesanan = r.id_pemesanan
    LEFT JOIN pemesanan_detail d ON p.id_pemesanan = d.id_pemesanan
    LEFT JOIN produk pr ON d.id_produk = pr.id_produk
    WHERE $where_selesai
");

$total_selesai_row = mysqli_fetch_assoc($count_selesai_res);
$total_selesai = (int)($total_selesai_row['cnt'] ?? 0);
$total_page_selesai = max(1, (int)ceil($total_selesai / $limit));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Kelola Pengiriman</title>
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
<link href="../css/styles_admin.css" rel="stylesheet" />
<script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
<style>
.table-sm td, .table-sm th { padding:6px 8px!important;vertical-align:middle; }
.btn-sm{padding:3px 8px!important;font-size:.85rem!important;}
.pagination a{margin:0 3px;padding:4px 8px;border-radius:4px;border:1px solid #ccc;text-decoration:none;color:#333;}
.pagination a.active{background:#343a40;color:#fff;}
.filter-row .form-control, .filter-row .form-select { max-width:220px; }
</style>
</head>
<body class="sb-nav-fixed">

<!-- 🔹 Navbar sama seperti index -->
<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
  <a class="navbar-brand ps-3" href="index.php">Mama Dimsum Office</a>
  <button class="btn btn-link btn-sm order-1 order-lg-0 me-4" id="sidebarToggle">
    <i class="fas fa-bars"></i>
  </button>

</nav>

<div id="layoutSidenav">
  <!-- 🔹 Sidebar disamakan -->
  <div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark">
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
          <a class="nav-link" href="kelola_pemesanan.php">
            <div class="sb-nav-link-icon"><i class="fas fa-bag-shopping"></i></div>
            Kelola Pemesanan
          </a>
          <a class="nav-link active" href="kelola_pengiriman.php">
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
<h3 class="mb-4">Kelola Pengiriman</h3>

<!-- FILTER, SEARCH, DATE -->
<form method="get" class="d-flex flex-wrap align-items-center gap-2 mb-4 filter-row">
    <input type="text" name="search" class="form-control" placeholder="🔍 Cari nama / kode / produk" value="<?= htmlspecialchars($search); ?>">
    <select name="status" class="form-select">
        <option value="">Semua Status</option>
        <option value="Diproses" <?= $status_filter=='Diproses'?'selected':''; ?>>Diproses</option>
        <option value="Dikirim" <?= $status_filter=='Dikirim'?'selected':''; ?>>Dikirim</option>
    </select>
    <label class="mb-0">Dari:</label>
    <input type="date" name="date_from" class="form-control" value="<?= htmlspecialchars($date_from); ?>">
    <label class="mb-0">Sampai:</label>
    <input type="date" name="date_to" class="form-control" value="<?= htmlspecialchars($date_to); ?>">
    <button type="submit" class="btn btn-dark btn-sm">Terapkan</button>
    <a href="kelola_pengiriman.php" class="btn btn-secondary btn-sm">Reset</a>
</form>

<!-- ==================== PENGIRIMAN AKTIF ==================== -->
<h5 class="fw-bold mb-3">📦 Pengiriman Aktif</h5>
<div class="table-responsive shadow-sm rounded-3 mb-3">
<table class="table table-bordered table-striped table-sm align-middle text-center mb-0">
<thead class="text-white" style="background-color:#343a40;">
<tr><th>No</th><th>Kode</th><th>Nama Pemesan</th><th>Produk</th><th>Alamat</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
</thead>
<tbody>
<?php
$no = 1 + $offset_aktif;
if (mysqli_num_rows($data_aktif) === 0) {
    echo '<tr><td colspan="8" class="text-center text-muted py-4">Tidak ada pengiriman aktif sesuai filter.</td></tr>';
} else {
    while ($p = mysqli_fetch_assoc($data_aktif)) {
?>
<tr>
<td><?= $no++; ?></td>
<td><strong><?= htmlspecialchars($p['kode_pemesanan']); ?></strong></td>
<td><?= htmlspecialchars($p['nama_pemesan']); ?></td>
<td class="text-start"><?= $p['daftar_produk']; ?></td>
<td class="text-start"><?= htmlspecialchars($p['alamat']); ?></td>
<td class="text-end text-success fw-bold">Rp <?= number_format($p['total_harga'],0,',','.'); ?></td>
<td><span class="badge <?= $p['status_pemesanan']=='Diproses'?'bg-warning text-dark':($p['status_pemesanan']=='Dikirim'?'bg-info text-dark':'bg-secondary'); ?>"><?= htmlspecialchars($p['status_pemesanan']); ?></span></td>
<td><button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editStatus<?= $p['id_pemesanan']; ?>">Tandai Selesai</button></td>
</tr>

<!-- Modal Edit Status -->
<div class="modal fade" id="editStatus<?= $p['id_pemesanan']; ?>" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" action="">
        <div class="modal-header"><h5 class="modal-title">Ubah Status Pengiriman</h5></div>
        <div class="modal-body">
          <input type="hidden" name="id_pemesanan" value="<?= $p['id_pemesanan']; ?>">
          <div class="mb-3">
            <label>Tandai Pesanan Sebagai Selesai</label>
<input type="hidden" name="status" value="Selesai">


          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="update_pengiriman" class="btn btn-primary">Simpan</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php
    }
}
?>
</tbody>
</table>
</div>

<!-- PAGINATION AKTIF -->
<div class="pagination mb-4">
<?php
// build base params to preserve filters in pagination links
$base_params = [];
if ($search !== '') $base_params['search'] = $search;
if ($status_filter !== '') $base_params['status'] = $status_filter;
if ($use_date_from) $base_params['date_from'] = $date_from;
if ($use_date_to) $base_params['date_to'] = $date_to;

for ($i = 1; $i <= $total_page_aktif; $i++):
    $params = $base_params;
    $params['page_aktif'] = $i;
    $qs = http_build_query($params);
?>
<a href="?<?= $qs; ?>" class="<?= $page_aktif == $i ? 'active' : ''; ?>"><?= $i; ?></a>
<?php endfor; ?>
</div>

<!-- ==================== PENGIRIMAN SELESAI ==================== -->
<h5 class="fw-bold mt-4 mb-3">✅ Pengiriman Selesai</h5>
<div class="table-responsive shadow-sm rounded-3 mb-3">
<table class="table table-bordered table-striped table-sm align-middle text-center mb-0">
<thead class="text-white" style="background-color:#343a40;">
<tr><th>No</th><th>Kode</th><th>Nama Pemesan</th><th>Produk</th><th>Total</th><th>Tanggal Selesai</th></tr>
</thead>
<tbody>
<?php
$no = 1 + $offset_selesai;
if (mysqli_num_rows($data_selesai) === 0) {
    echo '<tr><td colspan="6" class="text-center text-muted py-4">Tidak ada pengiriman selesai sesuai filter.</td></tr>';
} else {
    while ($s = mysqli_fetch_assoc($data_selesai)) {
?>
<tr>
<td><?= $no++; ?></td>
<td><strong><?= htmlspecialchars($s['kode_pemesanan']); ?></strong></td>
<td><?= htmlspecialchars($s['nama_pemesan']); ?></td>
<td class="text-start"><?= $s['daftar_produk']; ?></td>
<td class="text-end text-success fw-bold">Rp <?= number_format($s['total_harga'],0,',','.'); ?></td>
<td><?= !empty($s['tanggal_selesai']) ? date('d/m/Y H:i', strtotime($s['tanggal_selesai'])) : '-'; ?></td>
</tr>
<?php
    }
}
?>
</tbody>
</table>
</div>

<!-- PAGINATION SELESAI -->
<div class="pagination mb-4">
<?php
$base_params2 = [];
if ($search !== '') $base_params2['search'] = $search;
if ($use_date_from) $base_params2['date_from'] = $date_from;
if ($use_date_to) $base_params2['date_to'] = $date_to;
for ($i = 1; $i <= $total_page_selesai; $i++):
    $params = $base_params2;
    $params['page_selesai'] = $i;
    $qs = http_build_query($params);
?>
<a href="?<?= $qs; ?>" class="<?= $page_selesai == $i ? 'active' : ''; ?>"><?= $i; ?></a>
<?php endfor; ?>
</div>

</main>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
