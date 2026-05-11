<?php
include '../includes/connect.php';

$id = $_GET['id'];

$conn->query("DELETE FROM schedule WHERE schedule_id=$id");

header("Location: jadwal.php");