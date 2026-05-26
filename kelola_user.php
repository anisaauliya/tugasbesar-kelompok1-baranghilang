<?php
include "koneksi.php";
session_start();

if($_SESSION['role'] != 'admin'){
    header("location: dashboard.php");
}
?>

<h2>Kelola User</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Role</th>
    <th>Aksi</th>
</tr>

<?php
$data = mysqli_query($koneksi, "SELECT * FROM users");
while($d = mysqli_fetch_array($data)){
?>
<tr>
    <td><?= $d['id']; ?></td>
    <td><?= $d['nama']; ?></td>
    <td><?= $d['email']; ?></td>
    <td><?= $d['role']; ?></td>
    <td>
        <a href="hapus_user.php?id=<?= $d['id']; ?>">Hapus</a>
    </td>
</tr>
<?php } ?>

</table>