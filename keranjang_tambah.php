<?php
require 'function.php';

if (!isset($_SESSION['log'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id_produk'])) {
    $id_produk = $_GET['id_produk'];
    $result = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk = '$id_produk'");
    $produk = mysqli_fetch_assoc($result);

    if (!$produk) {
        echo "<script>alert('Produk tidak ditemukan'); window.location='index.php';</script>";
        exit;
    }

    // Tambahkan ke session keranjang
    if (!isset($_SESSION['keranjang'])) {
        $_SESSION['keranjang'] = [];
    }

    if (isset($_SESSION['keranjang'][$id_produk])) {
        $_SESSION['keranjang'][$id_produk]['jumlah']++;
    } else {
        $_SESSION['keranjang'][$id_produk] = [
            'id_produk' => $produk['id_produk'],
            'nama_produk' => $produk['nama_produk'],
            'harga' => $produk['harga'],
            'gambar' => $produk['gambar_produk'],
            'stok' => $produk['stok'],
            'jumlah' => 1
        ];
    }

    echo "<script>alert('Produk ditambahkan ke keranjang'); window.location='index.php';</script>";
} else {
    header("Location: index.php");
    exit;
}
?>
