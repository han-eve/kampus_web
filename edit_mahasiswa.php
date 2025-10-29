<?php
include 'koneksi.php';
$NIM = $_GET['NIM'];
$data = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE NIM='$NIM'");
$row = mysqli_fetch_assoc($data);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="assets/style.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3 class="text-success mb-4">Edit Data Mahasiswa</h3>
    <form method="post" action="">
        <div class="mb-3">
            <label class="form-label">NIM</label>
            <input type="text" name="NIM" value="<?= $row['NIM'] ?>" class="form-control" readonly>
        </div>
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="Nama" value="<?= $row['Nama'] ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Jurusan</label>
            <input type="text" name="Jurusan" value="<?= $row['Jurusan'] ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Konsentrasi</label>
            <input type="text" name="Konsentrasi" value="<?= $row['Konsentrasi'] ?>" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="Alamat" class="form-control" required><?= $row['Alamat'] ?></textarea>
        </div>
        <button type="submit" name="update" class="btn btn-success">Update</button>
        <a href="tampil_mahasiswa.php" class="btn btn-outline-success">Kembali</a>
    </form>

    <?php
    if (isset($_POST['update'])) {
        $Nama = $_POST['Nama'];
        $Jurusan = $_POST['Jurusan'];
        $Konsentrasi = $_POST['Konsentrasi'];
        $Alamat = $_POST['Alamat'];

        $update = mysqli_query($koneksi, 
            "UPDATE mahasiswa SET 
                Nama='$Nama', 
                Jurusan='$Jurusan', 
                Konsentrasi='$Konsentrasi', 
                Alamat='$Alamat' 
            WHERE NIM='$NIM'"
        );

        if ($update) {
            header("Location: tampil_mahasiswa.php?pesan=edit");
            exit;
        } else {
            echo "<div class='alert alert-danger mt-3'>Gagal memperbarui data!</div>";
        }
    }
    ?>
</div>
</body>
</html>
