<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include 'koneksi.php';
$hasil = mysqli_query($conn, "SELECT * FROM mahasiswa");
?>
<a href="tambah.php">Tambah Data</a> | <a href="dashboard.php">Dashboard</a> | <a href="logout.php">Logout</a>
<table border="1">
<tr><th>NIM</th><th>Nama</th><th>Jurusan</th><th>Semester</th><th>Aksi</th></tr>
<?php while ($row = mysqli_fetch_assoc($hasil)) { ?>
<tr>
<td><?php echo $row['nim']; ?></td>
<td><?php echo $row['nama']; ?></td>
<td><?php echo $row['jurusan']; ?></td>
<td><?php echo $row['semester']; ?></td>
<td><a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> | <a href="hapus.php?id=<?php echo $row['id']; ?>">Hapus</a></td>
</tr>
<?php } ?>
</table>