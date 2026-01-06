<?php
include "koneksi.php";

$nama     = $_POST['nama_lengkap'];
$username = $_POST['username'];
$password = $_POST['password'];
$status   = 'customer'; // otomatis customer

// cek username
$cek = mysqli_query($koneksi,
  "SELECT * FROM user WHERE username='$username'"
);

if (mysqli_num_rows($cek) > 0) {
    echo "<script>
          alert('Username sudah terdaftar!');
          window.location='register.php';
          </script>";
} else {
    mysqli_query($koneksi,
      "INSERT INTO user (nama_lengkap, username, password, status)
       VALUES ('$nama','$username','$password','$status')"
    );

    echo "<script>
          alert('Pendaftaran berhasil, silakan login');
          window.location='login.php';
          </script>";
}
?>
