<?php
session_start();
require_once 'config/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? 0;

/* ===== ambil data barang ===== */
$stmt = $pdo->prepare("
SELECT bt.*, u.nama as pelapor 
FROM barang_temuan bt 
JOIN users u ON bt.user_id = u.id 
WHERE bt.id = ?
");
$stmt->execute([$id]);
$barang = $stmt->fetch();

if(!$barang){
    die("Barang tidak ditemukan");
}

$pesan = '';

/* ===== PROSES KLAIM ===== */
if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $user_id = $_SESSION['user_id'];
    $alasan = $_POST['alasan'];

    try {

        /* INSERT KE KONFIRMASI (FIX TOTAL) */
        $stmt = $pdo->prepare("
            INSERT INTO konfirmasi 
            (barang_temuan_id, user_id, keterangan, status)
            VALUES (?, ?, ?, 'pending')
        ");

        $stmt->execute([
            $id,
            $user_id,
            $alasan
        ]);

        /* UPDATE STATUS BARANG */
        $stmt = $pdo->prepare("
            UPDATE barang_temuan 
            SET status='pending_klaim'
            WHERE id=?
        ");
        $stmt->execute([$id]);

        $pesan = 'sukses';

    } catch(Exception $e){
        die("ERROR: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Konfirmasi Klaim</title>

<style>
body { font-family: Arial; background:#f4f4f4; }
.content { max-width:600px; margin:40px auto; }
.card { background:white; padding:25px; border-radius:10px; }

.btn {
    background:#667eea;
    color:white;
    border:none;
    padding:12px;
    width:100%;
    border-radius:8px;
    cursor:pointer;
}

.alert {
    background:#d4edda;
    padding:10px;
    margin-bottom:10px;
    text-align:center;
}
</style>
</head>

<body>

<div class="content">
<div class="card">

<h2>🙋 Konfirmasi Klaim Barang</h2>

<?php if($pesan == 'sukses'): ?>

    <div class="alert">✅ Klaim berhasil dikirim ke admin!</div>
    <a href="daftar-temuan.php">← Kembali</a>

<?php else: ?>

    <?php if(!empty($barang['foto'])): ?>
        <img src="<?= $barang['foto'] ?>" width="150">
    <?php endif; ?>

    <p><b>Nama Barang:</b> <?= htmlspecialchars($barang['nama_barang']) ?></p>
    <p><b>Lokasi:</b> <?= htmlspecialchars($barang['lokasi_temuan']) ?></p>
    <p><b>Pelapor:</b> <?= htmlspecialchars($barang['pelapor']) ?></p>

    <form method="POST">

        <p>Alasan Klaim:</p>
        <input type="text" name="alasan" required
               style="width:100%;padding:10px;"
               placeholder="Contoh: Ini barang saya">

        <br><br>

        <button class="btn" type="submit">
            ✅ Ya, Klaim Barang Ini
        </button>

    </form>

    <br>
    <a href="daftar-temuan.php">← Batal</a>

<?php endif; ?>

</div>
</div>

</body>
</html>