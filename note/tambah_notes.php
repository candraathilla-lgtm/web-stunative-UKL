<?php
include '../includes/connect.php';

if (isset($_POST['submit'])) {

    $judul = $_POST['judul'];
    $isi = $_POST['isi_catatan'];

    $conn->query("INSERT INTO notes (judul, isi_catatan)
                  VALUES ('$judul','$isi')");

    header("Location: note.php");
}
?>

<h2>Tambah Catatan</h2>

<form method="POST">

    Judul:
    <input type="text" name="judul"><br><br>

    Isi Catatan:
    <textarea name="isi_catatan"></textarea><br><br>

    <button name="submit">Simpan</button>

</form>