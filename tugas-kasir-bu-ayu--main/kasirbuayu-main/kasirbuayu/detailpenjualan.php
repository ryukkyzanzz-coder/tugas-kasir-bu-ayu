<?php
include "integrasidatabase.php";
session_start();

// Cek login
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit;
}

// Tentuin dashboard sesuai role
if ($_SESSION['role'] === 'admin') {
    $dashboard = 'dashboardadmin.php';
} elseif ($_SESSION['role'] === 'kasir') {
    $dashboard = 'dashboardkasir.php';
} else {
    $dashboard = 'dashboardadmin.php';
}

// Tambah produk
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    $query = "INSERT INTO produk (nama_produk, harga, stok, tanggal_input) VALUES ('$nama', '$harga', '$stok', NOW())";
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Produk berhasil ditambahkan!'); window.location='detailpenjualan.php';</script>";
    } else {
        echo "<script>alert('Gagal menambah produk: " . mysqli_error($koneksi) . "');</script>";
    }
}

// Hapus produk
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $hapus = mysqli_query($koneksi, "DELETE FROM produk WHERE produk_id = '$id'");
    if ($hapus) {
        echo "<script>alert('Produk berhasil dihapus!'); window.location='detailpenjualan.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus produk!');</script>";
    }
}

// Edit produk
if (isset($_POST['edit'])) {
    $id = $_POST['produk_id'];
    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    $update = mysqli_query($koneksi, "UPDATE produk SET nama_produk='$nama', harga='$harga', stok='$stok' WHERE produk_id='$id'");
    if ($update) {
        echo "<script>alert('Produk berhasil diubah!'); window.location='detailpenjualan.php';</script>";
    } else {
        echo "<script>alert('Gagal mengubah produk!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>📦 Detail Produk Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #0d0d0d;
            color: white;
            font-family: 'Orbitron', 'Courier New', monospace;
        }

        h2 {
            color: #ff4655;
            text-shadow: 0 0 10px #ff4655;
        }

        .card {
            background: #1a1a1a;
            border: 2px solid #ff4655;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(255, 70, 85, 0.4);
        }

        /* === HEADER PUTIH === */
        .table thead th {
            background-color: #111;
            color: #fff;
            border-bottom: 2px solid #ff4655;
            text-align: center;
        }

        /* === ISI TABEL PUTIH, BACKGROUND GELAP === */
        .table tbody tr {
            background-color: #0d0d0d;
            color: #fff;
        }

        /* === HOVER GLOW === */
        .table-hover tbody tr:hover {
            background-color: #1a1a1a;
            box-shadow: inset 0 0 10px rgba(255, 70, 85, 0.5);
            transition: 0.2s;
        }

        .btn {
            border-radius: 8px;
            text-transform: uppercase;
            font-weight: bold;
        }

        .btn-primary {
            background-color: #ff4655;
            border: none;
        }

        .btn-primary:hover {
            background-color: #ff1f3d;
            box-shadow: 0 0 10px #ff4655;
        }

        .btn-success {
            background-color: #1f8b4c;
            border: none;
        }

        .btn-success:hover {
            box-shadow: 0 0 10px #1f8b4c;
        }

        .btn-warning {
            background-color: #e0a800;
            border: none;
            color: black;
        }

        .btn-warning:hover {
            background-color: #ffcc00;
            box-shadow: 0 0 10px #e0a800;
        }

        .btn-danger {
            background-color: #b22222;
            border: none;
        }

        .btn-danger:hover {
            background-color: #ff1f1f;
            box-shadow: 0 0 10px #ff4655;
        }

        .modal-content {
            background: #1a1a1a;
            border: 2px solid #ff4655;
            border-radius: 12px;
            color: white;
        }

        .modal-header {
            border-bottom: 1px solid #ff4655;
        }

        .form-control {
            background-color: #111;
            border: 1px solid #ff4655;
            color: white;
        }

        .form-control:focus {
            background-color: #1f1f1f;
            color: white;
            border-color: #ff4655;
            box-shadow: 0 0 10px #ff4655;
        }

        label {
            color: #ff9ea9;
        }

        .btn-close {
            filter: invert(1);
        }
    </style>
</head>

<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">📦 Detail Produk Penjualan</h2>
        <div>
            <a href="<?php echo $dashboard; ?>" class="btn btn-success me-2">⬅️ Dashboard</a>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">➕ Tambah Produk</button>
        </div>
    </div>

    <div class="card p-3">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Tanggal Input</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $produk = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY produk_id DESC");
                    if (mysqli_num_rows($produk) > 0) {
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($produk)) {
                            echo "
                            <tr>
                                <td class='text-center'>$no</td>
                                <td>" . htmlspecialchars($row['nama_produk']) . "</td>
                                <td class='text-end'>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>
                                <td class='text-center'>{$row['stok']}</td>
                                <td class='text-center'>{$row['tanggal_input']}</td>
                                <td class='text-center'>
                                    <button class='btn btn-warning btn-sm' data-bs-toggle='modal' data-bs-target='#modalEdit{$row['produk_id']}'>✏️ Edit</button>
                                    <a href='detailpenjualan.php?hapus={$row['produk_id']}' onclick='return confirm(\"Yakin ingin menghapus produk ini?\")' class='btn btn-danger btn-sm'>🗑️ Hapus</a>
                                </td>
                            </tr>";

                            // Modal Edit Produk
                            echo "
                            <div class='modal fade' id='modalEdit{$row['produk_id']}' tabindex='-1'>
                              <div class='modal-dialog'>
                                <div class='modal-content'>
                                  <form method='POST'>
                                    <div class='modal-header'>
                                      <h5 class='modal-title text-danger'>✏️ Edit Produk</h5>
                                      <button type='button' class='btn-close' data-bs-dismiss='modal'></button>
                                    </div>
                                    <div class='modal-body'>
                                      <input type='hidden' name='produk_id' value='{$row['produk_id']}'>
                                      <div class='mb-3'>
                                        <label class='form-label'>Nama Produk</label>
                                        <input type='text' name='nama_produk' value='{$row['nama_produk']}' class='form-control' required>
                                      </div>
                                      <div class='mb-3'>
                                        <label class='form-label'>Harga</label>
                                        <input type='number' name='harga' value='{$row['harga']}' class='form-control' required>
                                      </div>
                                      <div class='mb-3'>
                                        <label class='form-label'>Stok</label>
                                        <input type='number' name='stok' value='{$row['stok']}' class='form-control' required>
                                      </div>
                                    </div>
                                    <div class='modal-footer'>
                                      <button type='submit' name='edit' class='btn btn-primary'>💾 Simpan Perubahan</button>
                                    </div>
                                  </form>
                                </div>
                              </div>
                            </div>
                            ";
                            $no++;
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center text-muted py-4'>Belum ada produk yang ditambahkan.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Produk -->
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST">
        <div class="modal-header">
          <h5 class="modal-title text-danger">➕ Tambah Produk Baru</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Nama Produk</label>
            <input type="text" name="nama_produk" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="harga" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Stok</label>
            <input type="number" name="stok" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="tambah" class="btn btn-primary">💾 Tambah Produk</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
