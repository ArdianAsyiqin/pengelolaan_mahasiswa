<?php
session_start();
include 'koneksi.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $u = $_POST['username'];
  $p = md5($_POST['password']);
  $q = mysqli_query($conn, "SELECT * FROM users WHERE username='$u' AND password='$p'");
  if (mysqli_num_rows($q) > 0) {
    $_SESSION['login'] = true;
    $_SESSION['username'] = $u;
    header("Location: dashboard.php"); exit;
  } else {
    $error = "Username atau password salah";
  }
}
?>
<form method="post">
Username: <input type="text" name="username"><br>
Password: <input type="password" name="password"><br>
<input type="submit" value="Login">
</form>
<?php if (isset($error)) echo $error; ?>