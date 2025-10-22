<?php
// =============================================
// SISTEM MULTI-LOGIN MAMA DIMSUM (Final Stable)
// =============================================

// Jalankan session hanya sekali & bedakan nama berdasarkan folder
if (session_status() === PHP_SESSION_NONE) {
    $path = strtolower($_SERVER['PHP_SELF']);
    session_name(str_contains($path, '/admin/') ? 'admin_session' : 'user_session');
    session_start();
}

// =============================================
// KONEKSI DATABASE
// =============================================
$conn = mysqli_connect("localhost", "root", "", "mama_dimsum");
if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// =============================================
// LOGIN PEMBELI
// =============================================
if (isset($_POST['user_pembeli'])) {
    $nomor_telepon = mysqli_real_escape_string($conn, $_POST['nomor_telepon']);
    $password = $_POST['password'];

    $cek = mysqli_query($conn, "SELECT * FROM user_pembeli WHERE nomor_telepon='$nomor_telepon'");
    if (mysqli_num_rows($cek) > 0) {
        $row = mysqli_fetch_assoc($cek);
        if ($row['password'] === $password || password_verify($password, $row['password'])) {
            $_SESSION['log'] = true;
            $_SESSION['id_pembeli'] = $row['id_pembeli'];
            $_SESSION['nomor_telepon'] = $row['nomor_telepon'];
            $_SESSION['nama_pembeli'] = $row['nama_pembeli'];

            if (isset($_SESSION['redirect_after_login'])) {
                $redirect = $_SESSION['redirect_after_login'];
                unset($_SESSION['redirect_after_login']);
                header("Location: $redirect");
            } else {
                header("Location: index.php");
            }
            exit;
        }
    }
    echo "<script>alert('Nomor telepon atau password salah!'); window.location='login.php';</script>";
    exit;
}

// =============================================
// LOGIN ADMIN
// =============================================
if (isset($_POST['user_admin'])) {
    $nama_admin = mysqli_real_escape_string($conn, $_POST['nama_admin']);
    $password   = $_POST['password'];

    $cek = mysqli_query($conn, "SELECT * FROM user_admin WHERE nama_admin='$nama_admin'");
    if (mysqli_num_rows($cek) > 0) {
        $row = mysqli_fetch_assoc($cek);
        if ($row['password'] === $password || password_verify($password, $row['password'])) {
            $_SESSION['log_admin']  = true;
            $_SESSION['nama_admin'] = $row['nama_admin'];
            header('Location: ./index.php');
            exit;
        }
    }
    echo "<script>alert('Nama admin atau password salah!'); window.location='login_admin.php';</script>";
    exit;
}

// =============================================
// REGISTER PEMBELI
// =============================================
if (isset($_POST['daftar'])) {
    $nomor_telepon = mysqli_real_escape_string($conn, $_POST['nomor_telepon']);
    $nama_pembeli  = mysqli_real_escape_string($conn, $_POST['nama_pembeli']);
    $password      = $_POST['password'];

    $cek = mysqli_query($conn, "SELECT * FROM user_pembeli WHERE nomor_telepon='$nomor_telepon'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Nomor telepon sudah terdaftar!'); window.location='register.php';</script>";
        exit;
    }

    $insert = mysqli_query($conn, "INSERT INTO user_pembeli (nomor_telepon, nama_pembeli, password) 
                                   VALUES ('$nomor_telepon', '$nama_pembeli', '$password')");

    if ($insert) {
        echo "<script>alert('Berhasil mendaftar! Silakan login.'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Gagal mendaftar!'); window.location='register.php';</script>";
    }
    exit;
}

// =============================================
// TAMBAH PEMESANAN
// =============================================
// function tambahPemesanan($nama_pemesan, $nomor_telepon, $id_produk, $topping, $jumlah, $metode_pembayaran, $catatan, $alamat, $total_harga, $id_pembeli)
// {
//     global $conn;

//     $cek = mysqli_query($conn, "SELECT stok FROM produk WHERE id_produk='$id_produk'");
//     $data = mysqli_fetch_assoc($cek);

//     if (!$data) {
//         echo "<script>alert('Produk tidak ditemukan!'); window.history.back();</script>";
//         exit;
//     }

//     if ($data['stok'] < $jumlah) {
//         echo "<script>alert('Stok tidak cukup! Sisa stok: {$data['stok']}'); window.history.back();</script>";
//         exit;
//     }

//     $kode_pemesanan = 'MD' . date('Ymd') . rand(1000, 9999);
//     $status_pemesanan  = 'Menunggu Konfirmasi';
//     $status_pembayaran = ($metode_pembayaran == 'Bayar di Tempat') ? 'Sudah Bayar' : 'Belum Bayar';

//     $query = "
//         INSERT INTO pemesanan 
//         (id_pembeli, kode_pemesanan, nama_pemesan, nomor_telepon, id_produk, topping, jumlah, metode_pembayaran, catatan, alamat, total_harga, tanggal_pemesanan, status_pemesanan, status_pembayaran)
//         VALUES 
//         ('$id_pembeli', '$kode_pemesanan', '$nama_pemesan', '$nomor_telepon', '$id_produk', '$topping', '$jumlah', '$metode_pembayaran', '$catatan', '$alamat', '$total_harga', NOW(), '$status_pemesanan', '$status_pembayaran')
//     ";

//     $insert = mysqli_query($conn, $query);

//     if ($insert) {
//         mysqli_query($conn, "UPDATE produk SET stok = stok - $jumlah WHERE id_produk='$id_produk'");
//         return true;
//     }
//     return false;
// }

// =============================================
// 7️⃣ UPDATE PRODUK (ADMIN)
// =============================================
if (isset($_POST['update_produk'])) {
    $id_produk   = $_POST['id_produk'];
    $nama_produk = $_POST['nama_produk'];
    $deskripsi   = $_POST['deskripsi'];
    $harga       = $_POST['harga'];
    $stok        = $_POST['stok'];

    if (isset($_FILES['gambar_produk']) && $_FILES['gambar_produk']['error'] == 0) {
        $nama_file = $_FILES['gambar_produk']['name'];
        $tmp_file  = $_FILES['gambar_produk']['tmp_name'];
        $folder    = "../uploads/";

        if (!is_dir($folder)) mkdir($folder, 0777, true);
        if (move_uploaded_file($tmp_file, $folder . $nama_file)) {
            $query = mysqli_query($conn, "UPDATE produk 
    SET nama_produk='$nama_produk', deskripsi='$deskripsi', harga='$harga', stok='$stok'
    WHERE id_produk='$id_produk'");
        } else {
            echo "<script>alert('Gagal upload gambar baru');</script>";
            exit;
        }
    } else {
        $query = mysqli_query($conn, "UPDATE produk 
            SET nama_produk='$nama_produk', deskripsi='$deskripsi', harga='$harga', stok='$stok'
            WHERE id_produk='$id_produk'");
    }

    if ($query) {
        echo "<script>alert('Produk berhasil diperbarui'); window.location='kelola_produk.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui produk');</script>";
    }
}

// =============================================
// 8️⃣ UPDATE PROFIL PEMBELI
// =============================================
if (isset($_POST['update_profil'])) {
    $id_pembeli   = $_POST['id_pembeli'];
    $nama_pembeli = mysqli_real_escape_string($conn, $_POST['nama_pembeli']);
    $nomor_telepon = mysqli_real_escape_string($conn, $_POST['nomor_telepon']);
    $password = $_POST['password'];

    if (!empty($password)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $queryupdate = mysqli_query($conn, "
            UPDATE user_pembeli 
            SET nama_pembeli='$nama_pembeli', nomor_telepon='$nomor_telepon', password='$hashed'
            WHERE id_pembeli='$id_pembeli'
        ");
    } else {
        $queryupdate = mysqli_query($conn, "
            UPDATE user_pembeli 
            SET nama_pembeli='$nama_pembeli', nomor_telepon='$nomor_telepon'
            WHERE id_pembeli='$id_pembeli'
        ");
    }

    if ($queryupdate) {
        echo "<script>alert('Profil berhasil diperbarui!'); window.location='profil.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui profil!'); window.location='profil.php';</script>";
    }
}

// =============================================
// 🔹 FUNGSI TAMBAH PEMESANAN MULTI PRODUK
// =============================================
function tambahPemesananMulti($id_pembeli, $nama_pemesan, $nomor_telepon, $metode_pembayaran, $catatan, $alamat, $total_harga, $keranjang)
{
    global $conn;

    // buat kode unik pemesanan
    $kode_pemesanan = 'MD' . date('Ymd') . rand(1000, 9999);
    $status_pemesanan  = 'Menunggu Konfirmasi';
    $status_pembayaran = ($metode_pembayaran == 'Bayar di Tempat') ? 'Sudah Bayar' : 'Belum Bayar';

    // simpan data utama ke tabel pemesanan
    $query_pemesanan = "
        INSERT INTO pemesanan 
        (id_pembeli, kode_pemesanan, nama_pemesan, nomor_telepon, metode_pembayaran, catatan, alamat, total_harga, tanggal_pemesanan, status_pemesanan, status_pembayaran)
        VALUES 
        ('$id_pembeli', '$kode_pemesanan', '$nama_pemesan', '$nomor_telepon', '$metode_pembayaran', '$catatan', '$alamat', '$total_harga', NOW(), '$status_pemesanan', '$status_pembayaran')
    ";

    if (mysqli_query($conn, $query_pemesanan)) {
        $id_pemesanan = mysqli_insert_id($conn);

        // simpan setiap item ke tabel pemesanan_detail
        foreach ($keranjang as $item) {
            $id_produk = $item['id_produk'];
            $jumlah = $item['jumlah'];
            $harga_satuan = $item['harga_satuan'];
            $subtotal = $item['subtotal'];

            mysqli_query($conn, "
                INSERT INTO pemesanan_detail (id_pemesanan, id_produk, jumlah, harga_satuan, subtotal)
                VALUES ('$id_pemesanan', '$id_produk', '$jumlah', '$harga_satuan', '$subtotal')
            ");

            // kurangi stok produk
            mysqli_query($conn, "UPDATE produk SET stok = stok - $jumlah WHERE id_produk = '$id_produk'");
        }

        return true;
    }
    return false;
}


?>
