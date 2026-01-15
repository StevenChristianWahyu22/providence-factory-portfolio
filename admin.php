<?php
session_start();
include 'config/database.php';
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
if ($_SESSION['role'] != 'admin') {
    echo "<h1>Anda bukan Admin!</h1>";
    echo "<a href='index.php'>Kembali ke Home</a>";
    exit;
}

$query = "SELECT products.*, bike_models.model_name, categories.name as category_name 
          FROM products 
          JOIN bike_models ON products.bike_model_id = bike_models.id
          JOIN categories ON products.category_id = categories.id
          ORDER BY products.id DESC"; 
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Providence Factory</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-container { max-width: 1200px; margin: 30px auto; padding: 20px; }
        .table-admin { width: 100%; border-collapse: collapse; margin-top: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .table-admin th, .table-admin td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        .table-admin th { background-color: #333; color: white; }
        .table-admin tr:nth-child(even) { background-color: #f2f2f2; }
        .btn-add { background: #27ae60; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; font-weight: bold; }
        .btn-edit { background: #f39c12; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 14px; }
        .btn-delete { background: #c0392b; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 14px; }
        .thumbnail { width: 60px; height: 60px; object-fit: cover; border-radius: 4px; }
    </style>
</head>
<body>

    <header>
        <div class="header-content" style="display: flex; justify-content: space-between; align-items: center;">
            <h2 style="margin:0;">ADMIN DASHBOARD</h2>
            <div>
                <span style="margin-right: 15px;">Halo, Admin <strong><?= $_SESSION['username']; ?></strong></span>
                <a href="index.php" style="color: #ccc; text-decoration: none; margin-right: 15px;">Lihat Website</a>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </header>

    <div class="admin-container">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h2>Daftar Produk</h2>
            <a href="tambah_produk.php" class="btn-add">+ Tambah Produk Baru</a>
        </div>

        <table class="table-admin">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Nama Produk</th>
                    <th>Motor</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; ?>
                <?php while($row = mysqli_fetch_assoc($result)) : ?>
                <tr>
                    <td><?= $i; ?></td>
                    <td>
                        <img src="assets/img/<?= $row['image']; ?>" class="thumbnail" 
                             onerror="this.src='https://via.placeholder.com/60'">
                    </td>
                    <td><?= $row['name']; ?></td>
                    <td><?= $row['model_name']; ?></td>
                    <td><?= $row['category_name']; ?></td>
                    <td>Rp <?= number_format($row['price']); ?></td>
                    <td><?= $row['stock']; ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id']; ?>" class="btn-edit">Edit</a>
                        <a href="hapus.php?id=<?= $row['id']; ?>" class="btn-delete" onclick="return confirm('Yakin mau hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php $i++; ?>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</body>
</html>