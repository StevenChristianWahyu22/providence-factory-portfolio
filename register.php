<?php
include 'config/database.php';

$message = "";
if(isset($_POST['register'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $cek_email = mysqli_query($conn, "SELECT email FROM users WHERE email = '$email'");

    if(mysqli_num_rows($cek_email) > 0) {
        $message = "Email sudah terdaftar! Silahkan gunakan email lain.";
    }else{
       $hashed_password = password_hash($password, PASSWORD_DEFAULT); 
       $query = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$hashed_password')";

       if(mysqli_query($conn, $query)) {
        echo "<script>alert('Pendaftaran Berhasil!!! Silahkan Login.'); window.location='login.php';</script>";
       }else{
        $message = "Gagal mendaftar: " . mysqli_error($conn);
       }
    }
} 
?>

<!DOCTYPE html>
<html lang = "id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun - Providence Factory</title>
    <link rel = "stylesheet" href = "style.css">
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
            width: 100%; 
            padding: 10px; 
            border: 1px solid #ddd; 
            border-radius: 4px; 
            box-sizing: border-box; 
        }
        .btn-auth {
            width: 100%;
            background: #e74c3c; 
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        .alert {
            background: #ffebee;
            color: #c62828;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
            border: 1px solid #ef9a9a;
        }
    </style>
</head>
<body>

        <header style="padding: 15px;">
            <h2 style="margin:0;">PROVIDENCE FACTORY</h2>
        </header>

        <div class= "auth-container">
        <h2 style="text-align: center;">Daftar Akun Baru</h2>
        
        <?php if($message != ""): ?>
            <div class="alert"><?= $message; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required placeholder="Contoh: Budi Racing">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required placeholder="email@contoh.com">
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Minimal 6 karakter">
            </div>

            <button type="submit" name="register" class="btn-auth">Daftar Sekarang</button>
        </form>

        <p style="text-align: center; margin-top: 15px;">
            Sudah punya akun? <a href="login.php">Login disini</a>
        </p>
        <p style="text-align: center;">
            <a href="index.php">&larr; Kembali ke Home</a>
        </p>
    </div>

</body>
</html>
    