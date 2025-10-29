<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Untitled Campus</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
     html, body {
      height: 100%;
    }

    body {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      margin: 0;
      background: linear-gradient(180deg, #FFFBDE 0%, #91C8E4 100%);
    }

    main {
      flex: 1;
    }

    .card {
      height: 100%;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(70, 130, 169, 0.15);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      background-color: #ffffff;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(70, 130, 169, 0.25);
    }

    .card-img-top {
      height: 180px;
      object-fit: cover;
      border-top-left-radius: 15px;
      border-top-right-radius: 15px;
    }

    .card-body {
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .btn-success {
      width: 100%;
      margin-top: auto;
      background-color: #4682A9;
      border-color: #4682A9;
    }

    .btn-success:hover {
      background-color: #749BC2;
      border-color: #749BC2;
    }

    .card-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 20px;
    }

    .modal-backdrop.show {
      backdrop-filter: blur(6px);
      background-color: rgba(0, 0, 0, 0.3);
    }

    .custom-modal {
      background: linear-gradient(180deg, #FFFBDE 0%, #91C8E4 100%);
      border-radius: 15px;
      animation: fadeIn 0.6s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: scale(0.95); }
      to { opacity: 1; transform: scale(1); }
    }

    .custom-card {
      border-radius: 20px;
      transition: all 0.3s ease;
      background-color: #ffffff;
    }

    .custom-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 15px rgba(70, 130, 169, 0.2);
    }

    .card-img-top {
      width: 80px;
      height: 80px;
      object-fit: contain;
      margin: 10px auto;
    }

    @media (max-width: 768px) {
      .modal-dialog {
        margin: 1rem;
      }
    }

    footer {
      background-color: #4682A9; 
      color: white;
      padding: 20px 0;
      margin-top: auto;
    }

    footer .footer-link:hover {
      text-decoration: underline;
      opacity: 0.85;
      transition: 0.2s ease-in-out;
    }

    .navbar {
      background-color: #4682A9 !important;
    }

    .text-success {
      color: #4682A9 !important;
    }

    .btn-outline-success {
      border-color: #4682A9;
      color: #4682A9;
    }

    .btn-outline-success:hover {
      background-color: #4682A9;
      color: white;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark">
  <div class="container-fluid justify-content-center">
    <a class="navbar-brand d-flex align-items-center mx-auto" href="#">
      <img src="Assets/image/animation.svg" alt="Logo" width="35" height="35" class="d-inline-block align-text-top me-2">
      <span class="fw-bold text-white">Sistem Akademik Kampus</span>
    </a>
  </div>
</nav>
<!-- Navbar End -->

<!-- Content -->
<div class="container mt-5">
  <div class="row justify-content-center g-4">
    
    <!-- Card 1 -->
    <div class="col-md-4 col-sm-6">
      <div class="card text-center shadow-sm border-0 rounded-4 p-3">
        <a href="tampil_mahasiswa.php" class="text-decoration-none">
          <img src="Assets/image/graduate-hat.svg" class="mx-auto d-block" alt="Mahasiswa" width="100">
          <h5 class="mt-3 text-dark fw-semibold">MAHASISWA</h5>
        </a>
      </div>
    </div>

    <div class="col-md-4 col-sm-6">
      <div class="card text-center shadow-sm border-0 rounded-4 p-3">
        <a href="#" class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#menuModal">
          <img src="Assets/image/application.svg" class="mx-auto d-block" alt="Menu" width="100">
          <h5 class="mt-3 text-dark fw-semibold">MENU LAINNYA</h5>
        </a>
      </div>
    </div>

  </div>
</div>
<!-- Content end -->

<!-- Modal -->
<div class="modal fade" id="menuModal" tabindex="-1" aria-labelledby="menuModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content custom-modal">
      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold text-success" id="menuModalLabel">Menu Lainnya</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row row-cols-1 row-cols-md-3 g-4 text-center">
          
          <!-- Card 1 -->
          <div class="col">
            <div class="card h-100 shadow-sm border-0 custom-card">
              <a href="tambah_mahasiswa.php" target="_blank" class="text-decoration-none text-dark">
                <img src="Assets/image/add-user.svg" class="card-img-top p-3" alt="Tambah">
                <div class="card-body">
                  <h6 class="card-title fw-semibold">Tambahkan Mahasiswa</h6>
                </div>
              </a>
            </div>
          </div>

          <!-- Card 2 -->
          <div class="col">
            <div class="card h-100 shadow-sm border-0 custom-card">
              <a href="keuangan.php" target="_blank" class="text-decoration-none text-dark">
                <img src="Assets/image/money.svg" class="card-img-top p-3" alt="Keuangan">
                <div class="card-body">
                  <h6 class="card-title fw-semibold">Keuangan</h6>
                </div>
              </a>
            </div>
          </div>

          <!-- Card 3 -->
          <div class="col">
            <div class="card h-100 shadow-sm border-0 custom-card">
              <a href="about.php" target="_blank" class="text-decoration-none text-dark">
                <img src="Assets/image/about.svg" class="card-img-top p-3" alt="about">
                <div class="card-body">
                  <h6 class="card-title fw-semibold">About</h6>
                </div>
              </a>
            </div>
          </div>

          <!-- card 4 -->
           <div class="col">
            <div class="card h-100 shadow-sm border-0 custom-card">
              <a href="contact.php" target="_blank" class="text-decoration-none text-dark">
                <img src="Assets/image/phone-chat.svg" class="card-img-top p-3" alt="contact">
                <div class="card-body">
                  <h6 class="card-title fw-semibold">Contact</h6>
                </div>
              </a>
            </div>
          </div>

           <!-- card 5 -->
           <div class="col">
            <div class="card h-100 shadow-sm border-0 custom-card">
              <a href="profilprodi.php" target="_blank" class="text-decoration-none text-dark">
                <img src="Assets/image/program.svg" class="card-img-top p-3" alt="Profil prodi">
                <div class="card-body">
                  <h6 class="card-title fw-semibold">Profil Prodi</h6>
                </div>
              </a>
            </div>
          </div>

        </div>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-outline-success" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
</div>
</div>
<!-- modal test end -->

<!-- Footer -->
<footer class="text-white">
    <div class="container">
      <div class="row text-center text-md-start">
        <div class="col-md-4 mb-3">
          <h5 class="fw-bold">Sistem Informasi Akademik</h5>
          <p class="small">
            web ini dirancang untuk membantu pengelolaan data mahasiswa,
            termasuk informasi akademik, kontak, dan administrasi perkuliahan.
          </p>
        </div>

        <div class="col-md-4 mb-3">
          <h5 class="fw-bold">Navigasi</h5>
          <ul class="list-unstyled">
            <li><a href="index.php" class="text-white text-decoration-none footer-link">Beranda</a></li>
            <li><a href="about.php" class="text-white text-decoration-none footer-link">About</a></li>
            <li><a href="contact.php" class="text-white text-decoration-none footer-link">Kontak</a></li>
            <li><a href="tampil_mahasiswa.php" class="text-white text-decoration-none footer-link">Daftar Mahasiswa</a></li>
          </ul>
        </div>

        <div class="col-md-4 mb-3">
          <h5 class="fw-bold">Kontak</h5>
          <p class="small mb-1">Email: <a href="mailto:admin@kampus.ac.id" class="text-white text-decoration-none">admin@kampus.ac.id</a></p>
          <p class="small mb-1">Telepon: 0811-9146-745</p>
          <p class="small mb-0">Modern, Jl. Jenderal Sudirman No.40, Tangerang, Banten</p>
        </div>
      </div>

      <hr class="border-light">
      <div class="text-center small">
        © <?= date('Y'); ?> Sistem Akademik Kampus | All Rights Reserved ☁️
      </div>
    </div>
  </footer>
<!-- Footer end -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>