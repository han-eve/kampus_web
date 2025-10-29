<?php
$koneksi = mysqli_connect("localhost", "root", "", "kampus");

// Cek koneksi
if (mysqli_connect_errno()) {
    echo "Koneksi database gagal: " . mysqli_connect_error();
    exit;
}
?>
