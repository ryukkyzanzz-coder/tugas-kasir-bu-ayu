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

// Query laporan (pakai subquery biar SUM gak dobel)
$query = "
SELECT 
    p.produk_id,
    p.nama_produk,
    p.harga,
    COALESCE(bm.total_masuk, 0) AS total_masuk,
    COALESCE(bk.total_keluar, 0) AS total_keluar,
    (COALESCE(bm.total_masuk, 0) - COALESCE(bk.total_keluar, 0)) AS sisa_stok
FROM produk p
LEFT JOIN (
    SELECT produk_id, SUM(jumlah) AS total_masuk
    FROM barang_masuk
    GROUP BY produk_id
) bm ON p.produk_id = bm.produk_id
LEFT JOIN (
    SELECT produk_id, SUM(jumlah) AS total_keluar
    FROM barang_keluar
    GROUP BY produk_id
) bk ON p.produk_id = bk.produk_id
ORDER BY p.produk_id ASC
";

$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan Barang Masuk & Keluar</title>

<style>
    body {
        background-color: #0a0a0a;
        font-family: "Courier New", monospace;
        color: #fff;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
    }

    .container {
        background-color: #000;
        border: 2px solid #ff1a1a;
        box-shadow: 0 0 25px #ff1a1a;
        border-radius: 10px;
        padding: 20px;
        width: 90%;
        max-width: 1100px;
        text-align: center;
    }

    h2 {
        color: #ff3333;
        text-shadow: 0 0 15px #ff0000;
        margin-bottom: 30px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background-color: #000;
        color: #fff;
        border: 1px solid #ff3333;
        margin-bottom: 20px;
    }

    th, td {
        border: 1px solid #ff3333;
        padding: 10px;
        text-align: center;
    }

    th {
        background-color: #111;
        color: #ff4d4d;
        font-weight: bold;
    }

    tr:nth-child(even) {
        background-color: #151515;
    }

    tr:hover {
        background-color: #222;
    }

    tfoot td {
        background-color: #111;
        color: #ff4d4d;
        font-weight: bold;
    }

    .btn {
        background-color: #ff3333;
        color: #fff;
        border: none;
        padding: 10px 20px;
        margin: 5px;
        border-radius: 25px;
        cursor: pointer;
        transition: 0.2s;
        font-weight: bold;
        text-decoration: none;
        box-shadow: 0 0 10px #ff0000;
    }

    .btn:hover {
        background-color: #ff6666;
        box-shadow: 0 0 20px #ff3333;
    }

    .btn i {
        margin-right: 5px;
    }

    /* 🌟 TAMBAHAN UNTUK CETAK (PRINT MODE) */
    @media print {
        body {
            background: #fff !important;
            color: #000 !important;
            box-shadow: none !important;
        }

        .container {
            background: #fff !important;
            border: 1px solid #000 !important;
            box-shadow: none !important;
            color: #000 !important;
        }

        table {
            background: #fff !important;
            color: #000 !important;
            border: 1px solid #000 !important;
        }

        th, td {
            border: 1px solid #000 !important;
            color: #000 !important;
            background: #fff !important;
        }

        h2 {
            color: #000 !important;
            text-shadow: none !important;
        }

        .btn {
            display: none !important; /* tombol cetak & kembali tidak ikut tercetak */
        }
    }
</style>
</head>
<body>

<div class="container">
    <h2>📦 LAPORAN BARANG MASUK & KELUAR 📦</h2>

    <table>
        <thead>
            <tr>
                <th>ID Produk</th>
                <th>Nama Produk</th>
                <th>Harga (Rp)</th>
                <th>Total Masuk</th>
                <th>Jumlah Keluar</th>
                <th>Sisa Stok</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $totalMasuk = 0;
            $totalKeluar = 0;
            $totalSisa = 0;

            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['produk_id']}</td>
                        <td>{$row['nama_produk']}</td>
                        <td>" . number_format($row['harga'], 0, ',', '.') . "</td>
                        <td>{$row['total_masuk']}</td>
                        <td>{$row['total_keluar']}</td>
                        <td>{$row['sisa_stok']}</td>
                      </tr>";

                $totalMasuk += $row['total_masuk'];
                $totalKeluar += $row['total_keluar'];
                $totalSisa += $row['sisa_stok'];
            }
            ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3">TOTAL</td>
                <td><?= $totalMasuk ?></td>
                <td><?= $totalKeluar ?></td>
                <td><?= $totalSisa ?></td>
            </tr>
        </tfoot>
    </table>

    <a href="<?= $dashboard ?>" class="btn">← Kembali ke Dashboard</a>
    <button class="btn" onclick="window.print()"><i>🖨</i> Cetak</button>
</div>

</body>
</html>
