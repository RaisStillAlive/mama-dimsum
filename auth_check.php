<?php
session_start();
if (!isset($_SESSION['log'])) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header('Location: login.php');
    exit;
}
?>
