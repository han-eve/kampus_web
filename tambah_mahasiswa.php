<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
        <style>
/* === GLOBAL === */
body {
  background: linear-gradient(180deg, #FFFBDE 0%, #91C8E4 100%);
  color:  #91C8E4;
  font-family: 'Poppins', sans-serif;
  margin: 0;
}
.container {
  margin-bottom: 100px; /* memberi jarak aman dengan footer */
}

/* === CONTAINER === */
.container {
  background-color: rgba(255, 255, 255, 0.8);
  border-radius: 16px;
  padding: 30px;
  box-shadow: 0 4px 15px rgba(70, 130, 169, 0.15);
  max-width: 650px;
}

/* === TITLE === */
h3 {
  color: #4682A9;
  font-weight: 600;
  margin-bottom: 25px;
  text-align: center;
}

/* === FORM LABELS & INPUTS === */
.form-label {
  color:  #91C8E4;
  font-weight: 500;
}

.form-control {
  border: 1px solid #91C8E4;
  border-radius: 8px;
  transition: 0.3s ease;
}

.form-control:focus {
  border-color: #4682A9;
  box-shadow: 0 0 5px rgba(70, 130, 169, 0.4);
}

/* === BUTTONS === */
.btn-success {
  background-color: #91C8E4;
  color:  black;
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
  transition: all 0.3s ease;
}

.btn-outline-success:hover {
  background-color: #4682A9;
  color: white;
}

/* === ALERT === */
.alert-danger {
  background-color: #ffe0e0;
  color: #a33;
  border: 1px solid #e57373;
  border-radius: 10px;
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

/* === RESPONSIVE === */
@media (max-width: 768px) {
  .container {
    padding: 20px;
  }
}
    </style>
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3 class="text-success mb-4">Tambah Mahasiswa</h3>
    <form method="post" action="">
        <div class="mb-3">
            <label class="form-label">NIM</label>
            <input type="text" name="NIM" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="Nama" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Jurusan</label>
            <input type="text" name="Jurusan" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Konsentrasi</label>
            <input type="text" name="Konsentrasi" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="Alamat" class="form-control" required></textarea>
        </div>
        <button type="submit" name="submit" class="btn btn-success">Simpan</button>
        <a href="index.php" class="btn btn-outline-success">Kembali</a>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $NIM = $_POST['NIM'];
        $Nama = $_POST['Nama'];
        $Jurusan = $_POST['Jurusan'];
        $Konsentrasi = $_POST['Konsentrasi'];
        $Alamat = $_POST['Alamat'];

        $query = "INSERT INTO mahasiswa (NIM, Nama, Jurusan, Konsentrasi, Alamat) 
                  VALUES ('$NIM', '$Nama', '$Jurusan', '$Konsentrasi', '$Alamat')";
        $result = mysqli_query($koneksi, $query);

        if ($result) {
            header("Location: tampil_mahasiswa.php?pesan=tambah");
            exit;
        } else {
            echo "<div class='alert alert-danger mt-3'>Gagal menambah data!</div>";
        }
    }
    ?>
</div>

    <footer>
    © <?= date('Y'); ?> Sistem Akademik Kampus — All Rights Reserved ☁️
    </footer>

</body>
</html>
