<?php session_start(); ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Menu Catering | 3 Serangkai Catering</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
  <h3 class="mb-4">🍽️ Menu Catering</h3>

  <div class="row">

    <?php
    // DATA MENU (bisa nanti dari database)
    $menus = [
      [
        'id' => 1,
        'nama' => 'Paket A',
        'harga' => 55000
      ],
      [
        'id' => 2,
        'nama' => 'Paket B',
        'harga' => 65000
      ],
      [
        'id' => 3,
        'nama' => 'Paket C',
        'harga' => 75000
      ]
    ];

    foreach ($menus as $menu) {
    ?>
    <div class="col-md-4 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <h5 class="card-title"><?= $menu['nama']; ?></h5>
          <p class="card-text">
            Harga: <strong>Rp <?= number_format($menu['harga']); ?></strong>
          </p>

          <a href="tambah_keranjang.php?id=<?= $menu['id']; ?>&nama=<?= urlencode($menu['nama']); ?>&harga=<?= $menu['harga']; ?>"
             class="btn btn-success btn-block">
            🛒 Tambah ke Keranjang
          </a>
        </div>
      </div>
    </div>
    <?php } ?>

  </div>

  <a href="keranjang.php" class="btn btn-primary mt-3">
    Lihat Keranjang
  </a>
</div>

</body>
</html>
