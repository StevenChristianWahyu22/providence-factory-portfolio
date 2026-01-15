<?php
session_start();
include 'config/database.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM products WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

$kategori = mysqli_query($conn, "SELECT * FROM categories");
$motor = mysqli_query($conn, "SELECT * FROM bike_models");

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $desc = $_POST['description'];
    $category_id = $_POST['category_id'];
    $bike_model_id = $_POST['bike_model_id'];
    $fotoLama = $_POST['fotoLama']; 

    if ($_FILES['foto']['error'] === 4) {
        $fotoBaru = $fotoLama;
    } else {
        $foto = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];
        $fotoBaru = date('dmYHis').$foto;
        
        move_uploaded_file($tmp, "assets/img/".$fotoBaru);
        
        if (file_exists("assets/img/$fotoLama")) {
            unlink("assets/img/$fotoLama");
        }
    }

    $queryUpdate = "UPDATE products SET 
                    name = '$name',
                    price = '$price',
                    stock = '$stock',
                    description = '$desc',
                    category_id = '$category_id',
                    bike_model_id = '$bike_model_id',
                    image = '$fotoBaru'
                    WHERE id = '$id'";

    if (mysqli_query($conn, $queryUpdate)) {
        echo "<script>alert('Data Berhasil Diupdate!'); window.location='admin.php';</script>";
    } else {
        echo "Gagal Update: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk - Providence Factory</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-container { max-width: 600px; margin: 30px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .btn-save { background: #f39c12; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; width: 100%; }
        .btn-cancel { background: #7f8c8d; color: white; text-decoration: none; padding: 10px 20px; border-radius: 4px; display: block; text-align: center; margin-top: 10px; }
        .img-preview { margin-top: 10px; width: 100px; border-radius: 4px; border: 1px solid #ddd; }
    </style>
</head>
<body>

    <header>
        <div class="header-content">
            <h2 style="margin:0;">EDIT PRODUK</h2>
        </div>
    </header>

    <div class="form-container">
        <form action="" method="POST" enctype="multipart/form-data">
            
            <input type="hidden" name="fotoLama" value="<?= $data['image']; ?>">

            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="name" required value="<?= $data['name']; ?>">
            </div>

            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="price" required value="<?= $data['price']; ?>">
            </div>

            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stock" required value="<?= $data['stock']; ?>">
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="category_id" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php while($cat = mysqli_fetch_assoc($kategori)) : ?>
                        <option value="<?= $cat['id']; ?>" <?= ($cat['id'] == $data['category_id']) ? 'selected' : ''; ?>>
                            <?= $cat['name']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Untuk Motor</label>
                <select name="bike_model_id" required>
                    <option value="">-- Pilih Model Motor --</option>
                    <?php while($mot = mysqli_fetch_assoc($motor)) : ?>
                        <option value="<?= $mot['id']; ?>" <?= ($mot['id'] == $data['bike_model_id']) ? 'selected' : ''; ?>>
                            <?= $mot['model_name']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Foto Produk (Biarkan kosong jika tidak diganti)</label>
                <img src="assets/img/<?= $data['image']; ?>" class="img-preview">
                <br><br>
                <input type="file" name="foto">
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" rows="5"><?= $data['description']; ?></textarea>
            </div>

            <button type="submit" name="update" class="btn-save">Update Data</button>
            <a href="admin.php" class="btn-cancel">Batal</a>

        </form>
    </div>

</body>
</html>