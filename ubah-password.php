<?php
session_start();

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

require 'config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];
    $konfirmasi_password = $_POST['konfirmasi_password'];

    $query = mysqli_query($conn, "SELECT * FROM admin WHERE id=" . $_SESSION['id_admin']);
    $admin = mysqli_fetch_assoc($query);

    if ($password_lama != $admin['password']) {

        $error = "Password lama salah!";

    } elseif ($password_baru != $konfirmasi_password) {

        $error = "Konfirmasi password tidak sesuai!";

    } else {

        mysqli_query($conn, "UPDATE admin SET password='$password_baru' WHERE id=" . $_SESSION['id_admin']);

        $success = "Password berhasil diubah.";

    }

}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="d-flex">
      <!-- Sidebar -->
      <nav class="sidebar">
          <div class="side-header">
              <i class="bi bi-box-seam-fill"></i> Barang Hilang
          </div>

          <a href="dashboard.php">
              <i class="bi bi-speedometer2"></i> Dashboard
          </a>

          <a href="data-barang.php">
              <i class="bi bi-box"></i> Data Barang
          </a>

          <a href="form-barang.php">
              <i class="bi bi-plus-circle"></i> Tambah Barang
          </a>

          <a href="profil.php" class="active">
              <i class="bi bi-person-circle"></i> Profil
          </a>

          <a href="logout.php">
              <i class="bi bi-box-arrow-right"></i> Keluar
          </a>
      </nav>
      <div class="sidebar-overlay" onclick="toggleSidebar()"></div>

      <!-- Main content -->
      <div class="flex-grow-1">
        <!-- Top navbar -->
        <nav class="navbar" style="background: var(--navy)">
          <div class="container-fluid">
            <button class="navbar-toggle" onclick="toggleSidebar()">☰</button>
            <span class="navbar-brand-custom"> Ubah Password </span>
            <span class="text-white" style="font-size: 0.9rem"> Halo, Admin </span>
          </div>
        </nav>

        <div class="p-4">
          <!-- Stat cards -->
            <h4 class="fw-bold mb-4" style="color: var(--navy);">
                Ubah Password
            </h4>

            <?php if (isset($error)) : ?>
                <div class="alert alert-danger">
                    <?= $error; ?>
                </div>
            <?php endif; ?>

            <?php if (isset($success)) : ?>
                <div class="alert alert-success">
                    <?= $success; ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST">

                <div class="mb-3">
                    <label class="form-label">Password Lama</label>
                    <input type="password" class="form-control" name="password_lama" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password Baru</label>
                    <input type="password" class="form-control" name="password_baru" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" class="form-control" name="konfirmasi_password" required>
                </div>

                <button type="submit" class="btn btn-warning">
                    Simpan Password
                </button>

            </form>

          <!-- Recent reports -->
          <div class="card-custom p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="fw-bold mb-0" style="color: var(--navy)">Laporan Terbaru</h5>
              <a href="data-barang.php" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
            </div>

            <div class="table-responsive">
              <table class="table table-custom mb-0">
                <thead>
                  <tr>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>Dompet Coklat</td>
                    <td>Aksesoris</td>
                    <td>Perpustakaan</td>
                    <td>28 Jun 2026</td>
                    <td><span class="tag-badge tag-hilang">Hilang</span></td>
                  </tr>
                  <tr>
                    <td>Kunci Motor</td>
                    <td>Kunci</td>
                    <td>Parkiran Gedung A</td>
                    <td>27 Jun 2026</td>
                    <td><span class="tag-badge tag-ditemukan">Ditemukan</span></td>
                  </tr>
                  <tr>
                    <td>Laptop Asus</td>
                    <td>Elektronik</td>
                    <td>Ruang Lab 2</td>
                    <td>25 Jun 2026</td>
                    <td><span class="tag-badge tag-hilang">Hilang</span></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      const sidebar = document.querySelector(".sidebar");
      const overlay = document.querySelector(".sidebar-overlay");
      function toggleSidebar() {
        sidebar.classList.toggle("show");
        overlay.classList.toggle("show");
      }

      document.querySelectorAll(".sidebar a").forEach((link) => {
        link.addEventListener("click", () => {
          if (window.innerWidth <= 768) {
            sidebar.classList.remove("show");
            overlay.classList.remove("show");
          }
        });
      });

      window.addEventListener("resize", () => {
        if (window.innerWidth > 768) {
          sidebar.classList.remove("show");
          overlay.classList.remove("show");
        }
      });
    </script>
  </body>
</html>