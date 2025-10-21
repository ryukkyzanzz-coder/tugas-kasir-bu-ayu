<?php
include "integrasidatabase.php";
session_start(); 

// Pastikan koneksi pakai charset UTF-8 biar gak error karakter
mysqli_set_charset($koneksi, 'utf8mb4');

// Cek role untuk tombol kembali
if ($_SESSION['role'] == 'admin') {
    $dashboard = 'dashboardadmin.php';
} else if ($_SESSION['role'] == 'kasir') {
    $dashboard = 'dashboardkasir.php';
} else {
    $dashboard = 'login.php';
}

// ========== PROSES HAPUS PELANGGAN ==========
if (isset($_GET['hapus'])) {
    $id_hapus = intval($_GET['hapus']); // biar aman
    $hapus_query = mysqli_query($koneksi, "DELETE FROM tb_pelanggan WHERE id_pelanggan = $id_hapus");
    if ($hapus_query) {
        $pesan = "<div class='alert alert-success mt-3 text-center'>🗑️ Data pelanggan berhasil dihapus!</div>";
    } else {
        $pesan = "<div class='alert alert-danger mt-3 text-center'>❌ Gagal menghapus data: " . htmlspecialchars(mysqli_error($koneksi)) . "</div>";
    }
}

// ========== PROSES SIMPAN DATA PELANGGAN ==========
if (isset($_POST['simpan'])) {
    $nama   = trim($_POST['nama_pelanggan'] ?? '');
    $alamat = trim($_POST['alamat_pelanggan'] ?? '');
    $no_hp  = trim($_POST['no_hp_pelanggan'] ?? '');

    if ($nama === '' || $alamat === '' || $no_hp === '') {
        $pesan = "<div class='alert alert-danger mt-3 text-center'>❌ Semua field wajib diisi!</div>";
    } else {
        $sql = "INSERT INTO tb_pelanggan (nama_pelanggan, alamat_pelanggan, no_hp_pelanggan, create_at_pelanggan)
                VALUES (?, ?, ?, NOW())";

        if ($stmt = mysqli_prepare($koneksi, $sql)) {
            mysqli_stmt_bind_param($stmt, 'sss', $nama, $alamat, $no_hp);
            if (mysqli_stmt_execute($stmt)) {
                $pesan = "<div class='alert alert-success mt-3 text-center'>✅ Pelanggan berhasil ditambahkan!</div>";
            } else {
                $pesan = "<div class='alert alert-danger mt-3 text-center'>❌ Gagal menyimpan data: " . htmlspecialchars(mysqli_stmt_error($stmt)) . "</div>";
            }
            mysqli_stmt_close($stmt);
        } else {
            $pesan = "<div class='alert alert-danger mt-3 text-center'>❌ Kesalahan query: " . htmlspecialchars(mysqli_error($koneksi)) . "</div>";
        }
    }
}

// Ambil data pelanggan untuk ditampilkan
$data_pelanggan = mysqli_query($koneksi, "SELECT * FROM tb_pelanggan ORDER BY id_pelanggan DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pendaftaran Pelanggan | Valorant Style</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <style>
    body {
      background-color: #0a0a0a;
      color: #ffffff;
      font-family: 'Poppins', sans-serif;
      background-image: radial-gradient(circle at top left, #111, #000 70%);
      min-height: 100vh;
    }

    .logo-container {
      text-align: center;
      margin-bottom: 25px;
    }

    .logo-container img {
      width: 80px;
      filter: drop-shadow(0 0 10px #ff4655);
      animation: pulse 2s infinite alternate;
    }

    @keyframes pulse {
      from { filter: drop-shadow(0 0 10px #ff4655); }
      to { filter: drop-shadow(0 0 25px #ff0019); }
    }

    .valorant-title {
      font-family: 'Bebas Neue', sans-serif;
      color: #ff4655;
      text-transform: uppercase;
      letter-spacing: 2px;
      text-shadow: 0 0 10px #ff4655;
    }

    .card {
      background-color: #0f0f0f;
      border: 1px solid #ff4655;
      box-shadow: 0 0 20px rgba(255, 70, 85, 0.2);
      border-radius: 10px;
    }

    .form-control, textarea {
      background-color: #1a1a1a !important;
      color: #ffffff !important;
      border: 1px solid #ff4655 !important;
    }

    .form-control::placeholder, textarea::placeholder {
      color: #888 !important;
    }

    .form-control:focus, textarea:focus {
      background-color: #111 !important;
      color: #ffffff !important;
      border-color: #ff4655 !important;
      box-shadow: 0 0 10px #ff4655 !important;
    }

    label {
      color: #ff4655;
      font-weight: 600;
    }

    .btn-neon {
      background-color: transparent;
      color: #ff4655;
      border: 2px solid #ff4655;
      font-weight: bold;
      letter-spacing: 1px;
      text-transform: uppercase;
      transition: 0.3s;
    }

    .btn-neon:hover {
      background-color: #ff4655;
      color: #0a0a0a;
      box-shadow: 0 0 15px #ff4655;
    }

    .table-dark-custom {
      background-color: #111;
      color: #ffffff !important;
      border: 1px solid #ff4655;
    }

    .table-dark-custom th {
      background-color: #1a1a1a;
      color: #ff4655;
      text-transform: uppercase;
      letter-spacing: 1px;
      border: 1px solid #ff4655;
    }

    .table-dark-custom td {
      background-color: #0f0f0f;
      color: #ffffff !important;
      border: 1px solid #ff4655;
    }

    .table-dark-custom tr:hover td {
      background-color: #151515;
      box-shadow: inset 0 0 10px rgba(255, 70, 85, 0.3);
    }

    .btn-delete {
      background-color: transparent;
      color: #ff4655;
      border: 1px solid #ff4655;
      padding: 3px 10px;
      border-radius: 5px;
      transition: 0.3s;
    }

    .btn-delete:hover {
      background-color: #ff4655;
      color: #0a0a0a;
      box-shadow: 0 0 10px #ff4655;
    }
  </style>
</head>

<body>
  <div class="container py-5">

    <!-- LOGO -->
    <div class="logo-container">
      <img src="logo_v.png" alt="Logo Valorant">
      <h2 class="valorant-title mt-3">🧾 Pendaftaran Pelanggan</h2>
    </div>

    <!-- BUTTON DASHBOARD -->
    <div class="d-flex justify-content-center mb-4 gap-3">
      <a href="<?= $dashboard ?>" class="btn btn-neon">⬅ Kembali ke Dashboard</a>
    </div>

    <!-- FORM TAMBAH PELANGGAN -->
    <div class="card mb-4 p-4">
      <h4 class="valorant-title text-center mb-3">Tambah Pelanggan Baru</h4>

      <form method="post">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" class="form-control" placeholder="Masukkan nama..." required>
          </div>

          <div class="col-md-6">
            <label class="form-label">No HP Pelanggan</label>
            <input type="text" name="no_hp_pelanggan" class="form-control" placeholder="Contoh: 08123456789" required>
          </div>

          <div class="col-12">
            <label class="form-label">Alamat Pelanggan</label>
            <textarea name="alamat_pelanggan" class="form-control" rows="3" placeholder="Masukkan alamat..." required></textarea>
          </div>

          <div class="col-12 text-center mt-3">
            <button type="submit" name="simpan" class="btn btn-neon w-50">💾 Simpan</button>
          </div>
        </div>
      </form>

      <?php if (isset($pesan)) echo $pesan; ?>
    </div>

    <!-- TABEL DATA PELANGGAN -->
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="valorant-title mb-3 text-center">📜 Daftar Pelanggan Terdaftar</h5>

        <table class="table table-dark-custom table-bordered text-center align-middle">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Pelanggan</th>
              <th>Alamat</th>
              <th>No HP</th>
              <th>Tanggal Daftar</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            if (mysqli_num_rows($data_pelanggan) > 0) {
              while ($pelanggan = mysqli_fetch_assoc($data_pelanggan)) {
                echo "<tr>
                        <td>$no</td>
                        <td>{$pelanggan['nama_pelanggan']}</td>
                        <td>{$pelanggan['alamat_pelanggan']}</td>
                        <td>{$pelanggan['no_hp_pelanggan']}</td>
                        <td>{$pelanggan['create_at_pelanggan']}</td>
                        <td>
                          <a href='?hapus={$pelanggan['id_pelanggan']}' class='btn-delete' onclick='return confirm(\"Yakin ingin menghapus pelanggan ini?\")'>🗑 Hapus</a>
                        </td>
                      </tr>";
                $no++;
              }
            } else {
              echo "<tr><td colspan='6' class='text-muted'>Belum ada data pelanggan.</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
