<?php
session_start();
include 'includes/connect.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['password']);
    $password_input = $_POST['password'];

    $query = "SELECT * FROM user WHERE nama = '$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        if (password_verify($password_input, $user['password'])) {
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == 'admin') {
                header("Location: admin/admin_dashboard.php");
            } else {
                header("Location: user/user_dashboard.php");
            }
            exit();
        } else {
            echo "<script>alert('Password Salah!');</script>";
        }
    } else {
        echo "<script>alert('Username Tidak Ditemukan!');</script>";
    }
}
?>

<!DOCTYPE html>

<head>
  <title>Login - Stunative</title>
  <link rel="stylesheet" href="css/index.css">
</head>
<body>
<form method="POST" action="">
<div class="container">
  <div class="card">
    <h2>Get started</h2>
    <p class="subtitle">Welcome to Stunative – Let’s get started</p>

    <div class="input-group">
      <input type="text" name="username" placeholder="username" required>
    </div>

    <div class="input-group">
      <input type="password" name="password" placeholder="Password" required>
    </div>


    <button type="submit" name="login" class="btn">Login</button>
    <p>Belum punya akun? <a href="regis.php">Daftar di sini</a></p>
  </div>
</div>

</body>
</html>