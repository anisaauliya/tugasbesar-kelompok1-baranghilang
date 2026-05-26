<?php
session_start();
require_once 'config/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$barang_id = $_GET['id'] ?? null;

/* pastikan ID ada */
if(!$barang_id){
    die("❌ ERROR: ID barang tidak ditemukan. Pastikan pakai klaim.php?id=...");
}

/* ambil data barang */
$stmt = $pdo->prepare("
    SELECT * FROM barang_temuan WHERE id = ?
");
$stmt->execute([$barang_id]);
$barang = $stmt->fetch();

if(!$barang){
    die("❌ Barang tidak ditemukan di database");
}

/* proses klaim */
if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $keterangan = $_POST['alasan'] ?? '';

    $stmt = $pdo->prepare("
        INSERT INTO konfirmasi 
        (barang_temuan_id, user_id, keterangan, status)
        VALUES (?, ?, ?, 'pending')
    ");

    $stmt->execute([
        $barang_id,
        $user_id,
        $keterangan
    ]);

    echo "<script>
        alert('✅ Klaim berhasil dikirim!');
        window.location='daftar-temuan.php';
    </script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Klaim Barang</title>
</head>
<body>

<h2>🙋 Klaim Barang Temuan</h2>

<p><b>Nama Barang:</b> <?= htmlspecialchars($barang['nama_barang']) ?></p>
<p><b>Lokasi:</b> <?= htmlspecialchars($barang['lokasi_temuan']) ?></p>

<form method="POST">

    <textarea name="alasan" placeholder="Jelaskan alasan klaim..." required></textarea>

    <br><br>

    <button type="submit">✅ Kirim Klaim</button>

</form>

</body>
</html>