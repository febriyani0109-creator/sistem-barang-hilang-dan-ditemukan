<?php
session_start();

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

require 'config/koneksi.php';

$totalBarang = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM barang"));
$totalHilang = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM barang WHERE status='hilang'"));
$totalDitemukan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM barang WHERE status='ditemukan'"));

?>

<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard - Sistem Barang Hilang & Ditemukan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet" />
  </head>
  <body>
    <div class="d-flex">
      <!-- Sidebar -->
      <nav class="sidebar">
        <div class="side-header">
            <i class="bi bi-box-seam-fill"></i> Barang Hilang
        </div>
        <a href="dashboard.php" class="active">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="data-barang.php">
            <i class="bi bi-box"></i> Data Barang
        </a>
        <a href="form-barang.php">
            <i class="bi bi-plus-circle"></i> Tambah Barang
        </a>
        <a href="profil.php">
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
            <span class="navbar-brand-custom"> Dashboard </span>
            <span class="text-white" style="font-size: 0.9rem"> Halo, Admin </span>
          </div>
        </nav>

        <div class="p-4">
          <!-- Stat cards -->
          <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-lg-4">
              <div class="stat-card navy">
                <div class="stat-number"><?= $totalBarang['total']; ?></div>
                <div class="stat-label">Total Laporan Barang</div>
              </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-4">
              <div class="stat-card rust">
                <div class="stat-number"><?= $totalHilang['total']; ?></div>
                <div class="stat-label">Barang Hilang</div>
              </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-4">
              <div class="stat-card green">
                <div class="stat-number"><?= $totalDitemukan['total']; ?></div>
                <div class="stat-label">Barang Ditemukan</div>
              </div>
            </div>
          </div>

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
                <?php

                $query = mysqli_query($conn, "SELECT * FROM barang ORDER BY id DESC LIMIT 5");

                while ($row = mysqli_fetch_assoc($query)) {

                ?>

                <tr>
                    <td><?= $row['nama_barang']; ?></td>
                    <td><?= $row['kategori']; ?></td>
                    <td><?= $row['lokasi']; ?></td>
                    <td><?= $row['tanggal']; ?></td>
                    <td>
                        <span class="tag-badge <?= strtolower($row['status']) == 'hilang' ? 'tag-hilang' : 'tag-ditemukan'; ?>">
                            <?= ucfirst($row['status']); ?>
                        </span>
                    </td>
                </tr>

                <?php

                }

                ?>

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
