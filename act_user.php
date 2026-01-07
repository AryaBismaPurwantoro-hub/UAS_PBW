<?php 
// Mengaktifkan session php
session_start();

// Menghubungkan dengan koneksi
include 'koneksi.php';

// Menangkap data yang dikirim dari form
$username = $_POST['username'];
$password = $_POST['password'];

// Menyeleksi data admin dengan username dan password yang sesuai
// Catatan: Sebaiknya gunakan password_verify jika password di-hash
$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");

// Menghitung jumlah data yang ditemukan
$cek = mysqli_num_rows($query);

if($cek > 0){
    $_SESSION['username'] = $username;
    $_SESSION['status'] = "login";
    header("location:index.php"); // Jika berhasil, ke halaman utama
} else {
    header("location:login.php?pesan=gagal"); // Jika gagal, balik ke login
}
?>