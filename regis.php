<?php
session_start();
include 'includes/connect.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['nama']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if ($password !== $confirm) {
        $error = "Password tidak cocok!";
    } else {
        // cek username
        $stmt = $conn->prepare("SELECT user_id FROM user WHERE nama = ?");
        if ($stmt) {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $error = "Username sudah ada!";
            } else {
                $hash = password_hash($password, PASSWORD_BCRYPT);

                $stmt2 = $conn->prepare("INSERT INTO user (nama, password, role) VALUES (?, ?, 'user')");
                if ($stmt2) {
                    $stmt2->bind_param("ss", $username, $hash);

                    if ($stmt2->execute()) {
                        $success = "Registrasi berhasil!";
                    } else {
                        $error = "Gagal register: " . $stmt2->error;
                    }

                    $stmt2->close();
                } else {
                    $error = "Database error: " . $conn->error;
                }
            }

            $stmt->close();
        } else {
            $error = "Database error: " . $conn->error;
        }
    }
}
?>

<h2>Register</h2>

<?= $error ?>
<?= $success ?>

<p><a href="index.php"><button type="button">Kembali ke halaman utama</button></a></p>

<form method="POST">
    <input type="text" name="nama" required><br>
    <input type="password" name="password" required><br>
    <input type="password" name="confirm_password" required><br>
    <button>Daftar</button>
</form>