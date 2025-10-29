<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kontak Kami</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(180deg, #FFFBDE 0%, #91C8E4 100%);
      color: #2e3d2f;
      margin: 0;
    }

    .contact-section {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 50px 20px;
    }

    .contact-container {
      background: #fff;
      padding: 40px;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      max-width: 700px;
      width: 100%;
    }

    .contact-container h2 {
      color: #4682A9;
      font-weight: 700;
      text-align: center;
      margin-bottom: 10px;
    }

    .contact-container p {
      text-align: center;
      color: #555;
      margin-bottom: 30px;
    }

    .form-label {
      font-weight: 600;
      color: #4682A9;
    }

    .form-control {
      border-radius: 8px;
      padding: 12px;
    }

    .btn-submit {
      background-color: #4682A9;
      color: #FFFBDE;
      border: none;
      padding: 12px 30px;
      border-radius: 8px;
      font-weight: 600;
      transition: all 0.3s ease;
    }

    .btn-submit:hover {
      background-color: #356b8c;
      transform: translateY(-2px);
    }
  </style>
</head>
<body>

<section class="contact-section">
  <div class="contact-container">
    <h2>Hubungi Kami</h2>
    <p>Kirimkan pesan, pertanyaan, atau saran Anda kepada kami melalui formulir di bawah ini.</p>

    <?php
    if (isset($_POST['submit'])) {
        $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
        $email = mysqli_real_escape_string($koneksi, $_POST['email']);
        $subjek = mysqli_real_escape_string($koneksi, $_POST['subjek']);
        $pesan = mysqli_real_escape_string($koneksi, $_POST['pesan']);

        $query = "INSERT INTO pesan_kontak (nama, email, subjek, pesan) 
                  VALUES ('$nama', '$email', '$subjek', '$pesan')";
        $result = mysqli_query($koneksi, $query);

        if ($result) {
            echo "<div class='alert alert-success'>✅ Pesan berhasil dikirim!</div>";
        } else {
            echo "<div class='alert alert-danger'>❌ Terjadi kesalahan, pesan gagal dikirim.</div>";
        }
    }
    ?>

    <form method="post" action="">
      <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Subjek</label>
        <input type="text" name="subjek" class="form-control">
      </div>

      <div class="mb-3">
        <label class="form-label">Pesan</label>
        <textarea name="pesan" rows="5" class="form-control" required></textarea>
      </div>

      <div class="text-center">
        <button type="submit" name="submit" class="btn-submit">Kirim Pesan</button>
        <div style="text-align: center; margin-top: 30px;">
        <a href="index.php" 
       style="background-color: #4682A9; color: white; padding: 10px 20px; 
              border-radius: 8px; text-decoration: none; font-weight: bold;">
      ← Kembali ke Halaman Utama
    </a>
  </div>
      </div>
    </form>
  </div>
</section>

  

</body>
</html>
