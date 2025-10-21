<?php
include "integrasidatabase.php";

// kalau tombol beli ditekan
if (isset($_GET['beli'])) {
    $produk_id = $_GET['beli'];

    // ambil harga produk + stok
    $qProduk = mysqli_query($koneksi, "SELECT * FROM produk WHERE produk_id=$produk_id");
    $produk = mysqli_fetch_assoc($qProduk);

    if ($produk && $produk['stok'] > 0) {
        $harga = $produk['harga'];

        // kurangi stok
        mysqli_query($koneksi, "UPDATE produk SET stok = stok - 1 WHERE produk_id=$produk_id");

        // bikin record penjualan baru (pelanggan_id = 0 = Guest)
        mysqli_query($koneksi, "INSERT INTO penjualan (tgl_penjualan, total_harga, pelanggan_id) 
                                VALUES (NOW(), $harga, 0)");
        $id_penjualan = mysqli_insert_id($koneksi);

        // insert ke detail penjualan
        mysqli_query($koneksi, "INSERT INTO detail_penjualan (id_penjualan, produk_id, qty, subtotal) 
                                VALUES ($id_penjualan, $produk_id, 1, $harga)");

        echo "<script>alert('Produk berhasil dibeli!'); window.location='dashboardpenjualan.php';</script>";
    } else {
        echo "<script>alert('Stok habis!'); window.location='dashboardpenjualan.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Dashboard Penjualan</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

  <!-- Header -->
  <header class="bg-success text-white text-center py-4">
    <h1 class="fw-bold">Produk UMKM</h1>
    <p class="mb-0">Dukung produk lokal dengan kualitas terbaik</p>
  </header>

  <!-- Main Content -->
  <main class="container my-5">
    <div class="row g-4">
      <?php
      $query = "SELECT * FROM produk";
      $result = mysqli_query($koneksi, $query);
      while ($row = mysqli_fetch_assoc($result)) {
      ?>
        <div class="col-12 col-md-4 col-lg-3">
          <div class="card shadow-sm h-100">
            <div class="card-body d-flex flex-column">
              <!-- Nama Produk -->
              <h5 class="card-title fw-semibold"><?php echo $row['nama_produk']; ?></h5>

              <!-- Harga -->
              <p class="card-text text-muted mb-1">
                Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?>
              </p>

              <!-- Stok -->
              <p class="card-text small text-secondary mb-2">
                Stok : <?php echo $row['stok']; ?>
              </p>

              <!-- Deskripsi (kalau ada kolom deskripsi) -->
              <?php if (!empty($row['deskripsi'])) { ?>
                <p class="card-text small text-muted"><?php echo $row['deskripsi']; ?></p>
              <?php } ?>

              <!-- Tombol Beli -->
              <div class="mt-auto">
                <a href="dashboardpenjualan.php?beli=<?= $row['produk_id'] ?>" 
                   class="btn btn-success w-100">Beli</a>
              </div>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-dark text-white text-center py-3 mt-5">
    <p class="mb-0">&copy; <?php echo date("Y"); ?> UMKM Lokal. All Rights Reserved.</p>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
