<?php
session_start();
unset($_SESSION['log_admin']);
unset($_SESSION['nama_admin']);
header('Location: login_admin.php');
exit;
?>
