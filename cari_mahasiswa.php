<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cari Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="assets/style.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3 class="text-success mb-4">Cari Data Mahasiswa</h3>

    <form method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="keyword" class="form-control" placeholder="Masukkan NIM atau Nama" required>
            <button type="submit" class="btn btn-success">Cari</button>
        </div>
    </form>

    <?php
    if (isset($_GET['keyword'])) {
        $keyword = $_GET['keyword'];
        $query = mysqli_query($koneksi, "SELECT * FROM mahasiswa 
                                         WHERE NIM LIKE '%$keyword%' 
                                         OR Nama LIKE '%$keyword%'");

        if (mysqli_num_rows($query) > 0) {
            echo "<table class='table table-bordered table-striped'>";
            echo "<tr class='table-success'>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Jurusan</th>
                    <th>Konsentrasi</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                  </tr>";

            $no = 1;
            while ($row = mysqli_fetch_assoc($query)) {
                echo "<tr>
                        <td>{$no}</td>
                        <td>{$row['NIM']}</td>
                        <td>{$row['Nama']}</td>
                        <td>{$row['Jurusan']}</td>
                        <td>{$row['Konsentrasi']}</td>
                        <td>{$row['Alamat']}</td>
                        <td>
                            <a href='edit_mahasiswa.php?NIM={$row['NIM']}' class='btn btn-warning btn-sm'>Edit</a>
                            <a href='hapus_mahasiswa.php?NIM={$row['NIM']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin ingin hapus data ini?\")'>Hapus</a>
                        </td>
                      </tr>";
                $no++;
            }
            echo "</table>";
        } else {
            echo "<div class='alert alert-warning'>Data tidak ditemukan.</div>";
        }
    }
    ?>
    <a href="index.php" class="btn btn-outline-success mt-3">Kembali</a>
</div>
</body>
</html>
