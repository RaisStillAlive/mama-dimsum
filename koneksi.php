<?php
$servername = "localhost"; // server
$username   = "root";      // user MySQL
$password   = "";          // password MySQL
$database   = "mama_dimsum"; // nama databasenya

// bikin koneksi coy
$koneksi = mysqli_connect($servername, $username, $password, $database);

// buat ngeCek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

echo "Koneksi berhasil!";
?>
