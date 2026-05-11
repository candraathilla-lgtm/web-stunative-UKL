<?php
include '../includes/connect.php';

$data = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/admin_dash_style.css">
</head>
<body>
    <nav class="navbar">
        <h2>Admin Panel - Stunative</h2>
        <a href="../logout.php">Logout</a>
    </nav>

    <div class="container">
        <div class="dashboard-header">
            <h3>Daftar catatan pelajaran</h3>
            <a href="tambah_catatan.php" class="btn-tambah">+ catatan Baru</a>
        </div>

        <table class="table-data">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama</th>
                    <th>Pelajaran</th>
                    <th>jumlah</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = ($data)) : ?>
                <tr>
                    <td><img src="../uploads/<?php echo $row['gambar']; ?>" width="60"></td>
                    <td><?php echo $row['nama_catatan']; ?></td>
                    <td><?php echo $row['pelajaran']; ?></td>
                    <td><?php echo $row['jumlah']; ?></td>
                    <td>
                        <a href="hapus_catatan.php?id=<?php echo $row['id']; ?>" class="link-hapus" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>