<?php
session_start();
require 'config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM admin WHERE email='$email'");

    if (mysqli_num_rows($query) == 1) {

        $admin = mysqli_fetch_assoc($query);

        if ($password == $admin['password']) {

            $_SESSION['id_admin'] = $admin['id'];
            $_SESSION['nama'] = $admin['nama'];

            header("Location: dashboard.php");
            exit;

        } else {
            $error = "Password salah!";
        }

    } else {
        $error = "Email tidak ditemukan!";
    }
}

?>

<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - Sistem Barang Hilang & Ditemukan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet" />
  </head>
  <body>
    <div class="auth-wrapper">
      <div class="auth-card row g-0 w-100 mx-3 mx-md-0">
        <!-- Left: brand panel -->
        <div class="col-lg-5 auth-side">
          <div class="login-icon">
              <i class="bi bi-search"></i>
          </div>
          <h2 class="mb-2">Barang Hilang &amp; Ditemukan</h2>
          <p class="mb-0" style="color: #c9d3e8">Laporkan barang yang hilang, atau bantu kembalikan barang yang kamu temukan ke pemiliknya.</p>
        </div>

        <!-- Right: login form -->
        <div class="col-lg-7 bg-white p-4 p-md-5">
          <h4 class="fw-bold mb-1" style="color: var(--navy)">Masuk ke akun kamu</h4>
          <p class="text-muted mb-4" style="font-size: 0.9rem">Silakan login untuk melanjutkan</p>

          <?php if (isset($error)) : ?>
              <div class="alert alert-danger">
                  <?= $error; ?>
              </div>
          <?php endif; ?>

          <!-- Ganti action="" sesuai route Laravel (contoh: action="/login" method="POST") -->
          <form action="login.php" method="POST">
            <!-- @csrf ditambahkan di sini saat integrasi ke Blade Laravel -->

            <div class="mb-3">
              <label for="email" class="form-label">
                  <i class="bi bi-envelope-fill"></i> Email
              </label>
              <input type="email" class="form-control" id="email" name="email" placeholder="nama@email.com" required autofocus />
            </div>

            <div class="mb-3">
              <label for="password" class="form-label">
                  <i class="bi bi-lock-fill"></i> Password
              </label>
              <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" autocomplete="current-password" required />
            </div>

            <div class="form-check mb-4">
              <input class="form-check-input" type="checkbox" id="remember" name="remember" />
              <label class="form-check-label" for="remember" style="font-size: 0.88rem">
                  <i class="bi bi-check2-square"></i> Ingat Saya
              </label>
            </div>

            <button type="submit" class="btn btn-navy w-100 py-2">
                <i class="bi bi-box-arrow-in-right"></i> Masuk
            </button>

            <p class="text-center text-muted mt-4 mb-0" style="font-size: 0.85rem">
              Belum memiliki akun?
              <span style="color: var(--amber); font-weight: 600"> Hubungi Administrator. </span>
            </p>
          </form>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
