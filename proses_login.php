<?php
session_start();
include "koneksi.php";

$email = $_POST['email'];
$password = md5($_POST['password']);

$login = mysqli_query($koneksi,
  "SELECT * FROM users WHERE email='$email' AND password='$password'"
);

$data = mysqli_fetch_assoc($login);

if(mysqli_num_rows($login) > 0){
  $_SESSION['login'] = true;
  $_SESSION['id_user'] = $data['id_user'];
  $_SESSION['nama'] = $data['nama'];
  $_SESSION['role'] = $data['role'];

  header("location:dashboard.php");
}else{
  echo "<script>
    alert('Login gagal!');
    window.location='login.php';
  </script>";
}
