<?php 
include "integrasidatabase.php";
session_start();

if (!isset($_SESSION['nama_user']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php?msg=belum_login");
  exit();
}

if (isset($_GET['logout'])) {
  session_unset();
  session_destroy();
  header("Location: login.php?msg=logout");
  exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin | Valto System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #0d0d0d;
      color: #fff;
      font-family: 'Courier New', monospace;
      overflow-x: hidden;
    }

    .logo-top {
      width: 100px;
      filter: drop-shadow(0 0 10px #ff4655);
      margin-bottom: 15px;
      animation: glow 1.5s infinite alternate;
    }

    @keyframes glow {
      from { filter: drop-shadow(0 0 5px #ff4655); }
      to { filter: drop-shadow(0 0 20px #ff4655); }
    }

    .card {
      background: rgba(20, 20, 20, 0.95);
      border: 2px solid #ff4655;
      box-shadow: 0 0 25px rgba(255, 70, 85, 0.3);
      border-radius: 15px;
      padding: 10px;
      transition: transform 0.3s;
    }

    .card:hover {
      transform: scale(1.02);
      box-shadow: 0 0 35px rgba(255, 70, 85, 0.5);
    }

    .btn-custom {
      background-color: #0d0d0d;
      border: 2px solid #ff4655;
      color: #ff4655;
      font-weight: bold;
      letter-spacing: 1px;
      transition: all 0.3s;
      box-shadow: inset 0 0 10px rgba(255, 70, 85, 0.2);
    }

    .btn-custom:hover {
      background-color: #ff4655;
      color: #fff;
      box-shadow: 0 0 10px #ff4655;
      transform: translateY(-2px);
    }

    .logout-btn {
      background-color: #ff4655;
      color: white;
      border: none;
      transition: all 0.3s;
    }

    .logout-btn:hover {
      background-color: #e63b4d;
      box-shadow: 0 0 15px #ff4655;
      transform: scale(1.05);
    }

    .title {
      color: #ff4655;
      font-weight: bold;
      letter-spacing: 2px;
      text-shadow: 0 0 8px #ff4655;
    }

    .glow-line {
      width: 80px;
      height: 3px;
      background: #ff4655;
      margin: 10px auto 20px;
      box-shadow: 0 0 15px #ff4655;
    }
  </style>
</head>

<body>
  <div class="container mt-5">
    <div class="row justify-content-center text-center">
      <div class="col-md-6">
        <div class="card p-4 shadow-lg">
          <img src="logo_v.png" alt="Logo Valto" class="logo-top">
          <h2 class="title mb-2">DASHBOARD ADMIN</h2>
          <div class="glow-line"></div>

          <table class="table table-borderless text-center mb-0">
            <tr>
              <td><a href="daftarpelanggan.php" class="btn btn-custom w-100 mb-2">Daftar Pelanggan</a></td>
            </tr>
            <tr>
              <td><a href="transaksipenjualan.php" class="btn btn-custom w-100 mb-2">Transaksi Penjualan</a></td>
            </tr>
            <tr>
              <td><a href="barangmasuk.php" class="btn btn-custom w-100 mb-2">Barang Masuk</a></td>
            </tr>
            <tr>
              <td><a href="detailpenjualan.php" class="btn btn-custom w-100 mb-2">Stok Barang</a></td>
            </tr>
            <tr>
              <td><a href="historypembelanjaan.php" class="btn btn-custom w-100 mb-2">History Penjualan</a></td>
            </tr>
            <!-- ✅ Tombol baru diarahkan ke lapooran_barang.php -->
            <tr>
              <td><a href="lapooran_barang.php" class="btn btn-custom w-100 mb-2">Laporan Barang</a></td>
            </tr>
          </table>

          <div class="mt-4 text-start">
            <a href="dashboardadmin.php?logout=true" class="btn logout-btn rounded-pill px-4">Log Out</a>
          </div>

        </div>
      </div>
    </div>
  </div>

</body>
</html>
