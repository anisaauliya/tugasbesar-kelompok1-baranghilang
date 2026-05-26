<?php
session_start();
require_once 'config/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if($user['role'] != 'admin'){
    die("❌ Akses ditolak");
}

if(isset($_GET['hapus_hilang'])){
    $pdo->prepare("DELETE FROM barang_hilang WHERE id=?")->execute([$_GET['hapus_hilang']]);
    header("Location: admin.php");
    exit;
}

if(isset($_GET['hapus_temuan'])){
    $id = $_GET['hapus_temuan'];
    $pdo->prepare("DELETE FROM konfirmasi WHERE barang_temuan_id=?")->execute([$id]);
    $pdo->prepare("DELETE FROM barang_temuan WHERE id=?")->execute([$id]);
    header("Location: admin.php");
    exit;
}

if(isset($_GET['terima'])){
    $pdo->prepare("UPDATE konfirmasi SET status='diterima' WHERE id=?")->execute([$_GET['terima']]);
    header("Location: admin.php");
    exit;
}

if(isset($_GET['tolak'])){
    $pdo->prepare("UPDATE konfirmasi SET status='ditolak' WHERE id=?")->execute([$_GET['tolak']]);
    header("Location: admin.php");
    exit;
}

$hilang = $pdo->query("
    SELECT bh.*, u.nama as pelapor
    FROM barang_hilang bh
    JOIN users u ON bh.user_id = u.id
    ORDER BY bh.created_at DESC
")->fetchAll();

$temuan = $pdo->query("
    SELECT bt.*, u.nama as pelapor
    FROM barang_temuan bt
    JOIN users u ON bt.user_id = u.id
    ORDER BY bt.created_at DESC
")->fetchAll();

$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();

$konfirmasi = $pdo->query("
    SELECT k.id, k.keterangan, k.status,
           u.nama AS nama_user, bt.nama_barang
    FROM konfirmasi k
    LEFT JOIN users u ON k.user_id = u.id
    LEFT JOIN barang_temuan bt ON k.barang_temuan_id = bt.id
    ORDER BY k.id DESC
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Sistem Barang Hilang</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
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
        .navbar .logo { font-size: 20px; font-weight: 700; }
        .navbar .nav-links { display: flex; gap: 10px; align-items: center; }
        .navbar a {
            color: white;
            text-decoration: none;
            background: rgba(255,255,255,0.2);
            padding: 7px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }
        .navbar a:hover { background: rgba(255,255,255,0.35); }
        .navbar a.btn-dashboard {
            background: white;
            color: #667eea;
        }
        .navbar a.btn-dashboard:hover { background: #f0f0ff; }

        /* CONTENT */
        .content {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .section-title {
            font-size: 20px;
            font-weight: 700;
            color: #333;
            margin: 30px 0 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #667eea;
        }

        /* TABLE */
        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.07);
            margin-bottom: 10px;
        }
        th {
            background: #667eea;
            color: white;
            padding: 12px 15px;
            text-align: left;
            font-size: 14px;
        }
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
            color: #444;
        }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #f8f9ff; }

        /* BADGES */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge.pending { background: #fff3cd; color: #856404; }
        .badge.diterima { background: #d4edda; color: #155724; }
        .badge.ditolak { background: #f8d7da; color: #721c24; }
        .badge.mahasiswa { background: #cce5ff; color: #004085; }
        .badge.admin { background: #e2d9f3; color: #4a1e8a; }
        .badge.dosen_tendik { background: #d4edda; color: #155724; }

        /* BUTTONS */
        .btn-hapus {
            background: #dc3545;
            color: white;
            padding: 5px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }
        .btn-hapus:hover { opacity: 0.85; }
        .btn-terima {
            background: #28a745;
            color: white;
            padding: 5px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }
        .btn-terima:hover { opacity: 0.85; }
        .btn-tolak {
            background: #ffc107;
            color: #333;
            padding: 5px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }
        .btn-tolak:hover { opacity: 0.85; }

        .empty-row td {
            text-align: center;
            color: #aaa;
            padding: 20px;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">⚙️ Admin Panel</div>
    <div class="nav-links">
        <a href="daftar-hilang.php">🔍 Barang Hilang</a>
        <a href="daftar-temuan.php">📦 Barang Temuan</a>
        <a href="dashboard.php" class="btn-dashboard">🏠 Kembali ke Dashboard</a>
        <a href="logout.php">Keluar</a>
    </div>
</div>

<div class="content">

    <!-- BARANG HILANG -->
    <div class="section-title">🔍 Barang Hilang</div>
    <table>
        <tr>
            <th>No</th>
            <th>Barang</th>
            <th>Lokasi</th>
            <th>Pelapor</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php if(empty($hilang)): ?>
        <tr class="empty-row"><td colspan="6">Belum ada data</td></tr>
        <?php else: ?>
        <?php foreach($hilang as $i => $h): ?>
        <tr>
            <td><?= $i+1 ?></td>
            <td><?= htmlspecialchars($h['nama_barang']) ?></td>
            <td><?= htmlspecialchars($h['lokasi_hilang']) ?></td>
            <td><?= htmlspecialchars($h['pelapor']) ?></td>
            <td>
                <span class="badge <?= $h['status'] ?>">
                    <?= $h['status'] == 'mencari' ? '🔍 Mencari' : '✅ Ditemukan' ?>
                </span>
            </td>
            <td>
                <a class="btn-hapus" href="?hapus_hilang=<?= $h['id'] ?>"
                   onclick="return confirm('Yakin hapus barang ini?')">🗑️ Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
    </table>

    <!-- BARANG TEMUAN -->
    <div class="section-title">📦 Barang Temuan</div>
    <table>
        <tr>
            <th>No</th>
            <th>Barang</th>
            <th>Lokasi</th>
            <th>Pelapor</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php if(empty($temuan)): ?>
        <tr class="empty-row"><td colspan="6">Belum ada data</td></tr>
        <?php else: ?>
        <?php foreach($temuan as $i => $t): ?>
        <tr>
            <td><?= $i+1 ?></td>
            <td><?= htmlspecialchars($t['nama_barang']) ?></td>
            <td><?= htmlspecialchars($t['lokasi_temuan']) ?></td>
            <td><?= htmlspecialchars($t['pelapor']) ?></td>
            <td>
                <span class="badge <?= $t['status'] ?>">
                    <?= $t['status'] == 'belum_diambil' ? '⏳ Belum Diambil' : '✅ Sudah Diambil' ?>
                </span>
            </td>
            <td>
                <a class="btn-hapus" href="?hapus_temuan=<?= $t['id'] ?>"
                   onclick="return confirm('Yakin hapus barang ini?')">🗑️ Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
    </table>

    <!-- USERS -->
    <div class="section-title">👥 Daftar Users</div>
    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Prodi</th>
            <th>Role</th>
        </tr>
        <?php if(empty($users)): ?>
        <tr class="empty-row"><td colspan="5">Belum ada data</td></tr>
        <?php else: ?>
        <?php foreach($users as $i => $u): ?>
        <tr>
            <td><?= $i+1 ?></td>
            <td><?= htmlspecialchars($u['nama']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= htmlspecialchars($u['prodi'] ?? '-') ?></td>
            <td>
                <span class="badge <?= $u['role'] ?>">
                    <?php
                    if($u['role'] == 'admin') echo '👑 Admin';
                    elseif($u['role'] == 'mahasiswa') echo '🎓 Mahasiswa';
                    else echo '👨‍🏫 Dosen/Tendik';
                    ?>
                </span>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
    </table>

    <!-- KLAIM BARANG -->
    <div class="section-title">🙋 Klaim Barang</div>
    <table>
        <tr>
            <th>No</th>
            <th>User</th>
            <th>Barang</th>
            <th>Keterangan</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php if(empty($konfirmasi)): ?>
        <tr class="empty-row"><td colspan="6">Belum ada klaim</td></tr>
        <?php else: ?>
        <?php foreach($konfirmasi as $i => $k): ?>
        <tr>
            <td><?= $i+1 ?></td>
            <td><?= htmlspecialchars($k['nama_user'] ?? '-') ?></td>
            <td><?= htmlspecialchars($k['nama_barang'] ?? '-') ?></td>
            <td><?= htmlspecialchars($k['keterangan'] ?? '-') ?></td>
            <td>
                <span class="badge <?= $k['status'] ?>">
                    <?php
                    if($k['status'] == 'pending') echo '⏳ Pending';
                    elseif($k['status'] == 'diterima') echo '✅ Diterima';
                    else echo '❌ Ditolak';
                    ?>
                </span>
            </td>
            <td>
                <?php if($k['status'] == 'pending'): ?>
                    <a href="?terima=<?= $k['id'] ?>" class="btn-terima"
                       onclick="return confirm('Terima klaim ini?')">✔ Terima</a>
                    <a href="?tolak=<?= $k['id'] ?>" class="btn-tolak"
                       onclick="return confirm('Tolak klaim ini?')">❌ Tolak</a>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
    </table>

</div>
</body>
</html>