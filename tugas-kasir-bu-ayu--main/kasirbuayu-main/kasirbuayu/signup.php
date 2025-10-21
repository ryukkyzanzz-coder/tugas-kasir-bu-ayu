<?php
include 'integrasidatabase.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nama     = mysqli_real_escape_string($koneksi, trim($_POST['nama_user'] ?? ''));
  $alamat   = mysqli_real_escape_string($koneksi, trim($_POST['alamat_user'] ?? ''));
  $password = mysqli_real_escape_string($koneksi, trim($_POST['password_user'] ?? ''));
  $no_hp    = mysqli_real_escape_string($koneksi, trim($_POST['no_hp_user'] ?? ''));
  $role     = mysqli_real_escape_string($koneksi, trim($_POST['role'] ?? ''));

  if (!empty($nama) && !empty($alamat) && !empty($password) && !empty($no_hp) && !empty($role)) {
    $SQL = "INSERT INTO `user` (`nama_user`, `alamat_user`, `password_user`, `no_hp_user`, `role`)
            VALUES ('$nama', '$alamat', '$password', '$no_hp', '$role')";
    if (mysqli_query($koneksi, $SQL)) {
      $success = "✅ Pendaftaran berhasil! <a href='login.php' class='alert-link'>Login di sini</a>";
    } else {
      $error = "❌ Terjadi kesalahan: " . mysqli_error($koneksi);
    }
  } else {
    $error = "⚠️ Semua field wajib diisi!";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>📝 Sign Up Pengguna</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&display=swap');

    body {
      background-color: #0d0d0d;
      color: white;
      font-family: 'Orbitron', 'Courier New', monospace;
    }

    h2 {
      color: #ff4655;
      text-shadow: 0 0 12px #ff4655;
      font-weight: 700;
    }

    .card {
      background-color: #1a1a1a;
      border: 2px solid #ff4655;
      border-radius: 15px;
      box-shadow: 0 0 20px rgba(255, 70, 85, 0.4);
      animation: fadeIn 0.7s ease-in-out;
    }

    .form-label {
      color: #fff;
    }

    .form-control, .form-select {
      background-color: #111;
      border: 1px solid #ff4655;
      color: white;
      border-radius: 10px;
      transition: all 0.2s ease-in-out;
    }

    .form-control:focus, .form-select:focus {
      background-color: #151515;
      box-shadow: 0 0 10px #ff4655;
      border-color: #ff4655;
      color: white;
    }

    .btn-success {
      background-color: #ff4655;
      border: none;
      border-radius: 10px;
      font-weight: bold;
      text-transform: uppercase;
      transition: 0.3s ease;
    }

    .btn-success:hover {
      background-color: #ff1f3d;
      box-shadow: 0 0 12px #ff4655;
    }

    a {
      color: #ff4655;
      text-decoration: none;
    }

    a:hover {
      text-shadow: 0 0 8px #ff4655;
    }

    .alert {
      border-radius: 10px;
      font-weight: bold;
      font-family: 'Orbitron';
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>

<body>
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card p-4">
          <h2 class="text-center mb-4">📝 Form Sign Up</h2>

          <?php if (!empty($success)): ?>
            <div class="alert alert-success text-center py-2"><?php echo $success; ?></div>
          <?php elseif (!empty($error)): ?>
            <div class="alert alert-danger text-center py-2"><?php echo $error; ?></div>
          <?php endif; ?>

          <form method="POST" novalidate>
            <div class="mb-3">
              <label class="form-label">Nama</label>
              <input type="text" class="form-control" name="nama_user" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Alamat</label>
              <input type="text" class="form-control" name="alamat_user" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" class="form-control" name="password_user" required>
            </div>

            <div class="mb-3">
              <label class="form-label">No HP</label>
              <input type="text" class="form-control" name="no_hp_user" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Role</label>
              <select class="form-select" name="role" required>
                <option value="" selected disabled>Pilih Role</option>
                <option value="admin">Admin</option>
                <option value="kasir">Kasir</option>
              </select>
            </div>

            <div class="d-grid">
              <button type="submit" class="btn btn-success py-2">Sign Up</button>
            </div>
          </form>

          <p class="mt-3 text-center">
            Sudah punya akun? <a href="login.php">Login di sini</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
