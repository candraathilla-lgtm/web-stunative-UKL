<?php
include '../includes/connect.php';

$data = $conn->query("SELECT * FROM notes");
?>

<h2>Data Catatan</h2>

<a href="tambah_notes.php">+ Tambah Catatan</a>
<a href="../user/user_dashboard.php">Kembali ke Dashboard</a>

<table border="1" cellpadding="10">
<tr>
    <th>Judul</th>
    <th>Isi Catatan</th>
    <th>Aksi</th>
</tr>

<?php while($row = $data->fetch_assoc()): ?>
<tr>
    <td><?= $row['judul']; ?></td>
    <td><?= $row['isi_catatan']; ?></td>
    <td>
        <a href="edit_notes.php?id=<?= $row['note_id']; ?>">Edit</a>
        |
        <a href="hapus_notes.php?id=<?= $row['note_id']; ?>"
           onclick="return confirm('Yakin ingin menghapus catatan ini?')">
            Hapus
        </a>
    </td>
</tr>
<?php endwhile; ?>

</table>