<?php
session_start();
require_once 'config/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];
$nama = $_SESSION['nama'];

// Hitung statistik
$total_hilang = $pdo->query("SELECT COUNT(*) FROM barang_hilang")->fetchColumn();
$total_temuan = $pdo->query("SELECT COUNT(*) FROM barang_temuan")->fetchColumn();
$total_selesai = $pdo->query("SELECT COUNT(*) FROM barang_temuan WHERE status='sudah_diambil'")->fetchColumn();
$total_proses = $pdo->query("SELECT COUNT(*) FROM konfirmasi WHERE status='pending'")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Barang Hilang</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
        }

        /* NAVBAR */
        .navbar {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        .navbar .logo {
            font-size: 20px;
            font-weight: 700;
        }
        .navbar .user-info {
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .navbar .user-info span {
            background: rgba(255,255,255,0.2);
            padding: 5px 12px;
            border-radius: 20px;
        }
        .navbar a.logout {
            color: white;
            text-decoration: none;
            background: rgba(255,255,255,0.2);
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
        }
        .navbar a.logout:hover { background: rgba(255,255,255,0.35); }

        /* SIDEBAR + CONTENT */
        .container {
            display: flex;
            min-height: calc(100vh - 60px);
        }
        .sidebar {
            width: 230px;
            background: white;
            box-shadow: 2px 0 10px rgba(0,0,0,0.08);
            padding: 20px 0;
        }
        .sidebar a {
            display: block;
            padding: 13px 25px;
            color: #555;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #f0f0ff;
            color: #667eea;
            border-left-color: #667eea;
            font-weight: 600;
        }
        .sidebar .menu-title {
            padding: 10px 25px;
            font-size: 11px;
            color: #aaa;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 10px;
        }

        /* MAIN CONTENT */
        .main {
            flex: 1;
            padding: 30px;
        }
        .main h1 {
            font-size: 22px;
            color: #333;
            margin-bottom: 5px;
        }
        .main p.welcome {
            color: #888;
            margin-bottom: 30px;
            font-size: 14px;
        }

        /* KARTU STATISTIK */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.07);
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .stat-card .icon {
            font-size: 36px;
        }
        .stat-card .info h3 {
            font-size: 28px;
            font-weight: 700;
            color: #333;
        }
        .stat-card .info p {
            font-size: 13px;
            color: #888;
        }

        /* MENU CEPAT */
        .quick-menu {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.07);
        }
        .quick-menu h2 {
            font-size: 16px;
            color: #333;
            margin-bottom: 20px;
        }
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
        }
        .menu-btn {
            display: block;
            text-align: center;
            padding: 20px 10px;
            background: #f8f9ff;
            border-radius: 10px;
            text-decoration: none;
            color: #555;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s;
            border: 2px solid #eee;
        }
        .menu-btn:hover {
            background: #667eea;
            color: white;
            border-color: #667eea;
            transform: translateY(-2px);
        }
        .menu-btn .icon {
            font-size: 28px;
            display: block;
            margin-bottom: 8px;
        }

        /* RESPONSIVE */
        @media(max-width: 768px){
            .container { flex-direction: column; }
            .sidebar { width: 100%; }
            .sidebar a { display: inline-block; padding: 10px 15px; }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">🎒 Barang Hilang & Temuan</div>
    <div class="user-info">
        <span>👤 <?= htmlspecialchars($nama) ?></span>
        <span><?= strtoupper($role) ?></span>
        <a href="logout.php" class="logout">Keluar</a>
    </div>
</div>

<div class="container">
    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="menu-title">Menu Utama</div>
        <a href="dashboard.php" class="active">🏠 Dashboard</a>
        <a href="daftar-hilang.php">🔍 Barang Hilang</a>
        <a href="daftar-temuan.php">📦 Barang Temuan</a>

        <div class="menu-title">Laporan</div>
        <a href="lapor-hilang.php">➕ Lapor Barang Hilang</a>
        <a href="lapor-temuan.php">➕ Lapor Barang Temuan</a>

        <?php if($role == 'admin'): ?>
        <div class="menu-title">Admin</div>
        <a href="admin.php">⚙️ Panel Admin</a>
        <a href="admin.php#users">👥 Kelola User</a>
        <a href="admin.php#laporan">📋 Kelola Laporan</a>
        <?php endif; ?>
    </div>

    <!-- MAIN -->
    <div class="main">
        <h1>Selamat Datang, <?= htmlspecialchars($nama) ?>! 👋</h1>
        <p class="welcome">Berikut ringkasan data barang hilang dan temuan hari ini.</p>

        <!-- STATISTIK -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="icon">🔍</div>
                <div class="info">
                    <h3><?= $total_hilang ?></h3>
                    <p>Barang Hilang</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="icon">📦</div>
                <div class="info">
                    <h3><?= $total_temuan ?></h3>
                    <p>Barang Temuan</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="icon">✅</div>
                <div class="info">
                    <h3><?= $total_selesai ?></h3>
                    <p>Sudah Diambil</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="icon">⏳</div>
                <div class="info">
                    <h3><?= $total_proses ?></h3>
                    <p>Menunggu Konfirmasi</p>
                </div>
            </div>
        </div>

        <!-- MENU CEPAT -->
        <div class="quick-menu">
            <h2>⚡ Aksi Cepat</h2>
            <div class="menu-grid">
                <a href="lapor-hilang.php" class="menu-btn">
                    <span class="icon">😢</span>
                    Lapor Hilang
                </a>
                <a href="lapor-temuan.php" class="menu-btn">
                    <span class="icon">🎉</span>
                    Lapor Temuan
                </a>
                <a href="daftar-hilang.php" class="menu-btn">
                    <span class="icon">🔍</span>
                    Lihat Hilang
                </a>
                <a href="daftar-temuan.php" class="menu-btn">
                    <span class="icon">📦</span>
                    Lihat Temuan
                </a>
            </div>
        </div>
    </div>
</div>

</body>
</html>