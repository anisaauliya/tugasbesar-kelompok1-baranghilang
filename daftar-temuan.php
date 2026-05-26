<?php
session_start();
require_once 'config/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$stmt = $pdo->query("
SELECT bt.*, u.nama as pelapor 
FROM barang_temuan bt 
JOIN users u ON bt.user_id = u.id 
ORDER BY bt.created_at DESC
");

$data = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Barang Temuan</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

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

        .navbar .logo{
            font-size:20px;
            font-weight:700;
        }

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

        .top-bar h2{
            color:#333;
            font-size:20px;
        }

        .btn-lapor{
            background:linear-gradient(135deg, #11998e, #38ef7d);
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

        .card-info{
            flex:1;
        }

        .card-info h3{
            color:#333;
            margin-bottom:6px;
        }

        .card-info p{
            color:#666;
            font-size:13px;
            margin-bottom:4px;
        }

        .badge{
            display:inline-block;
            padding:3px 10px;
            border-radius:20px;
            font-size:12px;
            font-weight:600;
            margin-right:8px;
        }

        .badge.belum_diambil{
            background:#fff3cd;
            color:#856404;
        }

        .badge.sudah_diambil{
            background:#d4edda;
            color:#155724;
        }

        .btn-klaim{
            display:inline-block;
            margin-top:10px;
            background:#667eea;
            color:white;
            padding:8px 16px;
            border-radius:8px;
            text-decoration:none;
            font-size:13px;
            font-weight:600;
        }

        .empty{
            text-align:center;
            padding:60px;
            color:#aaa;
            font-size:16px;
        }
    </style>
</head>

<body>

<div class="navbar">
    <div class="logo">🎒 Barang Hilang & Temuan</div>
    <a href="dashboard.php">🏠 Dashboard</a>
</div>

<div class="content">

    <div class="top-bar">
        <h2>📦 Daftar Barang Temuan</h2>

        <a href="lapor-temuan.php" class="btn-lapor">
            + Lapor Temuan
        </a>
    </div>

    <?php if(count($data) == 0): ?>

        <div class="empty">
            📭 Belum ada laporan barang temuan.
        </div>

    <?php else: ?>

        <?php foreach($data as $row): ?>

        <div class="card">

            <?php if($row['foto']): ?>

                <img src="uploads/<?= htmlspecialchars($row['foto']) ?>" alt="foto">

            <?php else: ?>

                <div class="no-foto">📦</div>

            <?php endif; ?>

            <div class="card-info">

                <h3>
                    <?= htmlspecialchars($row['nama_barang']) ?>
                </h3>

                <p>
                    📍 <?= htmlspecialchars($row['lokasi_temuan']) ?>
                </p>

                <p>
                    📅 <?= $row['tanggal_temuan'] ?>
                </p>

                <p>
                    👤 Ditemukan oleh:
                    <?= htmlspecialchars($row['pelapor']) ?>
                </p>

                <p>
                    <?= htmlspecialchars($row['deskripsi']) ?>
                </p>

                <span class="badge <?= $row['status'] ?>">

                    <?= $row['status'] == 'belum_diambil'
                        ? '⏳ Belum Diambil'
                        : '✅ Sudah Diambil' ?>

                </span>

                <?php if(
                    $row['status'] == 'belum_diambil'
                    && $row['user_id'] != $_SESSION['user_id']
                ): ?>

                    <br>

                    <a href="konfirmasi.php?id=<?= $row['id'] ?>"
                       class="btn-klaim">

                       🙋 Klaim Barang Ini

                    </a>

                <?php endif; ?>

            </div>

        </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>

</body>
</html>