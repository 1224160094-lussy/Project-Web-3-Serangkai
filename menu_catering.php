<?php
include 'koneksi.php';
$data = mysqli_query($koneksi, "SELECT * FROM menu_catering");

$gambarMenu = [
  'Nasi Ayam' => 'image/nasi_ayam.jpg',
  'Nasi Rendang' => 'image/nasi_rendang.jpg',
  'Nasi Ikan' => 'image/nasi_ikan.jpg'
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Menu Catering Marwah</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body style="background:#f2f2f2;">

<div class="container py-5">

  <!-- JUDUL -->
  <div class="text-center mb-4">
    <h2><b>MENU CATERING MARWAH</b></h2>
    <p class="text-muted">
      Melayani jasa layanan catering untuk berbagai acara pernikahan, syukuran,
      pesta, gathering, dan sebagainya.
    </p>
  </div>

  <!-- MENU -->
  <div class="row">
    <?php while ($row = mysqli_fetch_assoc($data)) { 
      $gambar = $gambarMenu[$row['nama_menu']] ?? 'img/default.jpg';
    ?>
      <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
          <img src="<?= $gambar ?>" class="card-img-top" style="height:200px; object-fit:cover;">
          <div class="card-body text-center">
            <h5 class="card-title"><?= $row['nama_menu'] ?></h5>
            <p class="card-text"><?= $row['deskripsi'] ?></p>
            <h6 class="text-success">Rp <?= number_format($row['harga']) ?></h6>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>

</div>

</body>
</html>
