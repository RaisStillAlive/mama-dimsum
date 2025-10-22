<?php
require 'function.php';

// Tidak perlu session_start() ulang karena sudah di-handle di function.php
if (isset($_POST['upload'])) {
    $id_pemesanan = (int)$_POST['id_pemesanan'];

    // 🔎 Cek apakah ID pesanan valid
    $cek = mysqli_query($conn, "SELECT id_pembeli, status_pembayaran FROM pemesanan WHERE id_pemesanan='$id_pemesanan'");
    if (mysqli_num_rows($cek) == 0) {
        echo "<script>alert('Pesanan tidak ditemukan.'); window.location='pesanan.php';</script>";
        exit;
    }

    $data = mysqli_fetch_assoc($cek);
    $id_pembeli = $data['id_pembeli'];

    // ✅ Pastikan hanya pemilik pesanan yang bisa upload
    if (!isset($_SESSION['id_pembeli']) || $_SESSION['id_pembeli'] != $id_pembeli) {
        echo "<script>alert('Akses ditolak! Ini bukan pesanan Anda.'); window.location='pesanan.php';</script>";
        exit;
    }

    // 🚫 Cegah upload ulang jika sudah diverifikasi
    if ($data['status_pembayaran'] == 'Sudah Bayar') {
        echo "<script>alert('Pesanan ini sudah diverifikasi dan tidak bisa diubah.'); window.location='pesanan.php';</script>";
        exit;
    }

    // 📁 Folder simpan bukti
    $folder = "uploads/bukti/";
    if (!is_dir($folder)) mkdir($folder, 0777, true);

    // 📸 Validasi file
    if (isset($_FILES['bukti']) && $_FILES['bukti']['error'] == 0) {
        $namaFile = "bukti_" . date('Ymd_His') . "_" . rand(1000,9999) . "." . pathinfo($_FILES['bukti']['name'], PATHINFO_EXTENSION);
        $target = $folder . $namaFile;

        $tipe = strtolower(pathinfo($target, PATHINFO_EXTENSION));
        $ukuran = $_FILES['bukti']['size'];
        $validTipe = ['jpg', 'jpeg', 'png'];

        if (!in_array($tipe, $validTipe)) {
            echo "<script>alert('Format file tidak valid. Harus JPG/PNG.'); window.location='pesanan.php';</script>";
            exit;
        }

        if ($ukuran > 2 * 1024 * 1024) {
            echo "<script>alert('Ukuran file terlalu besar (maksimal 2MB).'); window.location='pesanan.php';</script>";
            exit;
        }

        // 🚀 Upload file ke server
        if (move_uploaded_file($_FILES['bukti']['tmp_name'], $target)) {
            $update = mysqli_query($conn, "
                UPDATE pemesanan 
                SET bukti_pembayaran = '$target', status_pembayaran = 'Menunggu Verifikasi'
                WHERE id_pemesanan = '$id_pemesanan'
            ");

            if ($update) {
                echo "<script>alert('✅ Bukti pembayaran berhasil diupload! Menunggu verifikasi admin.'); window.location='pesanan.php';</script>";
            } else {
                echo "<script>alert('❌ Gagal menyimpan ke database.'); window.location='pesanan.php';</script>";
            }
        } else {
            echo "<script>alert('❌ Gagal mengupload file ke server.'); window.location='pesanan.php';</script>";
        }
    } else {
        echo "<script>alert('Harap pilih file bukti pembayaran.'); window.location='pesanan.php';</script>";
    }
}
?>
