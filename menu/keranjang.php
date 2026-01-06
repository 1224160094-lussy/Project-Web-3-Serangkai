<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['keranjang']) || empty($_SESSION['keranjang'])) {
    echo "Keranjang kosong";
    exit;
}
?>

<h3>Keranjang</h3>

<table border="1" cellpadding="10">
<tr>
  <th>Menu</th>
  <th>Harga</th>
  <th>Qty</th>
  <th>Subtotal</th>
</tr>

<?php
$total = 0;
foreach ($_SESSION['keranjang'] as $id => $qty) {
    $q = mysqli_query($koneksi, "SELECT * FROM menu_catering WHERE id='$id'");
    $row = mysqli_fetch_assoc($q);

    $subtotal = $row['harga'] * $qty;
    $total += $subtotal;
?>
<tr>
  <td><?= $row['nama_menu'] ?></td>
  <td>Rp <?= number_format($row['harga']) ?></td>
  <td><?= $qty ?></td>
  <td>Rp <?= number_format($subtotal) ?></td>
</tr>
<?php } ?>

<tr>
  <td colspan="3"><b>Total</b></td>
  <td><b>Rp <?= number_format($total) ?></b></td>
</tr>
</table>

<br>
<a href="../checkout.php">Checkout</a>
