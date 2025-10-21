<?php
include 'integrasidatabase.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nama = $_POST['nama_user'] ?? '';
  $password = $_POST['password_user'] ?? '';

  if (!empty($nama) && !empty($password)) {
    $SQL = "SELECT * FROM user WHERE nama_user='$nama'";
    $result = mysqli_query($koneksi, $SQL);

    if ($result && mysqli_num_rows($result) > 0) {
      $data = mysqli_fetch_assoc($result);

      if ($password === $data['password_user']) {
        $_SESSION['id_user'] = $data['id_user'];   
        $_SESSION['nama_user'] = $data['nama_user'];
        $_SESSION['role'] = $data['role'];

        if ($data['role'] == 'admin') {
          header("Location: dashboardadmin.php");
        } else {
          header("Location: dashboardkasir.php");
        }
        exit();
      } else {
        $error = "⚠️ Password salah bre!";
      }
    } else {
      $error = "😕 Nama tidak ditemukan!";
    }
  } else {
    $error = "⚠️ Isi semua field dulu bre!";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>🧾 Login Pengguna</title>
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

    .form-control {
      background-color: #111;
      border: 1px solid #ff4655;
      color: white;
      border-radius: 10px;
      transition: all 0.2s ease-in-out;
    }

    .form-control:focus {
      background-color: #151515;
      box-shadow: 0 0 10px #ff4655;
      border-color: #ff4655;
      color: white;
    }

    .btn-primary {
      background-color: #ff4655;
      border: none;
      border-radius: 10px;
      font-weight: bold;
      text-transform: uppercase;
      transition: 0.3s ease;
    }

    .btn-primary:hover {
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
      <div class="col-md-5">
        <div class="card p-4">
          <h2 class="text-center mb-4">🔐 Login Pengguna</h2>

          <?php if (!empty($error)): ?>
            <div class="alert alert-danger text-center py-2"><?php echo $error; ?></div>
          <?php endif; ?>

          <?php if (isset($_GET['msg'])): ?>
            <?php if ($_GET['msg'] == "belum_login"): ?>
              <div class="alert alert-warning text-center">⚠️ Lu belum login, silakan login dulu bre!</div>
            <?php elseif ($_GET['msg'] == "logout"): ?>
              <div class="alert alert-success text-center">✅ Logout berhasil.</div>
            <?php endif; ?>
          <?php endif; ?>

          <form method="POST">
            <div class="mb-3">
              <label for="nama_user" class="form-label">Nama</label>
              <input type="text" class="form-control" id="nama_user" name="nama_user" required>
            </div>

            <div class="mb-3">
              <label for="password_user" class="form-label">Password</label>
              <input type="password" class="form-control" id="password_user" name="password_user" required>
            </div>

            <div class="d-grid">
              <button type="submit" class="btn btn-primary py-2">Login</button>
            </div>
          </form>

          <p class="mt-3 text-center">
            Belum punya akun? <a href="signup.php">Register di sini</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
