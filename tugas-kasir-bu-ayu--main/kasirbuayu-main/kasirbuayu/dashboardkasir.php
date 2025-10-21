<?php 
include "integrasidatabase.php";
session_start();

if (!isset($_SESSION['nama_user']) || $_SESSION['role'] !== 'kasir') {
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
  <title>Dashboard Kasir | Valorant Theme</title>

  <style>
    /* === Valorant Theme === */
    @import url('https://fonts.googleapis.com/css2?family=Share+Tech+Mono&display=swap');

    body {
      background-color: #0a0a0a;
      font-family: "Share Tech Mono", monospace;
      color: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
    }

    .container {
      background-color: #000;
      border: 2px solid #ff1a1a;
      box-shadow: 0 0 25px #ff1a1a;
      border-radius: 15px;
      padding: 40px;
      width: 90%;
      max-width: 500px;
      text-align: center;
      position: relative;
    }

    h2 {
      color: #ff3333;
      text-shadow: 0 0 15px #ff0000;
      margin-bottom: 40px;
      font-size: 28px;
      letter-spacing: 2px;
    }

    .btn {
      display: block;
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: none;
      border-radius: 30px;
      background-color: #ff1a1a;
      color: #fff;
      font-weight: bold;
      cursor: pointer;
      text-decoration: none;
      text-transform: uppercase;
      letter-spacing: 1px;
      transition: 0.3s;
      box-shadow: 0 0 15px #ff0000;
    }

    .btn:hover {
      background-color: #ff4d4d;
      box-shadow: 0 0 30px #ff3333;
      transform: scale(1.03);
    }

    .logout-btn {
      position: absolute;
      bottom: -50px;
      left: 50%;
      transform: translateX(-50%);
      background-color: transparent;
      border: 2px solid #ff3333;
      color: #ff4d4d;
      border-radius: 30px;
      padding: 8px 25px;
      text-decoration: none;
      font-weight: bold;
      transition: 0.3s;
      box-shadow: 0 0 10px #ff0000;
    }

    .logout-btn:hover {
      background-color: #ff3333;
      color: #fff;
      box-shadow: 0 0 20px #ff3333;
    }

    .valorant-line {
      width: 60%;
      height: 2px;
      background-color: #ff1a1a;
      box-shadow: 0 0 15px #ff0000;
      margin: 15px auto;
    }

    .logo {
      font-size: 20px;
      color: #ff3333;
      text-shadow: 0 0 10px #ff0000;
      margin-bottom: 10px;
    }

    @media print {
      .btn, .logout-btn {
        display: none !important;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>DASHBOARD KASIR</h2>

    <a href="daftarpelanggan.php" class="btn"> Daftar Pelanggan</a>
    <a href="transaksipenjualan.php" class="btn"> Transaksi Penjualan</a>
    <a href="detailpenjualan.php" class="btn"> Stok Penjualan</a>
    <a href="historypembelanjaan.php" class="btn"> Laporan Penjualan</a>
    <a href="dashboardkasir.php?logout=true" class="logout-btn"> Log Out</a>
  </div>

</body>
</html>
