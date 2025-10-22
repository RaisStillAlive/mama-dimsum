<?php
// Jalankan session dengan aman
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require 'function.php';
require_once 'vendor/autoload.php';

// === Konfigurasi Midtrans ===
\Midtrans\Config::$serverKey = 'Mid-server-WnugUdUv2nP8mqhEUqmHd5i_'; // Ganti dengan server key kamu
\Midtrans\Config::$isProduction = false; // true kalau sudah live
\Midtrans\Config::$isSanitized = true;
\Midtrans\Config::$is3ds = true;

// === Ambil data dari body JSON ===
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data || !isset($data['kodePesanan']) || !isset($data['total']) || !isset($data['metode'])) {
    echo json_encode(['error' => 'Data pembayaran tidak lengkap']);
    exit;
}

$kode = mysqli_real_escape_string($conn, $data['kodePesanan']);
$total = (int)$data['total'];
$metode = strtolower(trim($data['metode']));

// Cek data pesanan dari database
$pemesanan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pemesanan WHERE kode_pemesanan = '$kode'"));
if (!$pemesanan) {
    echo json_encode(['error' => 'Pesanan tidak ditemukan']);
    exit;
}

// === Cegah order_id duplikat ===
$order_id = $kode . '-' . time();

// === Siapkan parameter Midtrans ===
$params = [
    'transaction_details' => [
        'order_id' => $order_id,
        'gross_amount' => $total
    ],
    'customer_details' => [
        'first_name' => $_SESSION['nama_pembeli'] ?? $pemesanan['nama_pemesan'],
        'email' => $_SESSION['email'] ?? 'pelanggan@mamadimsum.id',
        'phone' => $pemesanan['nomor_telepon'] ?? '',
        'billing_address' => [
            'address' => $pemesanan['alamat'] ?? ''
        ]
    ],
    'item_details' => [
        [
            'id' => $kode,
            'price' => $total,
            'quantity' => 1,
            'name' => 'Pembayaran Pesanan Mama Dimsum'
        ]
    ]
];

// === Pilih channel sesuai metode ===
if ($metode === 'qris') {
    // Midtrans akan arahkan ke QRIS (GoPay channel)
    $params['enabled_payments'] = ['gopay'];
} elseif ($metode === 'bank bca' || $metode === 'bca') {
    $params['enabled_payments'] = ['bca_va'];
} else {
    // fallback — kalau metode tidak dikenal
    echo json_encode(['error' => 'Metode pembayaran tidak dikenali']);
    exit;
}

// === Proses ke Midtrans ===
try {
    $snapToken = \Midtrans\Snap::getSnapToken($params);

    // Simpan token & kode unik ke database
    mysqli_query($conn, "
        UPDATE pemesanan 
        SET snap_token = '$snapToken',
            kode_midtrans = '$order_id'
        WHERE kode_pemesanan = '$kode'
    ");

    echo json_encode(['snapToken' => $snapToken]);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
