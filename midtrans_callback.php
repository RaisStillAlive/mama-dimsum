<?php
require 'function.php';
require_once 'vendor/autoload.php';

\Midtrans\Config::$serverKey = 'Mid-server-WnugUdUv2nP8mqhEUqmHd5i_';
\Midtrans\Config::$isProduction = false;
\Midtrans\Config::$isSanitized = true;
\Midtrans\Config::$is3ds = true;

// Ambil notifikasi dari Midtrans
$notif = new \Midtrans\Notification();

$order_id = $notif->order_id;
$transaction = $notif->transaction_status;
$fraud = $notif->fraud_status;

// === Tentukan status pembayaran ===
if ($transaction == 'capture' || $transaction == 'settlement') {
    $status_pembayaran = 'Sudah Bayar';
} elseif ($transaction == 'pending') {
    $status_pembayaran = 'Menunggu Verifikasi';
} elseif (in_array($transaction, ['deny', 'cancel', 'expire'])) {
    $status_pembayaran = 'Ditolak';
} else {
    $status_pembayaran = 'Belum Bayar';
}

// Update database
mysqli_query($conn, "
    UPDATE pemesanan 
    SET status_pembayaran = '$status_pembayaran'
    WHERE kode_midtrans = '$order_id'
");

// === Optional: ubah status pemesanan jadi 'Diproses' otomatis setelah bayar ===
if ($status_pembayaran == 'Sudah Bayar') {
    mysqli_query($conn, "
        UPDATE pemesanan 
        SET status_pemesanan = 'Diproses'
        WHERE kode_midtrans = '$order_id'
    ");
}

// Buat log debugging (opsional)
file_put_contents('callback_log.txt', date('Y-m-d H:i:s') . " | $order_id | $transaction | $status_pembayaran" . PHP_EOL, FILE_APPEND);

// Balasan ke Midtrans (wajib ada)
http_response_code(200);
echo 'OK';
