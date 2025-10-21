<?php
include "integrasidatabase.php";
session_start();
date_default_timezone_set('Asia/Jakarta');

// Cek login
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit;
}

// Tentukan dashboard sesuai role
$dashboard = ($_SESSION['role'] == 'admin') ? 'dashboardadmin.php' :
            (($_SESSION['role'] == 'kasir') ? 'dashboardkasir.php' : 'login.php');

// Ambil id_transaksi
$id_transaksi = $_POST['id_transaksi'] ?? $_GET['id_transaksi'] ?? '';
$id_transaksi = mysqli_real_escape_string($koneksi, $id_transaksi);

// ==== PESAN ERROR DENGAN STYLE VALORANT ====
function tampilkanError($pesan, $dashboard) {
    echo "
    <!DOCTYPE html>
    <html lang='id'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Error Transaksi</title>
        <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'>
        <style>
            body {
                background-color: #0d0d0d;
                color: #fff;
                font-family: 'Orbitron', 'Courier New', monospace;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                flex-direction: column;
                text-align: center;
            }
            .error-box {
                background: #1a1a1a;
                border: 2px solid #ff4655;
                padding: 30px;
                border-radius: 15px;
                box-shadow: 0 0 20px rgba(255,70,85,0.6);
                max-width: 420px;
                animation: fadeIn 0.8s ease-in-out;
            }
            h1 {
                color: #ff4655;
                font-size: 2rem;
                text-shadow: 0 0 10px #ff4655;
            }
            p {
                color: #ccc;
                margin-top: 10px;
            }
            .btn-valorant {
                background-color: #ff4655;
                border: none;
                color: white;
                padding: 10px 20px;
                border-radius: 8px;
                text-transform: uppercase;
                font-weight: bold;
                margin-top: 20px;
                transition: 0.3s;
            }
            .btn-valorant:hover {
                background-color: #ff1f3d;
                box-shadow: 0 0 15px #ff4655;
            }
            @keyframes fadeIn {
                from { opacity: 0; transform: scale(0.9); }
                to { opacity: 1; transform: scale(1); }
            }
        </style>
    </head>
    <body>
        <div class='error-box'>
            <h1>❌ $pesan</h1>
            <p>Silakan kembali dan periksa kembali transaksi Anda.</p>
            <a href='$dashboard' class='btn btn-valorant'>⬅️ Kembali</a>
        </div>
    </body>
    </html>
    ";
    exit;
}

if (empty($id_transaksi)) {
    tampilkanError('ID Transaksi Tidak Ditemukan!', $dashboard);
}

// Ambil data transaksi + user
$query = "
    SELECT t.*, u.nama_user AS nama_petugas
    FROM transaksi_penjualan t
    LEFT JOIN user u ON t.id_user = u.id_user
    WHERE t.id_transaksi = '$id_transaksi'
";
$result = mysqli_query($koneksi, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    tampilkanError('Transaksi Tidak Ditemukan!', $dashboard);
}

// ===== Data Transaksi =====
$total_all = 0;
$items = [];
$nama_petugas = 'Petugas';
$tanggal_transaksi = date('Y-m-d H:i:s');

while ($row = mysqli_fetch_assoc($result)) {
    $harga = (int)$row['harga'];
    $jumlah = (int)$row['jumlah'];
    $total = $harga * $jumlah;
    $total_all += $total;

    $items[] = [
        'nama_barang' => $row['nama_barang'],
        'jumlah' => $jumlah,
        'harga' => $harga,
        'total' => $total
    ];

    if (!empty($row['nama_petugas'])) {
        $nama_petugas = $row['nama_petugas'];
    }
    if (!empty($row['tanggal_transaksi'])) {
        $tanggal_transaksi = $row['tanggal_transaksi'];
    }
}

$waktu = date('d-m-Y H:i', strtotime($tanggal_transaksi));
unset($_SESSION['id_transaksi']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selesai Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #0d0d0d;
            color: #fff;
            font-family: 'Courier New', monospace;
        }
        .overlay {
            position: fixed;
            inset: 0;
            background-color: rgba(0, 0, 0, 0.95);
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            z-index: 9999;
            animation: fadeOut 1s ease-in-out 1s forwards;
        }
        .overlay img {
            width: 120px;
            filter: drop-shadow(0 0 10px red);
            animation: glow 0.5s infinite alternate;
        }
        .overlay h1 {
            color: #ff4655;
            margin-top: 20px;
            font-size: 2rem;
            font-weight: bold;
            text-shadow: 0 0 8px #ff4655;
        }
        @keyframes glow {
            from { filter: drop-shadow(0 0 5px red); }
            to { filter: drop-shadow(0 0 20px red); }
        }
        @keyframes fadeOut {
            to { opacity: 0; visibility: hidden; }
        }
        .struk {
            max-width: 420px;
            margin: 60px auto;
            background: #1a1a1a;
            padding: 25px;
            border: 2px solid #ff4655;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(255,70,85,0.4);
            opacity: 0;
            animation: fadeIn 1s ease-in-out 3s forwards;
        }
        @keyframes fadeIn {
            to { opacity: 1; }
        }
        .line {
            border-top: 1px dashed #777;
            margin: 10px 0;
        }
        .total {
            font-weight: bold;
            color: #ff4655;
            font-size: 1.1em;
        }
        .logo-top {
            width: 60px;
            display: block;
            margin: 0 auto 10px;
        }
        @media print {
            .btn, a.btn, .overlay { display: none !important; }
            body { background: white; color: black; }
        }
    </style>
</head>
<body>

<!-- ANIMASI TRANSAKSI BERHASIL -->
<div class="overlay">
    <img src="logo_v.png" alt="Logo">
    <h1>✅ Transaksi Berhasil!</h1>
    <audio autoplay>
        <source src="https://assets.mixkit.co/sfx/preview/mixkit-achievement-bell-600.mp3" type="audio/mpeg">
    </audio>
</div>

<!-- STRUK PEMBELIAN -->
<div class="struk text-center">
    <img src="logo_v.png" alt="Logo Toko" class="logo-top">
    <h4 class="fw-bold mb-0" style="color:#ff4655;">🛒 STRUK PEMBELIAN</h4>
    <p class="mb-0">Toko Valto</p>
    <small class="text-danger"><?= htmlspecialchars($waktu) ?></small>

    <div class="mt-2">
        <strong>Kasir:</strong> <?= htmlspecialchars($_SESSION['nama_user'] ?? $_SESSION['username'] ?? 'Tidak diketahui') ?>
    </div>

    <div class="line"></div>
<div class="text-start mb-3">
    <div class="d-flex justify-content-between">
        <strong>Pelanggan</strong>
        <span>
            <?php
            // ambil nama pelanggan dari session
            $nama_pelanggan = $_SESSION['pelanggan_aktif'][$id_transaksi] ?? 'Umum';

            // kalo ternyata session kosong, ambil dari database
            if ($nama_pelanggan === 'Umum') {
                $query_pelanggan = mysqli_query($koneksi, "
                    SELECT tp.nama_pelanggan 
                    FROM transaksi_penjualan t
                    LEFT JOIN tb_pelanggan tp ON t.id_user = tp.id_pelanggan
                    WHERE t.id_transaksi = '$id_transaksi'
                    LIMIT 1
                ");
                if ($query_pelanggan && mysqli_num_rows($query_pelanggan) > 0) {
                    $nama_pelanggan = mysqli_fetch_assoc($query_pelanggan)['nama_pelanggan'];
                }
            }

            echo htmlspecialchars($nama_pelanggan);
            ?>
        </span>
    </div>
    <div class="d-flex justify-content-between">
        <strong>ID Transaksi</strong>
        <span><?= htmlspecialchars($id_transaksi) ?></span>
    </div>
</div>

    <?php foreach ($items as $item): ?>
        <div class="d-flex justify-content-between mb-1">
            <span><?= htmlspecialchars($item['nama_barang']) ?> (x<?= $item['jumlah'] ?>)</span>
            <span>Rp<?= number_format($item['total'], 0, ',', '.') ?></span>
        </div>
    <?php endforeach; ?>

    <div class="line"></div>
    <div class="d-flex justify-content-between total">
        <span>Total</span>
        <span>Rp<?= number_format($total_all, 0, ',', '.') ?></span>
    </div>

    <div class="line"></div>
    <p class="mt-3 text-center text-danger">🙏 Terima Kasih Telah Berbelanja 🙏</p>

    <button class="btn btn-danger w-100 mt-3" onclick="window.print()">🖨️ Cetak Struk</button>
    <a href="<?= $dashboard ?>" class="btn btn-secondary w-100 mt-2">⬅️ Kembali ke Dashboard</a>
</div>

</body>
</html>
