<?php
session_start();

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

require 'config/koneksi.php';
?>

<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Data Barang - Sistem Barang Hilang & Ditemukan</title>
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

            <a href="dashboard.php">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <a href="data-barang.php" class="active">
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
        <nav class="navbar" style="background: var(--navy)">
          <div class="container-fluid">
            <button class="navbar-toggle" onclick="toggleSidebar()">☰</button>
            <span class="navbar-brand-custom"> Data Barang </span>
            <span class="text-white" style="font-size: 0.9rem"> Halo, Admin </span>
          </div>
        </nav>

        <div class="p-4">
          <div class="card-custom p-4">
            <p class="page-eyebrow mb-1">Manajemen Data</p>
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-3">
              <h5 class="fw-bold mb-0" style="color: var(--navy)">Daftar Barang</h5>
              <a href="form-barang.php" class="btn btn-amber btn-sm">+ Tambah Barang</a>
            </div>

            <!-- Filter tabs -->
            <ul class="nav nav-pills mb-3" id="filterTab">
              <li class="nav-item">
                <button class="nav-link active" style="background: var(--navy)" data-filter="all">Semua</button>
              </li>
              <li class="nav-item">
                <button class="nav-link" data-filter="hilang">Hilang</button>
              </li>
              <li class="nav-item">
                <button class="nav-link" data-filter="ditemukan">Ditemukan</button>
              </li>
            </ul>

            <!-- Search -->
            <div class="mb-3">
              <input type="text" id="searchInput" class="form-control w-100" placeholder="Cari nama barang..." />
            </div>

            <div class="table-responsive">
              <table class="table table-custom mb-0" id="barangTable">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Tanggal</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                  <?php

                  $query = mysqli_query($conn, "SELECT * FROM barang ORDER BY id DESC");

                  while ($row = mysqli_fetch_assoc($query)) {

                  ?>

                  <tr data-status="<?= strtolower($row['status']); ?>">
                      <td>
                          <?php if (!empty($row['foto'])) { ?>
                              <img src="assets/upload/<?= $row['foto']; ?>"
                                  width="70"
                                  height="70"
                                  style="object-fit: cover; border-radius: 8px;">
                          <?php } else { ?>
                              -
                          <?php } ?>
                      </td>
                      <td><?= $row['nama_barang']; ?></td>
                      <td><?= $row['kategori']; ?></td>
                      <td><?= $row['lokasi']; ?></td>
                      <td><?= $row['tanggal']; ?></td>
                      <td>
                          <?= strlen($row['deskripsi']) > 30
                              ? substr($row['deskripsi'], 0, 30) . '...'
                              : $row['deskripsi']; ?>
                      </td>
                      <td>
                          <span class="tag-badge <?= strtolower($row['status']) == 'hilang' ? 'tag-hilang' : 'tag-ditemukan'; ?>">
                              <?= ucfirst($row['status']); ?>
                          </span>
                      </td>
                      <td>
                          <div class="d-grid d-md-flex gap-1">
                              <a href="form-barang.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                              <a href="hapus-barang.php?id=<?= $row['id']; ?>"
                                class="btn btn-sm btn-outline-danger"
                                onclick="return confirm('Yakin ingin menghapus data ini?')">
                                  Hapus
                              </a>
                          </div>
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
      // ----- Filter by status (Hilang / Ditemukan / Semua) -----
      document.querySelectorAll("#filterTab .nav-link").forEach((btn) => {
        btn.addEventListener("click", () => {
          document.querySelectorAll("#filterTab .nav-link").forEach((b) => {
            b.classList.remove("active");
            b.style.background = "";
          });
          btn.classList.add("active");
          btn.style.background = "var(--navy)";

          const filter = btn.dataset.filter;
          document.querySelectorAll("#barangTable tbody tr").forEach((row) => {
            row.style.display = filter === "all" || row.dataset.status === filter ? "" : "none";
          });
        });
      });

      // ----- Search by nama barang -----
      document.getElementById("searchInput").addEventListener("input", (e) => {
        const keyword = e.target.value.toLowerCase();
        document.querySelectorAll("#barangTable tbody tr").forEach((row) => {
          const nama = row.children[0].textContent.toLowerCase();
          row.style.display = nama.includes(keyword) ? "" : "none";
        });
      });

      function hapusBarang(btn) {
        if (confirm("Yakin ingin menghapus data ini?")) {
          btn.closest("tr").remove();
        }
      }
    </script>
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
