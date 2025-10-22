<?php
require 'function.php';
session_start();

if (isset($_POST['konfirmasi'])) {
    $id_pemesanan = (int)$_POST['id_pemesanan'];

    $update = mysqli_query($conn, "
        UPDATE pemesanan 
        SET status_pembayaran = 'Menunggu Verifikasi'
        WHERE id_pemesanan = '$id_pemesanan'
    ");

    if ($update) {
        echo "<script>alert('Pembayaran dikonfirmasi! Admin akan memverifikasi.'); window.location='pesanan.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui status pembayaran.'); window.location='pesanan.php';</script>";
    }
} else {
    header("Location: pesanan.php");
    exit;
}
?>
