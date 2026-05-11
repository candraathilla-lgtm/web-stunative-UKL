<?php
include '../includes/connect.php';

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan");
}

$id = $_GET['id'];

$hapus = $conn->query("DELETE FROM notes WHERE note_id=$id");

if ($hapus) {
    header("Location: note.php");
    exit;
} else {
    echo "Hapus gagal: " . $conn->error;
}

?>