<?php
session_start();
if (!isset($_SESSION['login_user'])) {
    header("location: login.php");
}
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>3 Serangkai Catering</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
  <link rel="stylesheet" href="fontawesome/css/all.min.css">

  <style>
    body {
      background-color: #f4f4f4;
    }
    .topbar {
      background: #4CAF50;
      padding: 10px 0;
      color: white;
    }
    .navbar-custom {
      background: #5cb85c;
    }
    .hero {
    background: #e9ecef;
    padding: 120px 0;   /* ← INI YANG DIPERPANJANG */
    min-height: 500px;  /* ← BIAR LEBIH TINGGI */
    text-align: center;
    } 
    .circle-icon {
      width: 90px;
      height: 90px;
      border-radius: 50%;
      background: #5cb85c;
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: auto;
      font-size: 30px;
    }
  </style>
</head>

<body>

<!-- TOP BAR -->
<div class="topbar">
  <div class="container d-flex justify-content-between">
    <div>Ikuti kami di</div>
    <div>
      <i class="fas fa-phone"></i> Hubungi Kami
      &nbsp;&nbsp;
      <i class="fas fa-question-circle"></i> Bantuan
    </div>
  </div>
</div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-custom navbar-dark">
  <div class="container">
    <a class="navbar-brand font-weight-bold" href="#">3 Serangkai Catering</a>

    <form class="form-inline mx-auto w-50">
      <input class="form-control w-100" type="search" placeholder="Cari menu di sini...">
    </form>

    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" href="login.php"><i class="fas fa-sign-in-alt"></i> Masuk</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="register.php"><i class="fas fa-user-plus"></i> Daftar</a>
      </li>
      <li class="nav-item">
        <a href="tambah_keranjang.php?id=1&nama=Paket A&harga=55000"
        class="btn btn-success btn-sm">
        Tambah Keranjang
        </a>
      </li>

    </ul>
  </div>
</nav>

<!-- MENU NAV -->
<div class="bg-white border-bottom">
  <div class="container">
    <ul class="nav py-2">
      <li class="nav-item">
  <a class="nav-link text-success" href="dashboard.php">Beranda</a>
</li>

<li class="nav-item">
  <a class="nav-link" href="menu_catering.php">Menu Catering</a>
</li>

<li class="nav-item">
  <a class="nav-link" href="daftar_harga.php">Daftar Harga</a>
</li>

<li class="nav-item">
  <a class="nav-link" href="testimoni.php">Testimoni</a>
</li>

<li class="nav-item">
  <a class="nav-link" href="tentang_kami.php">Tentang Kami</a>
</li>


    </ul>
  </div>
</div>

<!-- HERO -->
<section class="hero">
  <div class="container">
    <div class="row mb-4">
      <div class="col-md-3">
        <div class="circle-icon"><i class="fas fa-gem"></i></div>
        <p class="mt-2 font-weight-bold">Highly Recommended</p>
      </div>
      <div class="col-md-3">
        <div class="circle-icon"><i class="fas fa-headset"></i></div>
        <p class="mt-2 font-weight-bold">Great Support</p>
      </div>
      <div class="col-md-3">
        <div class="circle-icon"><i class="fas fa-comments"></i></div>
        <p class="mt-2 font-weight-bold">Positive Reviews</p>
      </div>
      <div class="col-md-3">
        <div class="circle-icon"><i class="fas fa-credit-card"></i></div>
        <p class="mt-2 font-weight-bold">Secure Payment</p>
      </div>
    </div>

    <h2 class="font-weight-bold">3 SERANGKAI CATERING</h2>
    <p>HOMEMADE CATERING</p>
  </div>
</section>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center p-3">
  <small>
    © 2025 - 3 Serangkai Catering  
    <br>
    Designed by Lussy Rahmawati
  </small>
</footer>

</body>
</html>
