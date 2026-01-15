<?php
include 'config/database.php';

$id = $_GET['id'];

$query = "SELECT products.*, bike_models.model_name 
          FROM products 
          JOIN bike_models ON products.bike_model_id = bike_models.id
          WHERE products.id = '$id'";

$result = mysqli_query($conn, $query);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    echo "<h1>Produk tidak ditemukan!</h1>";
    echo "<a href='index.php'>Kembali ke Katalog</a>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $product['name']; ?> - Providence Factory</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <div class="header-content">
            <h1>PROVIDENCE FACTORY</h1>
        </div>
    </header>

    <div class="container">
        <a href="index.php" class="back-link">&larr; Kembali ke Katalog</a>

        <div class="detail-wrapper">
            <div class="detail-img">
                <img src="assets/img/<?= $product['image']; ?>" alt="<?= $product['name']; ?>">
            </div>

            <div class="detail-info">
                <span class="badge"><?= $product['model_name']; ?></span>
                
                <h1 class="title-product"><?= $product['name']; ?></h1>
                <p class="price-big">Rp <?= number_format($product['price'], 0, ',', '.'); ?></p>
                
                <hr>
                
                <div class="description">
                    <h3>Deskripsi Produk:</h3>
                    <p><?= nl2br($product['description']); ?></p>
                </div>
                
                <div class="stock-info">
                    <strong>Stok Tersedia:</strong> <?= $product['stock']; ?> pcs
                </div>

                <div class="action-area">
                    <button class="btn-tokped" onclick="window.open('https://www.tokopedia.com/pfactory-1', '_blank')">
                        Beli via Tokopedia
                    </button>
                    <button class="btn-cart" onclick="alert('Fitur Keranjang akan segera hadir!')">
                        + Keranjang
                    </button>
                </div>
            </div>
        </div>
    </div>

</body>
</html>