<?php
include '../includes/connect.php';

if (isset($_POST['submit'])) {
    $judul = $_POST['judul'];
    $tanggal = $_POST['tanggal'];
    $waktu = $_POST['waktu'];

    $conn->query("INSERT INTO schedule (judul, tanggal, waktu) VALUES ('$judul','$tanggal','$waktu')");

    header("Location: jadwal.php");
}
?>

<h2>Tambah Jadwal</h2>

<form method="POST">
    Judul: <input type="text" name="judul"><br>
    Tanggal: <input type="date" name="tanggal"><br>
    Waktu: <input type="time" name="waktu"><br>
    <button name="submit">Simpan</button>
</form>