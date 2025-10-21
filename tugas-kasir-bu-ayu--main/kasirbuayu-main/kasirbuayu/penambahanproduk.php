<?php
include "integrasidatabase.php";

// ------------------- Tambah Produk -------------------
if (isset($_POST['tambah'])) {
    $nama  = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    $sql = "INSERT INTO produk (nama_produk, harga, stok) VALUES ('$nama', '$harga', '$stok')";
    mysqli_query($koneksi, $sql);
    header("Location: penambahanproduk.php");
    exit;
}

// ------------------- Hapus Produk -------------------
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM produk WHERE produk_id=$id");
    header("Location: penambahanproduk.php");
    exit;
}

// ------------------- Update Produk -------------------
if (isset($_POST['update'])) {
    $id    = $_POST['produk_id'];
    $nama  = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    $sql = "UPDATE produk SET nama_produk='$nama', harga='$harga', stok='$stok' WHERE produk_id=$id";
    mysqli_query($koneksi, $sql);
    header("Location: penambahanproduk.php");
    exit;
}

// ------------------- Ambil semua produk -------------------
$result = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY produk_id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

    <h2 class="mb-4">Tambah Produk</h2>
    <!-- Tombol Back -->
    <div class="mb-4">
        <a href="dashboardadmin.php" class="btn btn-secondary">⬅️ Kembali ke Dashboard</a>
    </div>
    <form method="POST" class="row g-3 mb-4">
        <div class="col-md-4">
            <input type="text" class="form-control" name="nama_produk" placeholder="Nama Produk" required>
        </div>
        <div class="col-md-3">
            <input type="number" class="form-control" name="harga" placeholder="Harga" required>
        </div>
        <div class="col-md-2">
            <input type="number" class="form-control" name="stok" placeholder="Stok" required>
        </div>
        <div class="col-md-2">
            <button type="submit" name="tambah" class="btn btn-success w-100">Tambah</button>
        </div>
    </form>

    <h2 class="mb-3">Daftar Produk</h2>
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $row['produk_id'] ?></td>
                <td><?= $row['nama_produk'] ?></td>
                <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                <td><?= $row['stok'] ?></td>
                <td>
                    <!-- Form edit inline -->
                    <form method="POST" class="d-flex gap-2 flex-wrap">
                        <input type="hidden" name="produk_id" value="<?= $row['produk_id'] ?>">
                        <input type="text" class="form-control form-control-sm" name="nama_produk" value="<?= $row['nama_produk'] ?>" required>
                        <input type="number" class="form-control form-control-sm" name="harga" value="<?= $row['harga'] ?>" required>
                        <input type="number" class="form-control form-control-sm" name="stok" value="<?= $row['stok'] ?>" required>
                        <button type="submit" name="update" class="btn btn-primary btn-sm">Simpan</button>
                        <a href="penambahanproduk.php?hapus=<?= $row['produk_id'] ?>" 
                          class="btn btn-danger btn-sm"
                          onclick="return confirm('Yakin mau hapus produk ini?');">Hapus</a>
                    </form>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
