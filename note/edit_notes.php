<?php
include '../includes/connect.php';

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan");
}

$id = $_GET['id'];

$data = $conn->query("SELECT * FROM notes WHERE note_id=$id");

if (!$data) {
    die("Query Error: " . $conn->error);
}

$row = $data->fetch_assoc();


// PROSES UPDATE
if (isset($_POST['update'])) {

    $judul = $_POST['judul'];
    $isi = $_POST['isi_catatan'];

    $update = $conn->query("
        UPDATE notes SET
        judul='$judul',
        isi_catatan='$isi'
        WHERE note_id=$id
    ");

    if ($update) {
        header("Location: note.php");
        exit;
    } else {
        echo "Update gagal: " . $conn->error;
    }
}
?>

<h2>Edit Catatan</h2>

<form method="POST">

    Judul:
    <input type="text" name="judul"
           value="<?= $row['judul']; ?>"><br><br>

    Isi Catatan:
    <textarea name="isi_catatan"><?= $row['isi_catatan']; ?></textarea><br><br>

    <button type="submit" name="update">Update</button>

</form>