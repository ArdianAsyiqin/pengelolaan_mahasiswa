<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include 'koneksi.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $nim = $_POST['nim']; $nama = $_POST['nama'];
  $jur = $_POST['jurusan']; $smt = $_POST['semester'];
  mysqli_query($conn, "INSERT INTO mahasiswa (nim,nama,jurusan,semester) VALUES ('$nim','$nama','$jur','$smt')");
  header("Location: data.php"); exit;
}
?>
<form method="post">
NIM: <input type="text" name="nim"><br>
Nama: <input type="text" name="nama"><br>
Jurusan: <input type="text" name="jurusan"><br>
Semester: <input type="number" name="semester"><br>
<input type="submit" value="Simpan">
</form>