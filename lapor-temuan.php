<?php
session_start();
require_once 'config/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$success = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nama_barang = trim($_POST['nama_barang']);
    $deskripsi = trim($_POST['deskripsi']);
    $lokasi = trim($_POST['lokasi']);
    $tanggal = $_POST['tanggal'];
    $foto = '';

    // Buat folder uploads otomatis jika belum ada
    if(!is_dir('uploads')){
        mkdir('uploads', 0777, true);
    }

    // Upload foto — simpan nama file saja (TANPA 'uploads/')
    if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0){
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if(in_array($ext, $allowed)){
            $foto = uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $foto);
        } else {
            $error = "Format foto tidak didukung. Gunakan JPG, PNG, atau GIF.";
        }
    }

    if(!$error){
        $stmt = $pdo->prepare("INSERT INTO barang_temuan (user_id, nama_barang, deskripsi, lokasi_temuan, tanggal_temuan, foto) VALUES (?,?,?,?,?,?)");
        $stmt->execute([$_SESSION['user_id'], $nama_barang, $deskripsi, $lokasi, $tanggal, $foto]);
        $success = "Laporan barang temuan berhasil dikirim!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lapor Barang Temuan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar .logo { font-size: 20px; font-weight: 700; }
        .navbar a {
            color: white;
            text-decoration: none;
            background: rgba(255,255,255,0.2);
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
        }
        .content {
            max-width: 650px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .card {
            background: white;
            border-radius: 12px;
            padding: 35px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.07);
        }
        .card h2 {
            font-size: 20px;
            color: #333;
            margin-bottom: 25px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 600;
            font-size: 14px;
        }
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #eee;
            border-radius: 8px;
            font-size: 15px;
            font-family: inherit;
            transition: border 0.3s;
        }
        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #667eea;
            outline: none;
        }
        .form-group textarea { height: 100px; resize: vertical; }
        .btn-submit {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #11998e, #38ef7d);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-submit:hover { opacity: 0.9; }
        .success {
            background: #e0ffe0;
            color: #27ae60;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 14px;
        }
        .error {
            background: #ffe0e0;
            color: #c0392b;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 14px;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="navbar">
    <div class="logo">🎒 Barang Hilang & Temuan</div>
    <a href="dashboard.php">🏠 Dashboard</a>
</div>

<div class="content">
    <a href="dashboard.php" class="back-link">← Kembali ke Dashboard</a>

    <div class="card">
        <h2>🎉 Lapor Barang Temuan</h2>

        <?php if($success): ?>
            <div class="success"><?= $success ?></div>
        <?php endif; ?>

        <?php if($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama Barang</label>
                <input type="text" name="nama_barang" placeholder="Contoh: Tas warna biru..." required>
            </div>
            <div class="form-group">
                <label>Deskripsi Barang</label>
                <textarea name="deskripsi" placeholder="Jelaskan ciri-ciri barang secara detail..."></textarea>
            </div>
            <div class="form-group">
                <label>Lokasi Ditemukan</label>
                <input type="text" name="lokasi" placeholder="Contoh: Kantin gedung B..." required>
            </div>
            <div class="form-group">
                <label>Tanggal Ditemukan</label>
                <input type="date" name="tanggal" required>
            </div>
            <div class="form-group">
                <label>Foto Barang (opsional)</label>
                <input type="file" name="foto" accept="image/*">
            </div>
            <button type="submit" class="btn-submit">📤 Kirim Laporan</button>
        </form>
    </div>
</div>

</body>
</html>