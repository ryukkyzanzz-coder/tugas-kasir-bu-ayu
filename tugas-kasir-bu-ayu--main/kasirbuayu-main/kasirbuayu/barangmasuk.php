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
    $dashboard = 'login.php';
}

// Proses tambah barang masuk
if (isset($_POST['tambah'])) {
    $produk_id = $_POST['produk_id'];
    $jumlah = $_POST['jumlah'];

    $insert = mysqli_query($koneksi, "INSERT INTO barang_masuk (produk_id, jumlah) VALUES ('$produk_id', '$jumlah')");
    if ($insert) {
        mysqli_query($koneksi, "UPDATE produk SET stok = stok + $jumlah WHERE produk_id = '$produk_id'");
        echo "<script>alert('Barang berhasil ditambahkan!'); window.location='barangmasuk.php';</script>";
    } else {
        echo "<script>alert('Gagal menambah barang!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Barang Masuk | Toko Valto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@600&display=swap');

        body {
            background-color: #0d0d0d;
            color: #fff;
            font-family: 'Orbitron', 'Courier New', monospace;
            background-image: radial-gradient(circle at top left, #111, #000 70%);
            min-height: 100vh;
        }
        .logo-container {
            text-align: center;
            margin-bottom: 20px;
        }
        .logo-container img {
            width: 80px;
            filter: drop-shadow(0 0 10px red);
            animation: pulse 2s infinite alternate;
        }
        @keyframes pulse {
            from { filter: drop-shadow(0 0 10px red); }
            to { filter: drop-shadow(0 0 25px crimson); }
        }
        .card {
            background-color: #0f0f0f;
            border: 1px solid #ff4040;
            box-shadow: 0 0 20px rgba(255, 0, 0, 0.2);
            border-radius: 10px;
        }
        .form-select, .form-control {
            background-color: #1a1a1a;
            color: #fff;
            border: 1px solid #ff4040;
        }
        .form-select:focus, .form-control:focus {
            background-color: #111;
            border-color: #ff4040;
            box-shadow: 0 0 10px #ff4040;
        }
        .btn-neon {
            background-color: #0d0d0d;
            color: #ff4040;
            border: 2px solid #ff4040;
            font-weight: bold;
            letter-spacing: 1px;
            transition: 0.3s;
        }
        .btn-neon:hover {
            background-color: #ff4040;
            color: #0d0d0d;
            box-shadow: 0 0 15px #ff4040;
        }

        /* --- TABLE STYLING --- */
        .table-dark-custom {
            background-color: #111;
            border: 1px solid #ff4040;
            color: #fff;
        }
        .table-dark-custom th {
            background-color: #1a1a1a;
            color: #ff4040;
            text-transform: uppercase;
            border-color: #ff4040;
        }
        .table-dark-custom td {
            background-color: #0f0f0f;
            color: #ffffff; /* ✅ Biar teks tabel putih semua */
            border-color: #ff4040;
        }
        .table-dark-custom tr:hover td {
            background-color: #1a1a1a;
            color: #ff8080;
            transition: 0.2s;
        }
        .text-muted {
            color: #aaa !important;
        }
    </style>
</head>
<body>

<div class="container py-4">

    <div class="logo-container">
        <img src="logo_v.png" alt="Logo V">
        <h2 class="mt-3" style="color:#ff4040; text-shadow:0 0 10px red;">📦 Barang Masuk</h2>
    </div>

    <div class="d-flex justify-content-center mb-4 gap-3">
        <a href="<?php echo $dashboard; ?>" class="btn btn-neon">⬅️ Kembali ke Dashboard</a>
        <a href="detailpenjualan.php" class="btn btn-neon">📦 Lihat Stok Barang</a>
    </div>

    <div class="card mb-4 p-3">
        <form method="POST" class="row g-3">
            <div class="col-md-6">
                <label class="form-label text-danger">Pilih Produk</label>
                <select name="produk_id" class="form-select" required>
                    <option value="">-- Pilih Produk --</option>
                    <?php
                    $produk = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY nama_produk ASC");
                    while ($p = mysqli_fetch_assoc($produk)) {
                        echo "<option value='{$p['produk_id']}'>{$p['nama_produk']} (stok: {$p['stok']})</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label text-danger">Jumlah Barang Masuk</label>
                <input type="number" name="jumlah" class="form-control" min="1" required>
            </div>

            <div class="col-12 text-center">
                <button type="submit" name="tambah" class="btn btn-neon w-50">➕ Tambah Barang</button>
            </div>
        </form>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="mb-3 text-danger">📜 Riwayat Barang Masuk</h5>
            <table class="table table-dark-custom table-bordered text-center align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Jumlah</th>
                        <th>Tanggal Masuk</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = mysqli_query($koneksi, "
                        SELECT bm.*, p.nama_produk 
                        FROM barang_masuk bm
                        LEFT JOIN produk p ON bm.produk_id = p.produk_id
                        ORDER BY bm.tanggal_masuk DESC
                    ");
                    if (mysqli_num_rows($query) > 0) {
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($query)) {
                            echo "
                            <tr>
                                <td>$no</td>
                                <td>{$row['nama_produk']}</td>
                                <td>{$row['jumlah']}</td>
                                <td>{$row['tanggal_masuk']}</td>
                            </tr>";
                            $no++;
                        }
                    } else {
                        echo "<tr><td colspan='4' class='text-muted'>Belum ada data barang masuk.</td></tr>";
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
