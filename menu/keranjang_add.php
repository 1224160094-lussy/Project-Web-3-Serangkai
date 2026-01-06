<?php
session_start();

$id = $_GET['id'];

if (!is_numeric($id)) {
    die("ID tidak valid");
}

if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

$_SESSION['keranjang'][$id] = ($_SESSION['keranjang'][$id] ?? 0) + 1;

header("Location: keranjang.php");
