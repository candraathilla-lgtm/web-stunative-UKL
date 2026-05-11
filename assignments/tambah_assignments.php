<?php
include '../includes/connect.php';

if(isset($_POST['submit'])) {

    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $deadline = $_POST['deadline'];
    $status = $_POST['status'];

    $simpan = $conn->query("
        INSERT INTO assignments
        (judul, deskripsi, deadline, status)

        VALUES

        ('$judul', '$deskripsi', '$deadline', '$status')
    ");

    if($simpan) {

        header("Location: assignments.php");
        exit;

    } else {

        echo "Gagal tambah data: " . $conn->error;
    }
}
?>

<h2>Tambah Assignment</h2>

<form method="POST">

    Judul:
    <br>
    <input type="text" name="judul" required>
    <br><br>

    Deskripsi:
    <br>
    <textarea name="deskripsi" required></textarea>
    <br><br>

    Deadline:
    <br>
    <input type="date" name="deadline" required>
    <br><br>

    Status:
    <br>

    <select name="status">

        <option value="Pending">Pending</option>

        <option value="Selesai">Selesai</option>

    </select>

    <br><br>

    <button type="submit" name="submit">
        Simpan
    </button>

</form>