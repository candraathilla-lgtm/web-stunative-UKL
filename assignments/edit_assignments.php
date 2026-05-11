<?php
include '../includes/connect.php';

if(!isset($_GET['id'])) {
    die("ID tidak ditemukan");
}

$id = $_GET['id'];

$data = $conn->query("
    SELECT * FROM assignments
    WHERE assignment_id=$id
");

$row = $data->fetch_assoc();

if(isset($_POST['update'])) {

    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $deadline = $_POST['deadline'];
    $status = $_POST['status'];

    $update = $conn->query("
        UPDATE assignments SET

        judul='$judul',
        deskripsi='$deskripsi',
        deadline='$deadline',
        status='$status'

        WHERE assignment_id=$id
    ");

    if($update) {

        header("Location: assignments.php");
        exit;

    } else {

        echo "Update gagal: " . $conn->error;
    }
}
?>

<h2>Edit Assignment</h2>

<form method="POST">

    Judul:
    <br>
    <input type="text"
    name="judul"
    value="<?= $row['judul']; ?>"
    required>

    <br><br>

    Deskripsi:
    <br>

    <textarea name="deskripsi" required><?= $row['deskripsi']; ?></textarea>

    <br><br>

    Deadline:
    <br>

    <input type="date"
    name="deadline"
    value="<?= $row['deadline']; ?>"
    required>

    <br><br>

    Status:
    <br>

    <select name="status">

        <option value="Pending"
        <?= $row['status'] == 'Pending' ? 'selected' : ''; ?>>
        Pending
        </option>

        <option value="Selesai"
        <?= $row['status'] == 'Selesai' ? 'selected' : ''; ?>>
        Selesai
        </option>

    </select>

    <br><br>

    <button type="submit" name="update">
        Update
    </button>

</form>