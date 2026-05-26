<?php
session_start();
require_once 'config/db.php';

if(isset($_SESSION['user_id'])){
    header("Location: dashboard.php");
    exit;
}

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);

    $user = $stmt->fetch();

    if($user && password_verify($password, $user['password'])){

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];

        // CEK ROLE
        if($user['role'] == 'admin'){
            header("Location: admin.php");
        } else {
            header("Location: dashboard.php");
        }

        exit;

    } else {
        $error = "Email atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Barang Hilang</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Segoe UI', sans-serif;
            background:linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
        }

        .login-box{
            background:white;
            padding:40px;
            border-radius:15px;
            box-shadow:0 20px 60px rgba(0,0,0,0.3);
            width:100%;
            max-width:400px;
        }

        .login-box h2{
            text-align:center;
            color:#333;
            margin-bottom:10px;
        }

        .login-box p.subtitle{
            text-align:center;
            color:#888;
            margin-bottom:30px;
            font-size:14px;
        }

        .form-group{
            margin-bottom:20px;
        }

        .form-group label{
            display:block;
            margin-bottom:8px;
            color:#555;
            font-weight:600;
            font-size:14px;
        }

        .form-group input{
            width:100%;
            padding:12px 15px;
            border:2px solid #eee;
            border-radius:8px;
            font-size:15px;
        }

        .form-group input:focus{
            border-color:#667eea;
            outline:none;
        }

        .btn-login{
            width:100%;
            padding:13px;
            background:linear-gradient(135deg, #667eea, #764ba2);
            color:white;
            border:none;
            border-radius:8px;
            font-size:16px;
            font-weight:600;
            cursor:pointer;
        }

        .btn-login:hover{
            opacity:0.9;
        }

        .error{
            background:#ffe0e0;
            color:#c0392b;
            padding:10px 15px;
            border-radius:8px;
            margin-bottom:20px;
            font-size:14px;
            text-align:center;
        }

        .register-link{
            text-align:center;
            margin-top:20px;
            font-size:14px;
            color:#888;
        }

        .register-link a{
            color:#667eea;
            text-decoration:none;
            font-weight:600;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h2>🎒 Barang Hilang</h2>
    <p class="subtitle">
        Sistem Informasi Barang Hilang & Temuan
    </p>

    <?php if($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">

        <div class="form-group">
            <label>Email</label>
            <input type="email"
                   name="email"
                   placeholder="Masukkan email..."
                   required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password"
                   name="password"
                   placeholder="Masukkan password..."
                   required>
        </div>

        <button type="submit" class="btn-login">
            Masuk
        </button>

    </form>

    <div class="register-link">
        Belum punya akun?
        <a href="register.php">Daftar di sini</a>
    </div>

</div>

</body>
</html>