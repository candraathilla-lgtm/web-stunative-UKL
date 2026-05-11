<?php
include '../includes/connect.php';

$data = $conn->query("SELECT * FROM assignments");
?>

<h2>Data Assignment</h2>

<a href="tambah_assignments.php">+ Tambah Assignment</a>
<a href="../user/user_dashboard.php">Kembali ke Dashboard</a>

<br><br>

<table border="1" cellpadding="10">

<tr>
    <th>Judul</th>
    <th>Deskripsi</th>
    <th>Deadline</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php while($row = $data->fetch_assoc()): ?>

<tr>

    <td><?= $row['judul']; ?></td>

    <td><?= $row['deskripsi']; ?></td>

    <td><?= $row['deadline']; ?></td>

    <td><?= $row['status']; ?></td>

    <td>

        <a href="edit_assignments.php?id=<?= $row['assignment_id']; ?>">
        Edit
        </a>

        |

        <a href="hapus_assignments.php?id=<?= $row['assignment_id']; ?>"
        onclick="return confirm('Yakin ingin menghapus assignment ini?')">
        Hapus
        </a>

    </td>

</tr>

<?php endwhile; ?>

</table>