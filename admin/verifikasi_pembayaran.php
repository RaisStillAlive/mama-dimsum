<?php
require '../function.php';
session_start();

if (isset($_POST['id_pemesanan'])) {
    $id_pemesanan = (int)$_POST['id_pemesanan'];

    $update = mysqli_query($conn, "
        UPDATE pemesanan 
        SET status_pembayaran = 'Sudah Bayar'
        WHERE id_pemesanan = '$id_pemesanan'
    ");

    if ($update) {
        echo "<script>alert('Pembayaran berhasil diverifikasi!'); window.location='kelola_pemesanan.php';</script>";
    } else {
        echo "<script>alert('Gagal memverifikasi pembayaran.'); history.back();</script>";
    }
}
?>
