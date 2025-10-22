<?php
require 'function.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    if (isset($_SESSION['keranjang'][$id])) {
        unset($_SESSION['keranjang'][$id]);
    }
}

header("Location: pemesanan.php");
exit;
?>
