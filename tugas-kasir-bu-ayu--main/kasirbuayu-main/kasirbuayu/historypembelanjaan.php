<?php
include "integrasidatabase.php";
session_start();

// Cek login
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit;
}

// Tentukan dashboard sesuai role
if ($_SESSION['role'] === 'admin') {
    $dashboard = 'dashboardadmin.php';
} elseif ($_SESSION['role'] === 'kasir') {
    $dashboard = 'dashboardkasir.php';
} else {
    $dashboard = 'login.php';
}

// Hapus semua transaksi
if (isset($_GET['all']) && $_GET['all'] === 'true') {
    $hapus = mysqli_query($koneksi, "DELETE FROM transaksi_penjualan");
    if ($hapus) {
        echo "<script>alert('Semua data transaksi berhasil dihapus!'); window.location='historypembelanjaan.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus semua data: " . mysqli_error($koneksi) . "');</script>";
    }
}

// Hapus transaksi tertentu
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $hapus = mysqli_query($koneksi, "DELETE FROM transaksi_penjualan WHERE id = $id");
    if ($hapus) {
        echo "<script>alert('Transaksi berhasil dihapus!'); window.location='historypembelanjaan.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus transaksi: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>📄 History Transaksi Penjualan</title>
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

        .table {
            color: white;
        }

        .table thead th {
            background-color: #111;
            border-bottom: 2px solid #ff4655;
            color: white !important; /* 🔥 ini yang bikin header tabel putih */
            text-align: center;
        }

        .table-hover tbody tr:hover {
            background-color: #222;
        }

        .btn {
            border-radius: 8px;
            text-transform: uppercase;
            font-weight: bold;
        }

        .btn-success {
            background-color: #1f8b4c;
            border: none;
        }

        .btn-success:hover {
            box-shadow: 0 0 10px #1f8b4c;
        }

        .btn-danger {
            background-color: #b22222;
            border: none;
        }

        .btn-danger:hover {
            background-color: #ff1f1f;
            box-shadow: 0 0 10px #ff4655;
        }

        .btn-primary {
            background-color: #ff4655;
            border: none;
        }

        .btn-primary:hover {
            background-color: #ff1f3d;
            box-shadow: 0 0 10px #ff4655;
        }

        .table td {
            vertical-align: middle;
        }

        .text-muted {
            color: #aaa !important;
        }

        .container {
            animation: fadeIn 0.6s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">📄 History Transaksi Penjualan</h2>
        <div>
            <a href="<?php echo $dashboard; ?>" class="btn btn-success me-2">⬅️ Kembali</a>
            <a href="historypembelanjaan.php?all=true" 
               onclick="return confirm('Yakin ingin menghapus semua transaksi?')" 
               class="btn btn-danger">🗑️ Hapus Semua</a>
        </div>
    </div>

    <div class="card p-3">
        <div class="card-body">
            <table class="table table-hover align-middle text-center">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Transaksi</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Petugas</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!$koneksi) {
                        echo "<tr><td colspan='7' class='text-center text-danger'>Koneksi database gagal.</td></tr>";
                    } else {
                        $query = "
                            SELECT t.*, u.nama_user AS nama_petugas
                            FROM transaksi_penjualan t
                            LEFT JOIN user u ON t.id_user = u.id_user
                            ORDER BY t.id DESC
                        ";
                        $result = mysqli_query($koneksi, $query);

                        if ($result && mysqli_num_rows($result) > 0) {
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "
                                <tr>
                                    <td>{$no}</td>
                                    <td>" . htmlspecialchars($row['id_transaksi']) . "</td>
                                    <td>" . htmlspecialchars($row['nama_barang']) . "</td>
                                    <td>{$row['jumlah']}</td>
                                    <td>" . htmlspecialchars($row['nama_petugas'] ?? '-') . "</td>
                                    <td>" . htmlspecialchars($row['tanggal_transaksi'] ?? '-') . "</td>
                                    <td>
                                        <a href='selesaitransaksi.php?id_transaksi={$row['id_transaksi']}' target='_blank' class='btn btn-sm btn-primary'>🖨️ Cetak</a>
                                        <a href='historypembelanjaan.php?id={$row['id']}' 
                                           onclick='return confirm(\"Yakin ingin menghapus transaksi ini?\")' 
                                           class='btn btn-sm btn-danger'>Hapus</a>
                                    </td>
                                </tr>";
                                $no++;
                            }
                        } else {
                            echo "<tr><td colspan='7' class='text-center text-muted py-4'>Belum ada transaksi.</td></tr>";
                        }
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
