<?php
require 'config.php';

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM recipes WHERE id = $id");
    header("Location: index.php");
}

$result = mysqli_query($conn, "SELECT * FROM recipes ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Coffee Mocktail Lab</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2 class="mt-4">☕ Coffee Mocktail Lab</h2>
    <p>Daftar Resep Mixology Sederhana</p>
    
    <a href="create.php" class="btn btn-primary mb-3">+ Tambah Resep</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama Resep</th>
                <th>Base Kopi</th>
                <th>Metode</th>
                <th>Kesulitan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            while ($row = mysqli_fetch_assoc($result)) { 
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $row['name']; ?></td>
                <td><?= $row['base_coffee']; ?></td>
                <td><?= $row['method']; ?></td>
                <td><?= $row['difficulty']; ?></td>
                <td>
                    <a href="detail.php?id=<?= $row['id']; ?>" class="btn btn-info btn-sm">Detail</a>
                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="index.php?delete=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus resep ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
</body>
</html>