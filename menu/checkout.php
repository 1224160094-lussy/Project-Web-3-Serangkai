<?php
session_start();
include '../koneksi.php';


// wajib login
if (!isset($_SESSION['user_id'])) {
  die("Harus login dulu");
}

$user_id = $_SESSION['user_id'];
$total = 0;

// hitung total dari keranjang
foreach ($_SESSION['keranjang'] as $menu_id => $qty) {
  $q = mysqli_query($koneksi, "SELECT harga FROM menu_catering WHERE id=$menu_id");
  $row = mysqli_fetch_assoc($q);
  $total += $row['harga'] * $qty;
}

// SIMPAN KE TABEL TRANSAKSI
mysqli_query($koneksi, "
  INSERT INTO transaksi (user_id, tanggal, total, status)
  VALUES ($user_id, NOW(), $total, 'pending')
");

// bersihkan keranjang
unset($_SESSION['keranjang']);

echo "<h3>Transaksi berhasil</h3>";
echo "Total: Rp " . number_format($total);
