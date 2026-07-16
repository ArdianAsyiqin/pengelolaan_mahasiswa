<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
?>
<h2>Dashboard - Selamat datang, <?php echo $_SESSION['username']; ?></h2>
<a href="data.php">Kelola Data Mahasiswa</a> | <a href="logout.php">Logout</a>