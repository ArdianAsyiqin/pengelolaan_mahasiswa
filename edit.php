<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include 'koneksi.php';
$id = $_GET['id'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $nim = $_POST['nim']; $nama = $_POST['nama'];
  $jur = $_POST['jurusan']; $smt = $_POST['semester'];
  mysqli_query($conn, "UPDATE mahasiswa SET nim='$nim',nama='$nama',jurusan='$jur',semester='$smt' WHERE id='$id'");
  header("Location: data.php"); exit;
}
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id='$id'"));
?>
<form method="post">
NIM: <input type="text" name="nim" value="<?php echo $row['nim']; ?>"><br>
Nama: <input type="text" name="nama" value="<?php echo $row['nama']; ?>"><br>
Jurusan: <input type="text" name="jurusan" value="<?php echo $row['jurusan']; ?>"><br>
Semester: <input type="number" name="semester" value="<?php echo $row['semester']; ?>"><br>
<input type="submit" value="Update">
</form>