<?php
include 'koneksi.php';

// Ambil NIM dari URL
$NIM = $_GET['NIM'];

// Hapus data berdasarkan NIM
$hapus = mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE NIM='$NIM'");

// Jika berhasil, arahkan ke halaman utama dengan pesan
if ($hapus) {
    header("Location: tampil_mahasiswa.php?pesan=hapus");
    exit;
} else {
    echo "<div class='alert alert-danger mt-3 text-center'>❌ Gagal menghapus data!</div>";
}
?>
