<?php
include "integrasidatabase.php";
session_start();

if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

// Tentukan dashboard berdasarkan role
if ($_SESSION['role'] == 'admin') {
    $dashboard = 'dashboardadmin.php';
} else if ($_SESSION['role'] == 'kasir') {
    $dashboard = 'dashboardkasir.php';
} else {
    $dashboard = 'login.php';
}

// Ambil daftar pelanggan
$data_pelanggan = mysqli_query($koneksi, "SELECT * FROM tb_pelanggan ORDER BY nama_pelanggan ASC");

// Hapus item dari transaksi
if (isset($_GET['delete'])) {
    $id_hapus = intval($_GET['delete']);
    $ambil_data = mysqli_query($koneksi, "SELECT nama_barang, jumlah FROM transaksi_penjualan WHERE id = $id_hapus");
    $data = mysqli_fetch_assoc($ambil_data);

    if ($data) {
        $nama_barang = $data['nama_barang'];
        $jumlah_hapus = $data['jumlah'];
        mysqli_query($koneksi, "UPDATE produk SET stok = stok + $jumlah_hapus WHERE nama_produk = '$nama_barang'");
        mysqli_query($koneksi, "DELETE FROM transaksi_penjualan WHERE id = $id_hapus");
    }

    header("Location: transaksipenjualan.php");
    exit();
}

// Generate ID transaksi baru jika belum ada
if (!isset($_SESSION['id_transaksi'])) {
    $_SESSION['id_transaksi'] = date('YmdHis');
}
$id_transaksi = $_SESSION['id_transaksi'];

// Ambil data produk
$data_produk = mysqli_query($koneksi, "SELECT * FROM produk WHERE stok > 0 ORDER BY nama_produk ASC");

// Simpan data transaksi
if (isset($_POST['simpan'])) {
    $nama_produk = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $jumlah_produk = intval($_POST['jumlah']);
    $id_user = $_SESSION['id_user'];
    $id_pelanggan = intval($_POST['id_pelanggan']); // cuma buat tampilan
    $nama_pelanggan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nama_pelanggan FROM tb_pelanggan WHERE id_pelanggan = $id_pelanggan"))['nama_pelanggan'] ?? 'Umum';

    if ($jumlah_produk <= 0) {
        $pesan = "<div class='alert alert-danger text-center mt-2'>❌ Jumlah harus lebih dari 0.</div>";
    } else {
        $stok_query = mysqli_query($koneksi, "SELECT produk_id, stok, harga FROM produk WHERE nama_produk = '$nama_produk'");
        $stok_data = mysqli_fetch_assoc($stok_query);

        if ($stok_data) {
            $produk_id = $stok_data['produk_id'];
            $stok_tersedia = $stok_data['stok'];
            $harga_produk = $stok_data['harga'];

            if ($stok_tersedia < $jumlah_produk) {
                $pesan = "<div class='alert alert-warning text-center mt-2'>⚠️ Stok tidak cukup. Tersisa: $stok_tersedia</div>";
            } else {
                // 💡 Simpan nama pelanggan di kolom nama_barang (sementara) atau biarkan kosong — tanpa ubah struktur DB
                $query = "INSERT INTO transaksi_penjualan (id_transaksi, nama_barang, jumlah, harga, id_user)
                          VALUES ('$id_transaksi', '$nama_produk', $jumlah_produk, $harga_produk, '$id_user')";

                if (mysqli_query($koneksi, $query)) {
                    mysqli_query($koneksi, "UPDATE produk SET stok = stok - $jumlah_produk WHERE produk_id = '$produk_id'");

                    $insert_keluar = "INSERT INTO barang_keluar (produk_id, jumlah, keterangan, tanggal_keluar) 
                                      VALUES ('$produk_id', '$jumlah_produk', 'Penjualan (ID: $id_transaksi)', NOW())";
                    mysqli_query($koneksi, $insert_keluar);

                    // Simpan nama pelanggan ke session transaksi (biar tampil di tabel)
                    $_SESSION['pelanggan_aktif'][$id_transaksi] = $nama_pelanggan;

                    $pesan = "<div class='alert alert-success text-center mt-2'>✅ Pesanan berhasil disimpan untuk <strong>$nama_pelanggan</strong>!</div>";
                } else {
                    $pesan = "<div class='alert alert-danger text-center mt-2'>❌ Gagal menyimpan transaksi!</div>";
                }
            }
        }
    }
}

// Ambil data transaksi aktif
$data_transaksi = mysqli_query($koneksi, "
    SELECT * FROM transaksi_penjualan
    WHERE id_transaksi = '$id_transaksi'
");

$total_harga = 0;
while ($r = mysqli_fetch_assoc($data_transaksi)) {
    $total_harga += $r['jumlah'] * $r['harga'];
}
mysqli_data_seek($data_transaksi, 0);
?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Transaksi Penjualan | Valorant Style</title>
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

    .form-control, .form-select {
      background-color: #1a1a1a !important;
      color: #ffffff !important;
      border: 1px solid #ff4655 !important;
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
      border: 1px solid #ff4655;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .text-total {
      color: #ff4655;
      font-weight: 600;
      font-size: 1.2rem;
      text-shadow: 0 0 10px #ff4655;
    }
  </style>
</head>

<body>
  <div class="container py-5">
    <div class="text-center mb-4">
      <h2 class="valorant-title">🧾 Transaksi Penjualan</h2>
    </div>

    <?php if (isset($pesan)) echo $pesan; ?>

    <div class="card mb-4 p-4">
      <form method="post">
        <div class="row g-3 align-items-end">
          <div class="col-md-4">
            <label class="form-label">Nama Produk</label>
            <select name="nama_produk" class="form-select" required>
              <option value="" disabled selected>-- Pilih Produk --</option>
              <?php 
              mysqli_data_seek($data_produk, 0);
              while ($produk = mysqli_fetch_assoc($data_produk)) : ?>
                <option value="<?= htmlspecialchars($produk['nama_produk']) ?>">
                  <?= htmlspecialchars($produk['nama_produk']) ?> (Stok: <?= $produk['stok'] ?>)
                </option>
              <?php endwhile; ?>
            </select>
          </div>

          <div class="col-md-2">
            <label class="form-label">Jumlah</label>
            <input type="number" name="jumlah" class="form-control" min="1" placeholder="0" required>
          </div>

          <div class="col-md-3">
            <label class="form-label">Pelanggan</label>
            <select name="id_pelanggan" class="form-select" required>
              <option value="" disabled selected>-- Pilih Pelanggan --</option>
              <?php 
              mysqli_data_seek($data_pelanggan, 0);
              while ($pelanggan = mysqli_fetch_assoc($data_pelanggan)) : ?>
                <option value="<?= $pelanggan['id_pelanggan'] ?>">
                  <?= htmlspecialchars($pelanggan['nama_pelanggan']) ?>
                </option>
              <?php endwhile; ?>
            </select>
          </div>

          <div class="col-md-3 text-center">
            <button type="submit" name="simpan" class="btn btn-neon w-100">📝 Simpan Pesanan</button>
          </div>
        </div>
      </form>
    </div>

    <div class="card p-4">
      <h4 class="valorant-title text-center mb-3">📜 Daftar Pesanan</h4>

      <table class="table table-dark-custom table-bordered text-center align-middle">
        <thead>
          <tr>
            <th>No</th>
            <th>Pelanggan</th>
            <th>Nama Produk</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Subtotal</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          mysqli_data_seek($data_transaksi, 0);
          while ($row = mysqli_fetch_assoc($data_transaksi)) {
    $subtotal = $row['jumlah'] * $row['harga'];
    $nama_pelanggan = $_SESSION['pelanggan_aktif'][$id_transaksi] ?? 'Tidak dipilih';

    echo "
    <tr>
      <td>$no</td>
      <td>$nama_pelanggan</td>
      <td>{$row['nama_barang']}</td>
      <td>{$row['jumlah']}</td>
      <td>Rp" . number_format($row['harga'], 0, ',', '.') . "</td>
      <td>Rp" . number_format($subtotal, 0, ',', '.') . "</td>
      <td>
        <a href='?delete={$row['id']}' class='btn btn-neon btn-sm' onclick='return confirm(\"Hapus item?\")'>Hapus</a>
      </td>
    </tr>";
    $no++;
}

          ?>
        </tbody>
      </table>

      <div class="text-end mt-3">
        <h5 class="text-total">Total: Rp<?= number_format($total_harga, 0, ',', '.') ?></h5>
      </div>

      <div class="d-flex justify-content-between mt-4">
        <a href="<?= $dashboard ?>" class="btn btn-neon">🔙 Kembali</a>
        <form action="selesaitransaksi.php" method="post" class="d-inline">
          <input type="hidden" name="id_transaksi" value="<?= $id_transaksi ?>">
          <button type="submit" class="btn btn-neon">🖨️ Cetak Struk</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
