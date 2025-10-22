<?php
session_name('admin_session');
session_start();

if (!isset($_SESSION['log_admin'])) {
    header('Location: login_admin.php');
    exit;
}
?>
