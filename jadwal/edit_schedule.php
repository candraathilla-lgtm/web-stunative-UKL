<?php
include '../includes/connect.php';

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan");
}

$id = $_GET['id'];

// Ambil data jadwal berdasarkan id
$data = $conn->query("
    SELECT * FROM schedule
    WHERE schedule_id = $id
");

if (!$data) {
    die("Query Error: " . $conn->error);
}

$row = $data->fetch_assoc();

// Proses update
if (isset($_POST['update'])) {

    $judul = $_POST['judul'];
    $tanggal = $_POST['tanggal'];
    $waktu = $_POST['waktu'];

    $update = $conn->query("
        UPDATE schedule SET

        judul = '$judul',
        tanggal = '$tanggal',
        waktu = '$waktu'

        WHERE schedule_id = $id
    ");

    if ($update) {

        header("Location: jadwal.php");
        exit;

    } else {

        echo "Update gagal: " . $conn->error;
    }
}
?>

<h2>Edit Jadwal</h2>

<form method="POST">

    Judul:
    <br>
    <input type="text"
    name="judul"
    value="<?= $row['judul']; ?>"
    required>

    <br><br>

    Tanggal:
    <br>
    <input type="date"
    name="tanggal"
    value="<?= $row['tanggal']; ?>"
    required>

    <br><br>

    Waktu:
    <br>
    <input type="time"
    name="waktu"
    value="<?= $row['waktu']; ?>"
    required>

    <br><br>

    <button type="submit" name="update">
        Update
    </button>

</form>