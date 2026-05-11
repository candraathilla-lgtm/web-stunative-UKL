<?php
include '../includes/connect.php';

if(!isset($_GET['id'])) {
    die("ID tidak ditemukan");
}

$id = $_GET['id'];

$hapus = $conn->query("
    DELETE FROM assignments
    WHERE assignment_id=$id
");

if($hapus) {

    header("Location: assignments.php");
    exit;

} else {

    echo "Hapus gagal: " . $conn->error;
}
?>