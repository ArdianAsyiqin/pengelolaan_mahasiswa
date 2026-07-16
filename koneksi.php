<?php
$conn = mysqli_connect("localhost", "root", "", "crudapp_mahasiswa");
if (!$conn) {
  die("Koneksi gagal: " . mysqli_connect_error());
}
?>