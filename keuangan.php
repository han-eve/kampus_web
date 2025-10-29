<?php
include "koneksi.php"; // koneksi ke database
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Keuangan Mahasiswa</title>
  <style>
    
    body {
  font-family: 'Poppins', sans-serif;
  background: #91C8E4; /* ubah dari linear-gradient jadi satu warna */
  color: #2e3d2f;
  margin: 0;
}


    h1 {
      text-align: center;
      color: #4682A9;
      margin-bottom: 30px;
    }

    .search-box {
      display: flex;
      justify-content: center;
      margin-bottom: 30px;
      gap: 10px;
    }

    select, button {
      padding: 10px 15px;
      border: 1px solid #4682A9;
      border-radius: 8px;
      font-size: 1rem;
    }

    button {
      background-color: #4682A9;
      color: white;
      cursor: pointer;
    }

    button:hover {
      background-color: #356b8a;
    }

    table {
      width: 80%;
      margin: 0 auto;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      border-radius: 10px;
      overflow: hidden;
    }

    th, td {
      padding: 15px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color: #91C8E4;
      color: #2e3d2f;
    }

    tr:hover {
      background-color: #f2f2f2;
    }

    .no-data {
      text-align: center;
      color: #888;
      margin-top: 30px;
      font-style: italic;
    }
  </style>
</head>
<body>
  <h1>💰 Informasi Keuangan Mahasiswa</h1>

  <form method="GET" class="search-box">
    <select name="jurusan" required>
      <option value="">-- Pilih Jurusan --</option>
      <option value="Informatika">Informatika</option>
      <option value="Sistem Komputer">Sistem Komputer</option>
      <option value="Pendidikan Teknologi Informasi">Pendidikan Teknologi Informasi</option>
      <option value="Akuntansi">Akuntansi</option>
      <option value="Ekonomi Pembangunan">Ekonomi Pembangunan</option>
      <option value="Keuangan dan Perbankan">Keuangan dan Perbankan</option>
      <option value="Akuntansi Syariah">Akuntansi Syariah</option>
    </select>
    <button type="submit">Cari</button>
  </form>

  <?php
  if (isset($_GET['jurusan'])) {
      $jurusan = $_GET['jurusan'];
      $query = "SELECT * FROM keuangan WHERE jurusan='$jurusan'";
      $result = mysqli_query($koneksi, $query);

      if (mysqli_num_rows($result) > 0) {
          echo "<table>
                  <tr>
                    <th>Jurusan</th>
                    <th>Uang Pendaftaran</th>
                    <th>Uang Semester</th>
                    <th>Biaya Per Bulan</th>
                    <th>Total Tahunan</th>
                    <th>Keterangan</th>
                  </tr>";
          while ($row = mysqli_fetch_assoc($result)) {
              echo "<tr>
                      <td>{$row['jurusan']}</td>
                      <td>Rp " . number_format($row['pendaftaran'], 0, ',', '.') . "</td>
                      <td>Rp " . number_format($row['semester'], 0, ',', '.') . "</td>
                      <td>Rp " . number_format($row['per_bulan'], 0, ',', '.') . "</td>
                      <td>Rp " . number_format($row['total_tahunan'], 0, ',', '.') . "</td>
                      <td>{$row['keterangan']}</td>
                    </tr>";
          }
          echo "</table>";
      } else {
          echo "<div class='no-data'>Data keuangan untuk jurusan <b>$jurusan</b> belum tersedia.</div>";
      }
  }
  ?>
  <div style="text-align: center; margin-top: 30px;">
    <a href="index.php"   
       style="background-color: #4682A9; color: white; padding: 10px 20px; 
              border-radius: 8px; text-decoration: none; font-weight: bold;">
      ← Kembali ke Halaman Utama
    </a>
  </div>

</body>
</html>
