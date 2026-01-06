<?php
include '../koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Transaksi | Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- ADMINLTE -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <?php include 'sidebar.php'; ?>

  <!-- CONTENT -->
  <div class="content-wrapper">
    <section class="content-header">
      <h1>Data Transaksi</h1>
    </section>

    <section class="content">
      <div class="card">
        <div class="card-body">

          <table class="table table-bordered">
            <thead>
              <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>

              <?php
              $no = 1;
              $q = mysqli_query($conn,"SELECT * FROM transaksi");
              while($d = mysqli_fetch_array($q)){
              ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= $d['tanggal'] ?></td>
                <td><?= $d['nama_pelanggan'] ?></td>
                <td>Rp <?= number_format($d['total']) ?></td>
                <td>
                  <span class="badge badge-info"><?= $d['status'] ?></span>
                </td>
                <td>
                  <a href="transaksi_detail.php?id=<?= $d['id_transaksi'] ?>" class="btn btn-sm btn-primary">
                    Detail
                  </a>
                </td>
              </tr>
              <?php } ?>

            </tbody>
          </table>

        </div>
      </div>
    </section>
  </div>

</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
