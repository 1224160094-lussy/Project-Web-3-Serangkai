<?php
include '../koneksi.php';

if (!isset($_GET['id'])) {
  header("Location: transaksi.php");
  exit;
}

$id = $_GET['id'];

$transaksi = mysqli_fetch_array(
  mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id_transaksi='$id'")
);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Detail Transaksi</title>
  <link rel="stylesheet" href="../dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <?php include 'sidebar.php'; ?>

  <div class="content-wrapper">
    <section class="content-header">
      <h1>Detail Transaksi</h1>
    </section>

    <section class="content">
      <div class="card">
        <div class="card-body">

          <table class="mb-3">
            <tr>
              <td><b>Pelanggan</b></td>
              <td>: <?= $transaksi['nama_pelanggan'] ?></td>
            </tr>
            <tr>
              <td><b>Tanggal</b></td>
              <td>: <?= $transaksi['tanggal'] ?></td>
            </tr>
            <tr>
              <td><b>Status</b></td>
              <td>: <?= $transaksi['status'] ?></td>
            </tr>
          </table>

          <table class="table table-bordered">
            <thead>
              <tr>
                <th>No</th>
                <th>Menu</th>
                <th>Harga</th>
                <th>Qty</th>
                <th>Subtotal</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              $q = mysqli_query(
                $koneksi,
                "SELECT * FROM transaksi_detail WHERE id_transaksi='$id'"
              );

              while($d = mysqli_fetch_array($q)){
              ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= $d['nama_menu'] ?></td>
                <td>Rp <?= number_format($d['harga']) ?></td>
                <td><?= $d['qty'] ?></td>
                <td>Rp <?= number_format($d['subtotal']) ?></td>
              </tr>
              <?php } ?>
            </tbody>
          </table>

          <a href="transaksi.php" class="btn btn-secondary mt-3">
            Kembali
          </a>

        </div>
      </div>
    </section>
  </div>

</div>
</body>
</html>
