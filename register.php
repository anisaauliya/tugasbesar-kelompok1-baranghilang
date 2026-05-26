<?php
session_start();
require_once 'config/db.php';

if(isset($_SESSION['user_id'])){
    header("Location: dashboard.php");
    exit;
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if(!empty($nama) && !empty($email) && !empty($password) && !empty($role)){

        // cek email
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if($stmt->fetch()){
            $error = "Email sudah terdaftar!";
        } else {

            // enkripsi password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // simpan user
            $stmt = $pdo->prepare("INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)");

            if($stmt->execute([$nama, $email, $hashed_password, $role])){
                $success = "Pendaftaran berhasil! Silakan login.";
            } else {
                $error = "Gagal mendaftar!";
            }
        }

    } else {
        $error = "Semua kolom wajib diisi!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Sistem Barang Hilang</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
        }

        .register-box{
            background:white;
            padding:40px;
            border-radius:15px;
            box-shadow:0 20px 60px rgba(0,0,0,0.3);
            width:100%;
            max-width:400px;
        }

        .register-box h2{
            text-align:center;
            color:#333;
            margin-bottom:10px;
        }

        .subtitle{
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

        .form-group input,
        .form-group select{
            width:100%;
            padding:12px 15px;
            border:2px solid #eee;
            border-radius:8px;
            font-size:15px;
        }

        .form-group input:focus,
        .form-group select:focus{
            border-color:#667eea;
            outline:none;
        }

        .btn-register{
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

        .btn-register:hover{
            opacity:0.9;
        }

        .error{
            background:#ffe0e0;
            color:#c0392b;
            padding:10px 15px;
            border-radius:8px;
            margin-bottom:20px;
            text-align:center;
            font-size:14px;
        }

        .success{
            background:#e0ffe0;
            color:#27ae60;
            padding:10px 15px;
            border-radius:8px;
            margin-bottom:20px;
            text-align:center;
            font-size:14px;
        }

        .login-link{
            text-align:center;
            margin-top:20px;
            font-size:14px;
            color:#888;
        }

        .login-link a{
            color:#667eea;
            text-decoration:none;
            font-weight:600;
        }
    </style>
</head>

<body>

<div class="register-box">

    <h2>📝 Daftar Akun</h2>
    <p class="subtitle">Buat akun Sistem Informasi Barang Hilang</p>

    <?php if($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <?php if($success): ?>
        <div class="success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST">

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" placeholder="Masukkan nama..." required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="Masukkan email..." required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password..." required>
        </div>

        <div class="form-group">
            <label>Role</label>
            <select name="role" required>
                <option value="">Pilih Role</option>
                <option value="mahasiswa">Mahasiswa</option>
                <option value="dosen">Dosen</option>
                <option value="tendik">Tenaga Kependidikan</option>
            </select>
        </div>

        <button type="submit" class="btn-register">
            Daftar Sekarang
        </button>

    </form>

    <div class="login-link">
        Sudah punya akun?
        <a href="login.php">Masuk di sini</a>
    </div>

</div>

</body>
</html>