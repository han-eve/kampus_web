<?php
// profil_prodi.php
$profil_prodi = [
  [
    'nama' => 'Informatika',
    'deskripsi' => 'Program Studi Informatika berfokus pada penguasaan teknologi perangkat lunak, kecerdasan buatan, dan keamanan siber. Lulusan diharapkan mampu merancang solusi digital yang inovatif dan efisien.',
    'gambar' => 'Assets/image/informatics.svg'
  ],
  [
    'nama' => 'Sistem Komputer',
    'deskripsi' => 'Prodi Sistem Komputer memadukan aspek hardware dan software. Mahasiswa mempelajari jaringan komputer, arsitektur sistem digital, serta sistem tertanam (embedded system).',
    'gambar' => 'Assets/image/technology.svg'
  ],
  [
    'nama' => 'Pendidikan Teknologi Informasi',
    'deskripsi' => 'Program ini mempersiapkan tenaga pendidik yang ahli dalam teknologi informasi dan komunikasi, dengan kemampuan pedagogik dan keahlian digital yang seimbang.',
    'gambar' => 'Assets/image/global.svg'
  ],
  [
    'nama' => 'Akuntansi',
    'deskripsi' => 'Prodi Akuntansi mencetak tenaga profesional yang mampu mengelola, menganalisis, dan melaporkan data keuangan perusahaan dengan transparan dan akurat.',
    'gambar' => 'Assets/image/accounting.svg'
  ],
  [
    'nama' => 'Ekonomi Pembangunan',
    'deskripsi' => 'Fokus pada analisis kebijakan ekonomi dan pembangunan nasional. Mahasiswa dibekali kemampuan riset dan analisis ekonomi makro maupun mikro.',
    'gambar' => 'Assets/image/growth.svg'
  ],
  [
    'nama' => 'Keuangan dan Perbankan',
    'deskripsi' => 'Program ini mengajarkan manajemen keuangan, investasi, dan operasional perbankan. Lulusan siap berkarier di lembaga keuangan maupun sektor publik.',
    'gambar' => 'Assets/image/economic.svg'
  ],
  [
    'nama' => 'Akuntansi Syariah',
    'deskripsi' => 'Program Studi Akuntansi Syariah mengintegrasikan prinsip akuntansi modern dengan nilai-nilai ekonomi Islam untuk mendukung keuangan syariah yang berkeadilan.',
    'gambar' => 'Assets/image/business-and-finance.svg'
  ],
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Profil Program Studi | Sistem Akademik Kampus</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(180deg, #FFFBDE 0%, #91C8E4 100%);
      margin: 0;
      color: #2e3d2f;
    }
    .navbar { background-color: #4682A9; }
    .navbar-brand { font-weight: 600; }
    .prodi-section {
      padding: 60px 0;
    }
    .prodi-card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      overflow: hidden;
      transition: 0.3s;
    }
    .prodi-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 18px rgba(0,0,0,0.15);
    }
    .prodi-card img {
      width: 100%;
      height: 180px;
      object-fit: contain;
      background: #f5f9fa;
      padding: 15px;
    }
    footer {
      background-color: #4682A9;
      color: white;
      text-align: center;
      padding: 20px 0;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">Sistem Akademik Kampus</a>
    <div class="collapse navbar-collapse justify-content-end">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="tampil_mahasiswa.php">Mahasiswa</a></li>
        <li class="nav-item"><a class="nav-link active" href="profil_prodi.php">Profil Prodi</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Profil Prodi Section -->
<section class="prodi-section">
  <div class="container">
    <h2 class="text-center mb-5" style="color:#4682A9;">Profil Program Studi</h2>
    <div class="row g-4">
      <?php foreach ($profil_prodi as $prodi): ?>
        <div class="col-md-4">
          <div class="prodi-card">
            <img src="<?= $prodi['gambar']; ?>" alt="<?= $prodi['nama']; ?>">
            <div class="p-4">
              <h5 style="color:#4682A9; font-weight:600;"><?= $prodi['nama']; ?></h5>
              <p><?= $prodi['deskripsi']; ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<footer>
  © <?= date('Y'); ?> Sistem Akademik Kampus — All Rights Reserved ☁️
</footer>

</body>
</html>