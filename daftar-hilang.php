<?php
session_start();
require_once 'config/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];

// Proses tandai ditemukan (khusus admin)
if(isset($_GET['tandai']) && $role == 'admin'){
    $id = $_GET['tandai'];
    $pdo->prepare("UPDATE barang_hilang SET status='ditemukan' WHERE id=?")->execute([$id]);
    header("Location: daftar-hilang.php");
    exit;
}

// Proses hapus (khusus admin)
if(isset($_GET['hapus']) && $role == 'admin'){
    $id = $_GET['hapus'];
    $pdo->prepare("DELETE FROM barang_hilang WHERE id=?")->execute([$id]);
    header("Location: daftar-hilang.php");
    exit;
}

$stmt = $pdo->query("SELECT bh.*, u.nama as pelapor FROM barang_hilang bh JOIN users u ON bh.user_id = u.id ORDER BY bh.created_at DESC");
$data = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Barang Hilang</title>
    <style>
        *{ margin:0; padding:0; box-sizing:border-box; }
        body{
            font-family:'Segoe UI', sans-serif;
            background:#f0f2f5;
            min-height:100vh;
        }
        .navbar{
            background:linear-gradient(135deg, #667eea, #764ba2);
            color:white;
            padding:15px 30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }
        .navbar .logo{ font-size:20px; font-weight:700; }
        .navbar a{
            color:white;
            text-decoration:none;
            background:rgba(255,255,255,0.2);
            padding:6px 14px;
            border-radius:20px;
            font-size:13px;
        }
        .content{
            max-width:900px;
            margin:40px auto;
            padding:0 20px;
        }
        .top-bar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:20px;
        }
        .top-bar h2{ color:#333; font-size:20px; }
        .btn-lapor{
            background:linear-gradient(135deg, #667eea, #764ba2);
            color:white;
            padding:10px 20px;
            border-radius:8px;
            text-decoration:none;
            font-size:14px;
            font-weight:600;
        }
        .card{
            background:white;
            border-radius:12px;
            padding:20px;
            margin-bottom:15px;
            box-shadow:0 2px 10px rgba(0,0,0,0.07);
            display:flex;
            gap:20px;
            align-items:flex-start;
        }
        .card img{
            width:100px;
            height:100px;
            object-fit:cover;
            border-radius:8px;
            border:2px solid #eee;
            flex-shrink:0;
        }
        .card .no-foto{
            width:100px;
            height:100px;
            background:#f0f0f0;
            border-radius:8px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:30px;
            flex-shrink:0;
        }
        .card-info{ flex:1; }
        .card-info h3{ color:#333; margin-bottom:6px; }
        .card-info p{ color:#666; font-size:13px; margin-bottom:4px; }
        .badge{
            display:inline-block;
            padding:3px 10px;
            border-radius:20px;
            font-size:12px;
            font-weight:600;
            margin-top:5px;
        }
        .badge.mencari{ background:#fff3cd; color:#856404; }
        .badge.ditemukan{ background:#d4edda; color:#155724; }
        .empty{
            text-align:center;
            padding:60px;
            color:#aaa;
            font-size:16px;
        }
        .aksi{
            margin-top:10px;
            display:flex;
            gap:10px;
            flex-wrap:wrap;
        }
        .btn-tandai{
            background:#28a745;
            color:white;
            padding:6px 14px;
            border-radius:8px;
            text-decoration:none;
            font-size:13px;
            font-weight:600;
        }
        .btn-tandai:hover{ opacity:0.85; }
        .btn-klaim{
            background:#667eea;
            color:white;
            padding:6px 14px;
            border-radius:8px;
            text-decoration:none;
            font-size:13px;
            font-weight:600;
        }
        .btn-klaim:hover{ opacity:0.85; }
        .btn-hapus{
            background:#dc3545;
            color:white;
            padding:6px 14px;
            border-radius:8px;
            text-decoration:none;
            font-size:13px;
            font-weight:600;
        }
        .btn-hapus:hover{ opacity:0.85; }
    </style>
</head>
<body>

<div class="navbar">
    <div class="logo">🎒 Barang Hilang & Temuan</div>
    <a href="dashboard.php">🏠 Dashboard</a>
</div>

<div class="content">
    <div class="top-bar">
        <h2>🔍 Daftar Barang Hilang</h2>
        <a href="lapor-hilang.php" class="btn-lapor">+ Lapor Hilang</a>
    </div>

    <?php if(count($data) == 0): ?>
        <div class="empty">😔 Belum ada laporan barang hilang.</div>
    <?php else: ?>
        <?php foreach($data as $row): ?>
        <div class="card">

            <?php if($row['foto']): ?>
                <?php $foto_file = basename($row['foto']); ?>
                <img src="uploads/<?= htmlspecialchars($foto_file) ?>" alt="foto">
            <?php else: ?>
                <div class="no-foto">🎒</div>
            <?php endif; ?>

            <div class="card-info">
                <h3><?= htmlspecialchars($row['nama_barang']) ?></h3>
                <p>📍 <?= htmlspecialchars($row['lokasi_hilang']) ?></p>
                <p>📅 <?= $row['tanggal_hilang'] ?></p>
                <p>👤 Dilaporkan oleh: <?= htmlspecialchars($row['pelapor']) ?></p>
                <p><?= htmlspecialchars($row['deskripsi']) ?></p>

                <span class="badge <?= $row['status'] ?>">
                    <?= $row['status'] == 'mencari' ? '🔍 Masih Dicari' : '✅ Sudah Ditemukan' ?>
                </span>

                <div class="aksi">
                    <?php if($role == 'admin'): ?>
                        <?php if($row['status'] == 'mencari'): ?>
                            <a href="daftar-hilang.php?tandai=<?= $row['id'] ?>"
                               class="btn-tandai"
                               onclick="return confirm('Tandai barang ini sudah ditemukan?')">
                               ✅ Tandai Ditemukan
                            </a>
                        <?php endif; ?>
                        <a href="daftar-hilang.php?hapus=<?= $row['id'] ?>"
                           class="btn-hapus"
                           onclick="return confirm('Yakin hapus laporan ini?')">
                           🗑️ Hapus
                        </a>
                    <?php else: ?>
                        <?php if($row['status'] == 'mencari'): ?>
                            <a href="konfirmasi.php?hilang_id=<?= $row['id'] ?>"
                               class="btn-klaim">
                               🙋 Saya Menemukannya
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

</body>
</html>