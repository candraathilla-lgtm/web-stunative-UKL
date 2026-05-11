<?php
include '../includes/connect.php';

$data = $conn->query("SELECT * FROM schedule");
?>

<h2>Data Jadwal</h2>

<p>
    <a href="tambah_schedule.php">+ Tambah Jadwal</a>
    <a href="../user/user_dashboard.php">Kembali ke Dashboard</a>
</p>

<table border="1">
<tr>
    <th>Judul</th>
    <th>Tanggal</th>
    <th>Waktu</th>
    <th>Aksi</th>
</tr>

<?php while($row = $data->fetch_assoc()): ?>
<tr>
    <td><?= $row['judul']; ?></td>
    <td><?= $row['tanggal']; ?></td>
    <td><?= $row['waktu']; ?></td>
    <td>
        <a href="edit_schedule.php?id=<?= $row['schedule_id']; ?>">Edit</a>
        
        <a href="hapus_schedule.php?id=<?= $row['schedule_id']; ?>"
           onclick="return confirm('Yakin ingin menghapus jadwal ini?')">
            Hapus
        </a>
    </td>
</tr>
<?php endwhile; ?>

</table>