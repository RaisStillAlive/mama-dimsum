<?php
require 'function.php';
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Website Mama Dimsum</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Font Awesome icons (free version)-->
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css" />
        <link href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,100,300,700" rel="stylesheet" type="text/css" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles_index.css" rel="stylesheet" />
    </head>
    <body id="page-top">
        <!-- Navbar -->
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">Mama Dimsum</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarResponsive">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link " href="index.php">Beranda</a></li>
          <li class="nav-item"><a class="nav-link" href="pemesanan.php">Keranjang</a></li>
          <li class="nav-item"><a class="nav-link" href="pesanan.php">Pesanan</a></li>
          <li class="nav-item"><a class="nav-link" href="pengiriman.php">Pengiriman</a></li>
          <li class="nav-item"><a class="nav-link" href="riwayat_pemesanan.php">Riwayat</a></li>
          <li class="nav-item"><a class="nav-link active" href="tentangkami.php">Tentang Kami</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" data-bs-toggle="dropdown">Akun</a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
              <li><a class="dropdown-item" href="profil.php">Profil</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="logout.php">Log Out</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>
        <!-- Masthead-->
        <header class="masthead">
            <div class="container">
                <div class="masthead-heading text-uppercase">SELAMAT DATANG!</div>
            </div>
        </header>
        <!-- Services-->
        
        <!-- Portfolio Grid-->
        <!-- About-->
        <section class="page-section" id="Tentang kami">
            <div class="container">
                <div class="text-center">
                    <h2 class="section-heading text-uppercase">Tentang Kami</h2>
                    <h3 class="section-subheading text-muted"></h3>
                </div>
                <ul class="timeline">
                    <li>
                        <div class="timeline-image"><img class="rounded-circle img-fluid" src="assets/img_index/about/dimsum.jpg" alt="..." /></div>
                        <div class="timeline-panel">
                            <div class="timeline-heading">
                                <h4>2023-Saat Ini</h4>
                                <h4 class="subheading">Sejarah Mama Dimsum</h4>
                            </div>
                            <div class="timeline-body"><p class="text-muted">Mama Dimsum adalah usaha rumahan yang berdiri sejak tahun 2023 di Kabupaten Bogor. Usaha ini berawal dari hobi memasak dan semangat seorang ibu rumah tangga dalam menyajikan makanan sehat dan praktis untuk keluarga. Berkat dorongan dari keluarga dan pelanggan sekitar, Mama Dimsum mulai memasarkan produknya secara luas melalui media sosial dan promosi dari mulut ke mulut.</p></div>
                        </div>
                    </li>
                    <li class="timeline-inverted">
                        <div class="timeline-image"><img class="rounded-circle img-fluid" src="assets/img_index/about/2.jpg" alt="..." /></div>
                        <div class="timeline-panel">
                            <div class="timeline-heading">
                                <h4>2024</h4>
                                <h4 class="subheading">Kemajuan</h4>
                            </div>
                            <div class="timeline-body"><p class="text-muted">Dalam waktu singkat, Mama Dimsum berhasil menarik perhatian konsumen karena cita rasa autentik, bahan-bahan segar, dan harga yang terjangkau. Dimsum yang dijual pun dibuat sendiri (homemade), tanpa bahan pengawet, dan selalu disajikan dalam kondisi fresh setiap hari.</p></div>
                        </div>
                    </li>
                    <li>
                        <div class="timeline-image"><img class="rounded-circle img-fluid" src="assets/img_index/about/halal.jpeg" alt="..." /></div>
                        <div class="timeline-panel">
                            <div class="timeline-heading">
                                <h4>Bersertifikasi Halal</h4>
                                <h4 class="subheading"></h4>
                            </div>
                            <div class="timeline-body"><p class="text-muted">Seluruh produk Mama Dimsum dibuat menggunakan bahan-bahan yang dijamin halal, tanpa campuran bahan terlarang, dan diproses sesuai dengan standar kebersihan dan syariat Islam. Proses produksi dilakukan secara rumahan, higienis, dan selalu memperhatikan keamanan pangan.</p></div>
                        </div>
                    </li>
                    <li class="timeline-inverted">
                        <div class="timeline-image"><img class="rounded-circle img-fluid" src="assets/img_index/about/dialogflow.png" alt="..." /></div>
                        <div class="timeline-panel">
                            <div class="timeline-heading">
                                <h4>Dialogflow</h4>
                                <h4 class="subheading">Chatbot Pada Web Kami</h4>
                            </div>
                            <div class="timeline-body"><p class="text-muted">Dengan adanya chatbot ini, pelanggan dapat melakukan pemesanan dan bertanya informasi tanpa harus menunggu admin membalas secara manual. Chatbot kami aktif 24 jam, dapat digunakan kapan saja, dan dirancang dengan bahasa yang ramah, sopan, serta mudah dipahami.</p></div>
                        </div>
                    </li>
                    <li class="timeline-inverted">
                        <div class="timeline-image">
                            <h4>
                                AYO
                                <br />
                                DUKUNG
                                <br />
                                UMKM!
                            </h4>
                        </div>
                    </li>
                </ul>
            </div>
        </section>
        <!-- Team-->
        <section class="page-section bg-light" id="team">
            <div class="container">
                <div class="text-center">
                    <h2 class="section-heading text-uppercase">Our Amazing Team</h2>
                    <h3 class="section-subheading text-muted">Pendukung Usaha</h3>
                </div>
                <div class="row">
                    <div class="col-lg-4">
                        <div class="team-member">
                            <img class="mx-auto rounded-circle" src="assets/img_index/team/foto1.jpg" alt="..." />
                            <h4>Muhammad Rais Agung Subakti</h4>
                            <p class="text-muted">Web Developer</p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                    </div>
                    <div class="col-lg-4">
                        <div class="team-member">
                            <img class="mx-auto rounded-circle" src="assets/img_index/team/owner.jpg" alt="..." />
                            <h4>Suaebatul Islamiyah</h4>
                            <p class="text-muted">Owner Of Mama Dimsum</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                </div>
            </div>
        </section>

     <!-- ========== FOOTER ========== -->
<footer class="text-white mt-5" style="background: linear-gradient(180deg, #1b1b1b, #111);">
  <div class="container py-5">
    <div class="row gy-4">
      <div class="col-lg-4 col-md-6">
        <h4 class="fw-bold mb-3" style="color: #ffcc00;">
          <i class="bi bi-cup-hot-fill me-2"></i>Mama Dimsum
        </h4>
        <p class="text-light small">
          Nikmati dimsum hangat dan lembut setiap hari.  
          Pesan dengan mudah, bayar fleksibel, dan rasakan sensasi oriental yang otentik!
        </p>
      </div>

      <div class="col-lg-4 col-md-6">
        
      </div>

      <div class="col-lg-4 col-md-12">
        <h5 class="fw-bold mb-3" style="color: #ffcc00;">Hubungi Kami</h5>
        <ul class="list-unstyled text-light small">
          <li class="mb-2"><i class="bi bi-geo-alt-fill text-warning me-2"></i> Cijeruk, Kab. Bogor, Jawa Barat</li>
          <li><i class="bi bi-envelope-fill text-warning me-2"></i> support@mamadimsum.id</li>
        </ul>
        <a href="https://wa.me/6285890079809" target="_blank" class="btn btn-outline-success mt-3 w-100 fw-semibold">
          <i class="fab fa-whatsapp"></i> Hubungi via WhatsApp
        </a>
      </div>
    </div>
  </div>
  <div class="text-center py-3 mt-4 border-top border-secondary" style="background-color:#0d0d0d;">
    <small>© <?= date('Y'); ?> <strong style="color:#ffcc00;">Mama Dimsum</strong> • All Rights Reserved</small>
  </div>
</footer>

          <script src="https://www.gstatic.com/dialogflow-console/fast/messenger/bootstrap.js?v=1"></script>
<df-messenger
  intent="WELCOME"
  chat-title="Bot Mama Dimsum"
  agent-id="13dda92a-cdd9-4430-b225-e1c0ef1ddf74"
  language-code="en"
></df-messenger>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
        <!-- * *                               SB Forms JS                               * *-->
        <!-- * * Activate your form at https://startbootstrap.com/solution/contact-forms * *-->
        <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
        <script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script>
    </body>
    

</html>