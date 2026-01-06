<?php
include 'koneksi.php';

$id = $_GET['id'];
$menu = mysqli_query($koneksi, "SELECT * FROM menu_catering WHERE id_menu='$id'");
$data = mysqli_fetch_assoc($menu);
?>

<!doctype html>
<html>
<head>
  <title>Pesan Menu</title>
</head>
<body>

<h3>Menu Dipilih</h3>
<p>Nama Menu: <?= $data['nama_menu']; ?></p>
<p>Harga: Rp <?= number_format($data['harga'],0,',','.'); ?></p>

<a href="menu_catering.php">← Kembali</a>

</body>
</html>
