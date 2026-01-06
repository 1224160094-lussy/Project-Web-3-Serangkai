<?php
session_start();
include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

// sesuaikan jika password belum di-hash
$query = mysqli_query($koneksi, 
  "SELECT * FROM user 
   WHERE username='$username' AND password='$password'"
);

$data = mysqli_fetch_assoc($query);

if ($data) {
    $_SESSION['login_user'] = $data['username'];
    $_SESSION['nama'] = $data['nama_lengkap'];
    $_SESSION['status'] = $data['status'];

    header("location: dashboard.php");
} else {
    echo "<script>
          alert('Username atau Password salah!');
          document.location='login.php';
          </script>";
}
?>
