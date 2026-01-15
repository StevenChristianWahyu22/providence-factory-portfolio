<?php
session_start(); 
include 'config/database.php';

$query = "SELECT products.*, bike_models.model_name 
          FROM products 
          JOIN bike_models ON products.bike_model_id = bike_models.id
          ORDER BY products.id ASC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang = "id">
<head>
    <meta charset = "UTF-8">
    <meta name= "viewport" content= "width=device-width, initial-scale=1.0">
    <title>Providence Factory - Racing Parts</title>
    <link rel = "stylesheet" href="style.css">
</head>
<body>
<header>
        <div class="header-content">
            <h1>PROVIDENCE FACTORY</h1>
            <p>High Performance Parts for R25, CBR250RR & ZX-25R</p>
        </div>

        <div class="user-nav" style="margin-top: 15px;">
            <?php if(isset($_SESSION['login']) && $_SESSION['login'] == true) : ?>
                
                <?php if($_SESSION['role'] == 'admin') : ?>
                    <a href="admin.php" style="color: #f39c12; font-weight: bold; margin-right: 15px; text-decoration: none;">
                        [ Dashboard Admin ]
                    </a>
                <?php endif; ?>

                <span style="color: #ccc; margin-right: 15px;">
                    Halo, <strong><?= $_SESSION['username']; ?></strong>!
                </span>
                <a href="logout.php" class="btn-logout">Logout</a>
            
            <?php else : ?>
                
                <a href="login.php" class="btn-login">Login</a>
                <a href="register.php" class="btn-register">Daftar</a>

            <?php endif; ?>
        </div>
    </header>

    <div class ="product-grid">
        <?php while($row = mysqli_fetch_assoc($result)) : ?>
            <div class = "product-card">
                <div class = "img-box">
                <img src="assets/img/<?= $row['image']; ?>" alt="<?= $row['name']; ?>">
                    </div>
                    
                    <div class="info">
                        <span class="badge"><?= $row['model_name']; ?></span>
                        
                        <h3><?= $row['name']; ?></h3>
                        <p class="price">Rp <?= number_format($row['price'], 0, ',', '.'); ?></p>
                        
                        <a href="detail.php?id=<?= $row['id']; ?>" class="btn-beli">Lihat Detail</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

</body>
</html>
