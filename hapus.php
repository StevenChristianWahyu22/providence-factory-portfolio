<?php
session_start();
include 'config/database.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT image FROM products WHERE id = '$id'");
$row = mysqli_fetch_assoc($result);
$gambarLama = $row['image'];

if (file_exists("assets/img/$gambarLama")) {
    unlink("assets/img/$gambarLama");
}

mysqli_query($conn, "DELETE FROM products WHERE id = '$id'");

echo "<script>alert('Produk berhasil dihapus!'); window.location='admin.php';</script>";
?>