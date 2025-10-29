<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tentang Kami | Sistem Akademik Kampus</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
  /* === Global Style (Konsisten dengan Halaman Utama) === */
  body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(180deg, #FFFBDE 0%, #91C8E4 100%);
    color: #2e3d2f;
    margin: 0;
  }

  h1, h2, h3, h4, h5 {
    font-weight: 600;
    color: #4682A9;
  }

  p {
    font-size: 1rem;
    line-height: 1.8;
    color: #37474f;
  }

  /* === Navbar === */
  .navbar {
    background-color: #4682A9;
  }
  .navbar-brand {
    font-weight: 600;
  }

  /* === Section 1: Tentang Pengembang === */
  .about-section {
    padding: 60px 0;
    background-color: #91C8E4;
    display: flex;
    align-items: center;
    min-height: 90vh; /* supaya tetap terlihat proporsional di satu layar */
  }

  .about-section img {
    width: 70%;
    max-width: 280px;
    height: auto;
    display: block;
    margin: 0 auto;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
  }

  .about-section h2 {
    color: #FFFBDE;
    font-weight: 700;
    font-size: 1.8rem;
    margin-bottom: 15px;
  }

  .about-section p {
    font-size: 1rem;
    line-height: 1.7;
    color: #f4f4f4;
    margin-bottom: 10px;
  }

  /* === Section 2: Tentang Sistem === */
  .brand-section {
    padding: 70px 0;
    background-color: #FFFBDE;
    backdrop-filter: blur(4px);
    display: flex;
    align-items: center;
    min-height: 90vh;
  }

  .brand-section img {
    width: 180px;
    display: block;
    margin: 0 auto;
  }

  .brand-section h2 {
    color: #4682A9;
    font-weight: 700;
    font-size: 1.8rem;
    margin-bottom: 15px;
  }

  .brand-section p {
    color: #37474f;
  }

  /* === Footer === */
  footer {
    background-color: #4682A9;
    color: white;
    padding: 25px 0;
    text-align: center;
    font-size: 0.9rem;
  }

  /* === Responsif === */
  @media (max-width: 768px) {
    .about-section, .brand-section {
      text-align: center;
      flex-direction: column;
      padding: 40px 15px;
      min-height: auto;
    }

    .about-section img, .brand-section img {
      width: 60%;
      max-width: 220px;
      margin-bottom: 25px;
    }

    .about-section h2, .brand-section h2 {
      font-size: 1.5rem;
    }
  }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Sistem Akademik Kampus</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="tampil_mahasiswa.php">Mahasiswa</a></li>
        <li class="nav-item"><a class="nav-link active" href="about.php">Tentang</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Tentang Kami Section -->
<section class="about-section">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-5 mb-4 mb-md-0">
        <img src="Assets/image/audience.svg" alt="Foto Pengembang">
      </div>
      <div class="col-md-7">
        <h2>Tentang Pengembang</h2>
        <p>
          Sistem Akademik Kampus ini dikembangkan oleh tim yang berfokus pada inovasi digital di dunia pendidikan. 
          Berawal dari kebutuhan untuk mempermudah manajemen data akademik, sistem ini dirancang agar mudah digunakan, efisien, dan ramah pengguna.
        </p>
        <p>
          Pengembang memiliki latar belakang di bidang teknologi informasi dan desain sistem, 
          dengan semangat untuk menciptakan solusi teknologi yang membantu dunia pendidikan menjadi lebih modern dan terintegrasi.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Tentang Sistem Section -->
<section class="brand-section">
  <div class="container">
    <div class="row align-items-center flex-md-row-reverse">
      <div class="col-md-5 mb-4 mb-md-0 text-center">
        <img src="Assets/image/graduate-hat.svg" alt="Logo Kampus">
      </div>
      <div class="col-md-7">
        <h2>Apa Itu Sistem Akademik Kampus?</h2>
        <p>
          Sistem Akademik Kampus merupakan platform digital yang dirancang untuk membantu institusi pendidikan 
          dalam mengelola data mahasiswa, nilai, kehadiran, dan administrasi perkuliahan secara terintegrasi.
        </p>
        <p>
          Dengan tampilan modern, sistem ini tidak hanya efisien, tetapi juga menghadirkan pengalaman yang bersahabat bagi pengguna — baik staf akademik maupun mahasiswa.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer>
  <div class="container">
    © <?= date('Y'); ?> Sistem Akademik Kampus — All Rights Reserved ☁️
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>