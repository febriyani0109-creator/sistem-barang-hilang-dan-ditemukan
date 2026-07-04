<?php
session_start();

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

require 'config/koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$data = null;

if ($id > 0) {
    $query = mysqli_query($conn, "SELECT * FROM barang WHERE id=$id");
    $data = mysqli_fetch_assoc($query);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama_barang = $_POST['nama_barang'];
    $kategori    = $_POST['kategori'];
    $status      = $_POST['status'];
    $tanggal     = $_POST['tanggal'];
    $lokasi      = $_POST['lokasi'];
    $deskripsi   = $_POST['deskripsi'];
    $namaFoto = "";

if (!empty($_FILES['foto']['name'])) {

    $namaFoto = time() . "_" . basename($_FILES['foto']['name']);

    move_uploaded_file(
        $_FILES['foto']['tmp_name'],
        "assets/upload/" . $namaFoto
    );
}
if ($id > 0) {

    $query = "UPDATE barang SET
        nama_barang='$nama_barang',
        kategori='$kategori',
        status='$status',
        tanggal='$tanggal',
        lokasi='$lokasi',
        deskripsi='$deskripsi'
        WHERE id=$id";

} else {

    $query = "INSERT INTO barang
    (nama_barang, kategori, status, tanggal, lokasi, deskripsi, foto)
    VALUES
    ('$nama_barang', '$kategori', '$status', '$tanggal', '$lokasi', '$deskripsi', '$namaFoto')";

}
if (mysqli_query($conn, $query)) {

    header("Location: data-barang.php");
    exit;

} else {

    echo "Gagal menyimpan data.";

}

}

?>

<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Form Barang - Sistem Barang Hilang & Ditemukan</title>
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

          <a href="data-barang.php">
              <i class="bi bi-box"></i> Data Barang
          </a>

          <a href="form-barang.php" class="active">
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

            <span class="navbar-brand-custom" id="formTitleNav"> Tambah Barang </span>

            <span class="text-white" style="font-size: 0.9rem"> Halo, Admin </span>
          </div>
        </nav>

        <div class="p-4">
          <div class="card-custom p-4 mx-auto" style="max-width: 720px">
            <p class="page-eyebrow mb-1">Form Input</p>
            <h5 class="fw-bold mb-4" style="color: var(--navy)" id="formTitle">Tambah Data Barang</h5>

            <form action="" method="POST" enctype="multipart/form-data">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Nama Barang</label>
                  <input
                    type="text"
                    class="form-control"
                    name="nama_barang"
                    value="<?= $data['nama_barang'] ?? ''; ?>"
                    placeholder="Contoh: Dompet Coklat"
                    required
                />
                </div>

                <div class="col-md-6">
                  <label class="form-label">Kategori</label>
                  <select class="form-select" name="kategori" required>
                      <option value="" disabled <?= empty($data['kategori']) ? 'selected' : ''; ?>>Pilih kategori</option>
                      <option value="Elektronik" <?= (($data['kategori'] ?? '') == 'Elektronik') ? 'selected' : ''; ?>>Elektronik</option>
                      <option value="Aksesoris" <?= (($data['kategori'] ?? '') == 'Aksesoris') ? 'selected' : ''; ?>>Aksesoris</option>
                      <option value="Dokumen" <?= (($data['kategori'] ?? '') == 'Dokumen') ? 'selected' : ''; ?>>Dokumen</option>
                      <option value="Kunci" <?= (($data['kategori'] ?? '') == 'Kunci') ? 'selected' : ''; ?>>Kunci</option>
                      <option value="Lainnya" <?= (($data['kategori'] ?? '') == 'Lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                  </select>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Status</label>
                  <select class="form-select" name="status" required>
                    <option value="" selected disabled>Pilih status</option>
                    <option value="hilang">Hilang</option>
                    <option value="ditemukan">Ditemukan</option>
                  </select>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Tanggal Kejadian</label>
                  <input type="date" class="form-control" name="tanggal" required />
                </div>

                <div class="col-12">
                  <label class="form-label">Lokasi</label>
                  <input type="text" class="form-control" name="lokasi" placeholder="Contoh: Perpustakaan Lantai 2" required />
                </div>

                <div class="col-12">
                  <label class="form-label">Deskripsi</label>
                  <textarea class="form-control" name="deskripsi" rows="4" placeholder="Ciri-ciri barang, kondisi, dll."></textarea>
                </div>

                <div class="col-12">
                  <label class="form-label">Foto Barang</label>
                  <input type="file" class="form-control" name="foto" accept="image/*" />
                </div>
              </div>

              <div class="d-grid gap-2 d-md-flex mt-4">
                <button type="submit" class="btn btn-navy px-4">Simpan</button>
                <a href="data-barang.php" class="btn btn-outline-secondary px-4">Batal</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      const params = new URLSearchParams(window.location.search);

      if (params.has("id")) {
        document.getElementById("formTitle").textContent = "Edit Data Barang";

        document.getElementById("formTitleNav").textContent = "Edit Barang";
      }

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
