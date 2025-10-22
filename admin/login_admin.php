<?php
session_name('session_admin');
session_start();
require '../function.php';

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Login</title>
    <link rel="stylesheet" href="../css/styles_login.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h2>SELAMAT DATANG ADMIN</h2>
            <p>Silakan masukkan informasi Anda untuk login!</p>
            <form method="post">
                <div class="input-group">
                    <label for="buyerName">Nama </label>
                    <input type="text" name="nama_admin" id="buyerName" placeholder="Nama Lengkap Anda" required>
                </div>
                
                <div class="input-group">
                    <label for="password">Kata Sandi</label>
                    <input type="password" name="password" id="password" placeholder="Kata Sandi Anda" required>
                </div>
                <!-- <a href=""' class="forgot-password">Lupa kata sandi?</a> -->
                <button type="submit" name="user_admin" class="btn btn-primary">LOGIN</button>
            </form>
            <div class="social-login">
            </div>
           
        </div>
    </div>

    
</body>
</html>
