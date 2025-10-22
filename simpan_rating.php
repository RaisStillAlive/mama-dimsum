<?php
require 'function.php';

// Pastikan user login
if (!isset($_SESSION['id_pembeli'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location='login.php';</script>";
    exit;
}

$id_pembeli = $_SESSION['id_pembeli'];
$id_pemesanan = $_POST['id_pemesanan'] ?? '';
$id_produk = $_POST['id_produk'] ?? '';
$rating = (int)($_POST['rating'] ?? 0);
$komentar = mysqli_real_escape_string($conn, trim($_POST['komentar'] ?? ''));

// Validasi input
if (empty($id_pemesanan) || empty($id_produk) || $rating < 1 || $rating > 5) {
    echo "<script>alert('Input tidak valid!'); window.location='riwayat_pemesanan.php';</script>";
    exit;
}

// Pastikan pesanan milik user dan sudah selesai
$cek = mysqli_query($conn, "
    SELECT p.id_pemesanan
    FROM pemesanan p
    JOIN pemesanan_detail d ON p.id_pemesanan = d.id_pemesanan
    WHERE p.id_pemesanan='$id_pemesanan' 
      AND d.id_produk='$id_produk'
      AND p.id_pembeli='$id_pembeli' 
      AND p.status_pemesanan='Selesai'
");
if (mysqli_num_rows($cek) == 0) {
    echo "<script>alert('Pesanan belum selesai atau tidak valid.'); window.location='riwayat_pemesanan.php';</script>";
    exit;
}

// Cek apakah produk sudah pernah diberi ulasan oleh user
$cek_ulasan = mysqli_query($conn, "
    SELECT id_riwayat 
    FROM riwayat_pemesanan 
    WHERE id_pembeli='$id_pembeli' 
      AND id_pemesanan='$id_pemesanan'
      AND id_produk='$id_produk'
");

if (mysqli_num_rows($cek_ulasan) > 0) {
    // Update ulasan
    mysqli_query($conn, "
        UPDATE riwayat_pemesanan 
        SET rating='$rating', komentar='$komentar', tanggal_selesai=NOW() 
        WHERE id_pembeli='$id_pembeli' 
          AND id_pemesanan='$id_pemesanan'
          AND id_produk='$id_produk'
    ");
} else {
    // Insert ulasan baru
    mysqli_query($conn, "
        INSERT INTO riwayat_pemesanan (id_pembeli, id_pemesanan, id_produk, rating, komentar, tanggal_selesai)
        VALUES ('$id_pembeli', '$id_pemesanan', '$id_produk', '$rating', '$komentar', NOW())
    ");
}

/* ------------------------------------------------------
   UPDATE RATA-RATA RATING PRODUK BERDASARKAN ULASAN
------------------------------------------------------ */
mysqli_query($conn, "
    UPDATE produk p
    JOIN (
        SELECT id_produk, ROUND(AVG(rating), 1) AS avg_rating
        FROM riwayat_pemesanan
        WHERE rating IS NOT NULL
        GROUP BY id_produk
    ) x ON p.id_produk = x.id_produk
    SET p.rating = x.avg_rating
");

echo "<script>alert('Terima kasih atas rating kamu!'); window.location='riwayat_pemesanan.php';</script>";
?>
