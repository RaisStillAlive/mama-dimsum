<?php
require 'function.php';
require_once 'vendor/autoload.php';

\Midtrans\Config::$serverKey = 'Mid-server-WnugUdUv2nP8mqhEUqmHd5i_'; // isi dengan server key kamu
\Midtrans\Config::$isProduction = false; // true kalau sudah live

// Ambil notifikasi dari Midtrans
$json = file_get_contents('php://input');
$notif = json_decode($json);

if (!$notif || !isset($notif->order_id)) {
    http_response_code(400);
    echo "Invalid notification";
    exit;
}

$order_id = $notif->order_id;
$status   = $notif->transaction_status;
$type     = $notif->payment_type ?? '';
$fraud    = $notif->fraud_status ?? '';

$status_bayar = 'Belum Bayar';

// Tentukan status berdasarkan notifikasi
if ($status == 'capture' || $status == 'settlement') {
    $status_bayar = 'Sudah Bayar';
} elseif ($status == 'pending') {
    $status_bayar = 'Menunggu Verifikasi';
} elseif ($status == 'deny' || $status == 'cancel' || $status == 'expire') {
    $status_bayar = 'Ditolak';
}

// Update ke database berdasarkan kode_midtrans
mysqli_query($conn, "
  UPDATE pemesanan 
  SET status_pembayaran = '$status_bayar'
  WHERE kode_midtrans = '$order_id'
");

http_response_code(200);
echo "OK";
