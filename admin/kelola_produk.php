<?php
require '../function.php';

// ==========================
// 🔹 TAMBAH PRODUK
// ==========================
if (isset($_POST['tambah_produk'])) {
    $nama_produk = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $deskripsi   = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $harga       = $_POST['harga'];
    $stok        = $_POST['stok'];

    if (isset($_FILES['gambar_produk']) && $_FILES['gambar_produk']['error'] == 0) {
        $nama_file = $_FILES['gambar_produk']['name'];
        $tmp_file  = $_FILES['gambar_produk']['tmp_name'];
        $folder    = "../uploads/";

        if (!is_dir($folder)) mkdir($folder, 0777, true);

        $ext = pathinfo($nama_file, PATHINFO_EXTENSION);
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array(strtolower($ext), $allowed)) {
            echo "<script>alert('Format gambar tidak valid!');</script>";
            exit;
        }

        $newname = uniqid('produk_') . '.' . $ext;
        if (move_uploaded_file($tmp_file, $folder . $newname)) {
            $query = mysqli_query($conn, "INSERT INTO produk (nama_produk, gambar_produk, deskripsi, harga, stok)
                                          VALUES ('$nama_produk', '$newname', '$deskripsi', '$harga', '$stok')");
            echo $query
                ? "<script>alert('✅ Produk berhasil ditambahkan'); window.location='kelola_produk.php';</script>"
                : "<script>alert('❌ Gagal menambahkan produk ke database');</script>";
        } else {
            echo "<script>alert('Gagal mengunggah gambar!');</script>";
        }
    } else {
        echo "<script>alert('File gambar belum dipilih');</script>";
    }
}

// ==========================
// 🔹 HAPUS PRODUK
// ==========================
if (isset($_POST['hapus_produk'])) {
    $id_produk = $_POST['id_produk'];
    $ambil = mysqli_query($conn, "SELECT gambar_produk FROM produk WHERE id_produk='$id_produk'");
    $data = mysqli_fetch_assoc($ambil);
    if ($data && file_exists("../uploads/" . $data['gambar_produk'])) {
        unlink("../uploads/" . $data['gambar_produk']);
    }
    $hapus = mysqli_query($conn, "DELETE FROM produk WHERE id_produk='$id_produk'");
    if ($hapus) {
        echo "<script>alert('🗑️ Produk berhasil dihapus'); window.location='kelola_produk.php';</script>";
    } else {
        echo "<script>alert('❌ Gagal menghapus produk');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Kelola Produk - Admin Mama Dimsum</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="../css/styles_admin.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

    <style>
        .table-sm td, .table-sm th { padding: 6px 8px !important; vertical-align: middle; }
        .table img { border-radius: 6px; object-fit: cover; }
        .btn-sm { padding: 3px 8px !important; font-size: 0.85rem !important; }
        .modal-content { border-radius: 12px; }
        .modal-body label { font-weight: 600; }

        
    </style>
</head>

<body class="sb-nav-fixed">
    <!-- 🔹 Navbar (disamakan dengan index.php) -->
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3" href="index.php">Mama Dimsum Office</a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        
    </nav>

    <!-- 🔹 Sidebar (disamakan urutan & tampilan dengan index.php) -->
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <a class="nav-link" href="index.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Dashboard
                        </a>
                        <a class="nav-link active" href="kelola_produk.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-box"></i></div>
                            Kelola Produk
                        </a>
                        <a class="nav-link" href="kelola_pemesanan.php">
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

        <!-- 🔹 Konten utama (tidak diubah sama sekali) -->
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4 mt-4">
                    <h3 class="mb-4 fw-bold">Kelola Produk</h3>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0 fw-semibold">Daftar Produk</h5>
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#tambahProduk">
                            + Tambah Produk
                        </button>
                    </div>

                    <div class="table-responsive shadow-sm rounded-3">
                        <table class="table table-bordered table-striped table-sm align-middle text-center mb-0">
                            <thead class="text-white" style="background-color:#343a40;">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Produk</th>
                                    <th>Gambar</th>
                                    <th>Deskripsi</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $ambilsemuadataproduk = mysqli_query($conn, "SELECT * FROM produk");
                                $i = 1;
                                while ($data = mysqli_fetch_assoc($ambilsemuadataproduk)) {
                                    $id_produk   = $data['id_produk'];
                                    $nama_produk = $data['nama_produk'];
                                    $gambar      = $data['gambar_produk'];
                                    $deskripsi   = $data['deskripsi'];
                                    $harga       = $data['harga'];
                                    $stok        = $data['stok'];
                                ?>
                                <tr>
                                    <td><?= $i++; ?></td>
                                    <td><?= htmlspecialchars($nama_produk); ?></td>
                                    <td><img src="../uploads/<?= htmlspecialchars($gambar); ?>" width="70" height="70"></td>
                                    <td class="text-start"><?= htmlspecialchars($deskripsi); ?></td>
                                    <td>Rp <?= number_format($harga, 0, ',', '.'); ?></td>
                                    <td><?= $stok; ?></td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-1">
                                            <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $id_produk; ?>">Edit</button>
                                            <form action="" method="post" onsubmit="return confirm('Yakin ingin hapus produk ini?')">
                                                <input type="hidden" name="id_produk" value="<?= $id_produk; ?>">
                                                <button type="submit" name="hapus_produk" class="btn btn-danger btn-sm">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Modal Edit Produk -->
                                <div class="modal fade" id="editModal<?= $id_produk; ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="" method="post" enctype="multipart/form-data">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Produk</h5>
                                                </div>
                                                <div class="modal-body">
                                                    <input type="hidden" name="id_produk" value="<?= $id_produk; ?>">

                                                    <div class="mb-3">
                                                        <label>Nama Produk</label>
                                                        <input type="text" name="nama_produk" class="form-control" value="<?= $nama_produk; ?>" required>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label>Gambar Produk</label><br>
                                                        <img src="../uploads/<?= $gambar; ?>" width="80" class="mb-2"><br>
                                                        <input type="file" name="gambar_produk" class="form-control">
                                                        <small class="text-muted">Kosongkan jika tidak ingin mengganti</small>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label>Stok Produk</label>
                                                        <input type="number" name="stok" class="form-control" value="<?= $stok; ?>" required min="0">
                                                    </div>

                                                    <div class="mb-3">
                                                        <label>Deskripsi</label>
                                                        <textarea name="deskripsi" class="form-control" rows="3" required><?= $deskripsi; ?></textarea>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label>Harga</label>
                                                        <input type="number" name="harga" class="form-control" value="<?= $harga; ?>" required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" name="update_produk" class="btn btn-primary">Simpan</button>
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal Tambah Produk -->
    <div class="modal fade" id="tambahProduk" tabindex="-1" aria-labelledby="tambahProdukLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="tambahProdukLabel">Tambah Produk Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Gambar Produk</label>
                            <input type="file" name="gambar_produk" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Stok Awal</label>
                            <input type="number" name="stok" class="form-control" required min="0">
                        </div>
                        <div class="mb-3">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Harga</label>
                            <input type="number" name="harga" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="tambah_produk" class="btn btn-primary">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
<script>
  // Aktifkan fitur search & limit 10 baris
  new simpleDatatables.DataTable("table", {
    searchable: true,
    fixedHeight: true,
    perPage: 6,
    perPageSelect: false
  });
</script>

    <script src="../js/scripts_admin.js"></script>
</body>
</html>
