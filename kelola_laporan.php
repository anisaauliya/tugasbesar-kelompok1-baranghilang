<?php
include "koneksi.php";
session_start();

if($_SESSION['role'] != 'admin'){
    header("location: dashboard.php");
}
?>

<h2>Kelola Laporan Barang</h2>

<table border="1">
<tr>
    <th>Nama Barang</th>
    <th>Jenis</th>
    <th>Status</th>
    <th>Pelapor</th>
    <th>Aksi</th>
</tr>

<?php
$data = mysqli_query($koneksi, "SELECT * FROM barang");
while($d = mysqli_fetch_array($data)){
?>
<tr>
    <td><?= $d['nama_barang']; ?></td>
    <td><?= $d['jenis']; ?></td>
    <td><?= $d['status']; ?></td>
    <td><?= $d['user_id']; ?></td>
    <td>
        <a href="ubah_status.php?id=<?= $d['id']; ?>">Konfirmasi</a>
    </td>
</tr>
<?php } ?>

</table>