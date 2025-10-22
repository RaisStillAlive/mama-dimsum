<?php
require 'function.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Pembeli - Mama Dimsum</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="css/styles_index.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #ffb347, #ffcc33);
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      color: #333;
    }

    main {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px 20px;
    }

    .login-container {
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

    .login-header {
      background: linear-gradient(90deg, #ff6a00, #ffb300);
      color: white;
      text-align: center;
      padding: 25px 10px 20px;
    }

    .login-header img {
      width: 50px;
      margin-bottom: 10px;
    }

    .login-header h2 {
      margin: 0;
      font-size: 1.8rem;
      font-weight: 700;
    }

    .login-header p {
      margin-top: 5px;
      font-size: 0.9rem;
      opacity: 0.9;
    }

    .login-box {
      padding: 25px;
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
      background-color: #fafafa;
      transition: 0.25s ease;
      box-sizing: border-box;
    }

    input:focus {
      border-color: #ff9800;
      outline: none;
      box-shadow: 0 0 5px rgba(255,152,0,0.3);
    }

    .btn-primary {
      width: 100%;
      background: linear-gradient(90deg, #ff7043, #ff9800);
      color: white;
      border: none;
      padding: 12px;
      border-radius: 8px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
    }

    .btn-primary:hover {
      background: linear-gradient(90deg, #ff9800, #ff7043);
      transform: scale(1.03);
    }

    .signup-link {
      text-align: center;
      margin-top: 18px;
      font-size: 0.9rem;
    }

    .signup-link a {
      color: #ff7043;
      font-weight: 600;
      text-decoration: none;
      transition: 0.3s;
    }

    .signup-link a:hover {
      text-decoration: underline;
    }

    footer {
      background: linear-gradient(180deg, #1b1b1b, #111);
      color: #fff;
      margin-top: auto;
    }
  </style>
</head>
<body>

  <main>
    <div class="login-container">
      <div class="login-header">
        <img src="assets/img_index/dimsum.png" alt="Logo Mama Dimsum">
        <h2>Mama Dimsum</h2>
        <p>Selamat datang kembali, pelanggan setia!</p>
      </div>

      <div class="login-box">
        <form method="post">
          <div class="input-group">
            <label for="phone">Nomor Telepon</label>
            <input type="tel" name="nomor_telepon" id="phone" placeholder="Masukkan nomor telepon Anda" required>
          </div>

          <div class="input-group">
            <label for="password">Kata Sandi</label>
            <input type="password" name="password" id="password" placeholder="Masukkan kata sandi" required>
          </div>

          <button class="btn-primary" type="submit" name="user_pembeli">Masuk</button>
        </form>

        <div class="signup-link">
          Belum punya akun? <a href="register.php">Daftar sekarang</a>
        </div>
      </div>
    </div>
  </main>

  <!-- FOOTER -->
  <footer class="text-white">
    <div class="text-center py-3 border-top border-secondary" style="background-color:#0d0d0d;">
      <small>© <?= date('Y'); ?> <strong style="color:#ffcc00;">Mama Dimsum</strong> • All Rights Reserved</small>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://www.gstatic.com/dialogflow-console/fast/messenger/bootstrap.js?v=1"></script>
<df-messenger
  intent="WELCOME"
  chat-title="Bot Mama Dimsum"
  agent-id="13dda92a-cdd9-4430-b225-e1c0ef1ddf74"
  language-code="en"
></df-messenger>

</body>
</html>
