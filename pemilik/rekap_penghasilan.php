<?php
require '../function.php';

// === FILTER TANGGAL & BULAN ===
$filter_tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');
$filter_bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('Y-m');

// === QUERY TOTAL PENDAPATAN PER HARI ===
$q_harian = mysqli_query($conn, "
    SELECT SUM(total_harga) AS total_harian 
    FROM pemesanan 
    WHERE DATE(tanggal_pemesanan) = '$filter_tanggal'
    AND status_pemesanan = 'Selesai'
");
$harian = mysqli_fetch_assoc($q_harian)['total_harian'] ?? 0;

// === QUERY TOTAL PENDAPATAN PER BULAN ===
$q_bulanan = mysqli_query($conn, "
    SELECT SUM(total_harga) AS total_bulanan 
    FROM pemesanan 
    WHERE DATE_FORMAT(tanggal_pemesanan, '%Y-%m') = '$filter_bulan'
    AND status_pemesanan = 'Selesai'
");
$bulanan = mysqli_fetch_assoc($q_bulanan)['total_bulanan'] ?? 0;

// === DATA TRANSAKSI SELESAI ===
$q_data = mysqli_query($conn, "
    SELECT * FROM pemesanan 
    WHERE status_pemesanan = 'Selesai'
    ORDER BY tanggal_pemesanan DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Rekap Penghasilan - Pemilik</title>
  <link href="../css/styles_admin.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="sb-nav-fixed">
<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
  <a class="navbar-brand ps-3" href="index.php">Mama Dimsum Owner</a>
</nav>

<div id="layoutSidenav">
  <div id="layoutSidenav_content">
    <main class="container-fluid px-4 mt-4">

      <h3 class="mb-4">📊 Rekap Penghasilan (Pemilik)</h3>

      <!-- === FILTER AREA === -->
      <div class="row mb-4">
        <div class="col-md-6">
          <form method="get" class="d-flex align-items-end gap-2">
            <div>
              <label class="form-label fw-bold">Filter Per Tanggal</label>
              <input type="date" name="tanggal" class="form-control" value="<?= $filter_tanggal; ?>">
            </div>
            <button type="submit" class="btn btn-primary">Terapkan</button>
          </form>
        </div>
        <div class="col-md-6">
          <form method="get" class="d-flex align-items-end gap-2">
            <div>
              <label class="form-label fw-bold">Filter Per Bulan</label>
              <input type="month" name="bulan" class="form-control" value="<?= $filter_bulan; ?>">
            </div>
            <button type="submit" class="btn btn-success">Terapkan</button>
          </form>
        </div>
      </div>

      <!-- === RINGKASAN PENDAPATAN === -->
      <div class="row mb-4">
        <div class="col-md-6">
          <div class
