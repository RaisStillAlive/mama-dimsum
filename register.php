<?php
require 'function.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akun - Mama Dimsum</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="css/styles_index.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #ffb347, #ffcc33);
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      color: #333;
    }

    .register-container {
      width: 100%;
      max-width: 420px;
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
      overflow: hidden;
      animation: fadeIn 0.6s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .register-header {
      background: linear-gradient(90deg, #ff6a00, #ffb300);
      color: white;
      text-align: center;
      padding: 25px 10px 20px;
    }

    .register-header img {
      width: 50px;
      margin-bottom: 10px;
    }

    .register-header h2 {
      margin: 0;
      font-size: 1.8rem;
      font-weight: 700;
    }

    .register-header p {
      margin-top: 6px;
      font-size: 0.9rem;
      opacity: 0.95;
    }

    .register-box {
      padding: 30px 35px 40px;
    }

    .input-group {
      margin-bottom: 18px;
      display: flex;
      flex-direction: column;
    }

    label {
      font-weight: 600;
      margin-bottom: 6px;
      font-size: 0.9rem;
      color: #444;
    }

    input {
      width: 100%;
      padding: 12px 14px;
      border: 1.5px solid #ddd;
      border-radius: 10px;
      font-size: 0.95rem;
      transition: 0.25s ease;
      background-color: #fafafa;
      box-sizing: border-box;
    }

    input:focus {
      border-color: #ff9800;
      background-color: #fff;
      outline: none;
      box-shadow: 0 0 6px rgba(255,152,0,0.3);
    }

    .btn-primary {
      width: 100%;
      background: linear-gradient(90deg, #ff6a00, #ffb300);
      color: white;
      border: none;
      padding: 13px;
      border-radius: 10px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-top: 8px;
    }

    .btn-primary:hover {
      background: linear-gradient(90deg, #ffb300, #ff6a00);
      transform: translateY(-1px);
    }

    .signup-link {
      text-align: center;
      margin-top: 22px;
      font-size: 0.9rem;
    }

    .signup-link a {
      color: #ff6a00;
      font-weight: 600;
      text-decoration: none;
      transition: 0.3s;
    }

    .signup-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>

<body>
  <div class="register-container">
    <div class="register-header">
      <img src="assets/img_index/dimsum.png" alt="Logo Mama Dimsum">
      <h2>Mama Dimsum</h2>
      <p>Buat akunmu dan nikmati hidangan lezat kami!</p>
    </div>

    <div class="register-box">
      <form method="post">
        <div class="input-group">
          <label for="nama">Nama Lengkap</label>
          <input type="text" name="nama_pembeli" id="nama" placeholder="Nama Lengkap Anda" required>
        </div>

        <div class="input-group">
          <label for="phone">Nomor Telepon</label>
          <input type="tel" name="nomor_telepon" id="phone" placeholder="Nomor Telepon Aktif Anda" required>
        </div>

        <div class="input-group">
          <label for="password">Kata Sandi</label>
          <input type="password" name="password" id="password" placeholder="Minimal 6 karakter" required>
        </div>

        <button class="btn-primary" type="submit" name="daftar">Daftar Sekarang</button>
      </form>

      <div class="signup-link">
        Sudah punya akun? <a href="login.php">Login di sini</a>
      </div>
    </div>
  </div>

 <script src="https://www.gstatic.com/dialogflow-console/fast/messenger/bootstrap.js?v=1"></script>
<df-messenger
  intent="WELCOME"
  chat-title="Bot Mama Dimsum"
  agent-id="13dda92a-cdd9-4430-b225-e1c0ef1ddf74"
  language-code="en"
></df-messenger> 
  
</body>
</html>
