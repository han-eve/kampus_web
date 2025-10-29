<?php
include 'koneksi.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tampil Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" type="text/css" href="assets/style.css">

    <style>
        /* === GLOBAL === */
        body {
          background: linear-gradient(180deg, #FFFBDE 0%, #91C8E4 100%);
          color: #2e3d2f;
          font-family: 'Poppins', sans-serif;
          margin: 0;
        }

        .container {
          margin-bottom: 100px;
        }

        /* === NAVBAR === */
        .navbar {
          background-color : #4682A9 !important
        }

        /* === TITLE === */
        h3 {
          color: #4682A9;
          font-weight: 600;
        }

        /* === BUTTONS === */
        .btn-success {
          background-color: #91C8E4;
          color: #2e3d2f;
          border: none;
          font-weight: 500;
          transition: all 0.3s ease;
        }

        .btn-success:hover {
          background-color: #749BC2;
          color: white;
        }

        .btn-outline-success {
          border-color: #4682A9;
          color: #4682A9;
        }

        .btn-outline-success:hover {
          background-color: #4682A9;
          color: white;
        }

        .btn-warning {
          background-color: #FFFBDE;
          border: 1px solid #749BC2;
          color: #4682A9;
          transition: all 0.3s ease;
        }

        .btn-warning:hover {
          background-color: #91C8E4;
          color: white;
        }

        .btn-danger {
          background-color: #e57373;
          border: none;
          transition: all 0.3s ease;
        }

        .btn-danger:hover {
          background-color: #ef5350;
        }

        /* === TABLE === */
        .table {
          border-collapse: separate;
          border-spacing: 0 8px;
          background-color: transparent;
        }

        .table thead {
          background-color: #4682A9;
          color: white;
          border-radius: 10px;
        }

        .table th {
          border: none;
          text-align: center;
          font-weight: 600;
        }

        .table tbody tr {
          background-color: rgba(255, 255, 255, 0.85);
          transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .table tbody tr:hover {
          background-color: rgba(145, 200, 228, 0.4);
          transform: translateY(-2px);
        }

        .table td {
          border: none;
          vertical-align: middle;
          text-align: center;
        }

        /* === CONTAINER === */
        .container {
          background-color: rgba(255, 255, 255, 0.7);
          border-radius: 16px;
          padding: 25px;
          box-shadow: 0 4px 15px rgba(70, 130, 169, 0.15);
        }

        footer {
          background-color: #4682A9;
          color: white;
          padding: 20px 0;
          text-align: center;
          margin-top: auto;
          width: 100%;
          box-shadow: 0 -4px 10px rgba(0,0,0,0.1);
        }

        @media (max-width: 768px) {
          .container {
            padding: 15px;
          }
          .table td, .table th {
            font-size: 0.9rem;
          }
        }
    </style>
</head>
<body class="bg-light">


  <!-- navbar -->
  <nav class="navbar navbar-dark">
    <div class="container-fluid justify-content-center">
      <a class="navbar-brand d-flex align-items-center mx-auto" href="#">
        <img src="Assets/image/animation.svg" alt="Logo" width="35" height="35" class="d-inline-block align-text-top me-2">
        <span class="fw-bold text-white">Sistem Akademik Kampus</span>
      </a>
    </div>
  </nav>
  <!-- navbar end-->

  <div class="container mt-5">
    <h3 class="text-success mb-4">Daftar Mahasiswa</h3>

    <!-- ❌ Tombol tambah mahasiswa dihapus -->

    <table class="table table-bordered table-striped">
        <thead class="table-success">
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th>Konsentrasi</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $data = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY Nama ASC");
        $no = 1;
        while ($row = mysqli_fetch_array($data)) {
        ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['NIM'] ?></td>
                <td><?= $row['Nama'] ?></td>
                <td><?= $row['Jurusan'] ?></td>
                <td><?= $row['Konsentrasi'] ?></td>
                <td><?= $row['Alamat'] ?></td>
                <td>
                    <a href="edit_mahasiswa.php?NIM=<?= $row['NIM'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="hapus_mahasiswa.php?NIM=<?= $row['NIM'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin hapus data ini?')">Hapus</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <a href="index.php" class="btn btn-outline-success mt-2">Kembali</a>
</div>

<footer>
  © <?= date('Y'); ?> Sistem Akademik Kampus — All Rights Reserved ☁️
</footer>

</body>
</html>
