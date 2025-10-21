<?php 
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "kasir";
$koneksi = mysqli_connect($host, $user, $pass, $dbname);

// if (!$koneksi) {
//     die("Koneksi Database Gagal: " . mysqli_connect_error());
// } else {
//     echo "Koneksi Database Berhasil!";
// }