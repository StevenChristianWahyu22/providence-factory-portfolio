<?php
session_start(); 
include 'config/database.php';

$message = "";

if (isset($_POST['login'])) {
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {
            
            $_SESSION['login'] = true;
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role']; 

            if($row['role'] == 'admin'){
                header("Location: admin.php"); 
            } else {
                header("Location: index.php");
            }
            exit;
        }
    }

    $message = "Email atau Password salah!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Providence Factory</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .auth-container {
            width: 100%;
            max-width: 400px;
            margin: 80px auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input { 
            width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; 
        }
        .btn-auth {
            width: 100%; background: #333; 
            color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px;
        }
        .alert {
            background: #ffebee; color: #c62828; padding: 10px; margin-bottom: 15px; border-radius: 4px; border: 1px solid #ef9a9a;
        }
    </style>
</head>
<body>

    <header style="padding: 15px;">
        <h2 style="margin:0;">PROVIDENCE FACTORY</h2>
    </header>

    <div class="auth-container">
        <h2 style="text-align: center;">Masuk ke Akun</h2>
        
        <?php if($message != ""): ?>
            <div class="alert"><?= $message; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required placeholder="email@contoh.com">
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Password kamu">
            </div>

            <button type="submit" name="login" class="btn-auth">Login</button>
        </form>

        <p style="text-align: center; margin-top: 15px;">
            Belum punya akun? <a href="register.php">Daftar disini</a>
        </p>
        <p style="text-align: center;">
            <a href="index.php">&larr; Kembali ke Home</a>
        </p>
    </div>

</body>
</html>