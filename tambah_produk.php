<?php
session_start();
include 'config/database.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $desc = $_POST['description'];
    $category_id = $_POST['category_id'];
    $bike_model_id = $_POST['bike_model_id'];

    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];
    
    $fotobaru = date('dmYHis').$foto;
    $path = "assets/img/".$fotobaru;

    if(move_uploaded_file($tmp, $path)) {
        $query = "INSERT INTO products (name, price, stock, description, category_id, bike_model_id, image) 
                  VALUES ('$name', '$price', '$stock', '$desc', '$category_id', '$bike_model_id', '$fotobaru')";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Produk Berhasil Ditambahkan!'); window.location='admin.php';</script>";
        } else {
            echo "Gagal Simpan Database: " . mysqli_error($conn);
        }
    } else {
        echo "Gagal Upload Gambar. Pastikan folder assets/img ada.";
    }
}

$kategori = mysqli_query($conn, "SELECT * FROM categories");
$motor = mysqli_query($conn, "SELECT * FROM bike_models");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk - Providence Factory</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-container { max-width: 600px; margin: 30px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select, .form-group textarea { 
            width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; 
        }
        .btn-save { background: #27ae60; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; width: 100%; }
        .btn-cancel { background: #7f8c8d; color: white; text-decoration: none; padding: 10px 20px; border-radius: 4px; display: block; text-align: center; margin-top: 10px; }
    </style>
</head>
<body>

    <header>
        <div class="header-content">
            <h2 style="margin:0;">TAMBAH PRODUK BARU</h2>
        </div>
    </header>

    <div class="form-container">
        <form action="" method="POST" enctype="multipart/form-data">
            
            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="name" required placeholder="Contoh: Knalpot Racing R25">
            </div>

            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="price" required placeholder="Contoh: 350000">
            </div>

            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stock" required value="10">
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="category_id" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php while($row = mysqli_fetch_assoc($kategori)) : ?>
                        <option value="<?= $row['id']; ?>"><?= $row['name']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Untuk Motor</label>
                <select name="bike_model_id" required>
                    <option value="">-- Pilih Model Motor --</option>
                    <?php while($row = mysqli_fetch_assoc($motor)) : ?>
                        <option value="<?= $row['id']; ?>"><?= $row['model_name']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Foto Produk</label>
                <input type="file" name="foto" required>
                <small style="color: #666;">Format: JPG, PNG, JPEG</small>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" rows="5" placeholder="Jelaskan detail produk..."></textarea>
            </div>

            <button type="submit" name="simpan" class="btn-save">Simpan Produk</button>
            <a href="admin.php" class="btn-cancel">Batal</a>

        </form>
    </div>

</body>
</html>