<?php
session_start();

$id = $_GET['id'] ?? null;
if (!$id) {
    die("ID menu tidak ada");
}

if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

if (!isset($_SESSION['keranjang'][$id]) || !is_int($_SESSION['keranjang'][$id])) {
    $_SESSION['keranjang'][$id] = 1;
} else {
    $_SESSION['keranjang'][$id]++;
}


// ARAHKAN KE KERANJANG (PASTIKAN PATH BENAR)
header("Location: menu/keranjang.php");
exit;
