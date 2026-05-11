<?php
include '../includes/connect.php';

$data = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Stunative</title>
</head>
<body>

<h1>Dashboard Stunative</h1>

<ul>
    <li><a href="../jadwal/jadwal.php">Kelola Jadwal</a></li>
    <li><a href="../note/note.php">Kelola Catatan</a></li>
    <li><a href="../assignments/assignments.php">Kelola Tugas</a></li>
</ul>

</body>
</html>