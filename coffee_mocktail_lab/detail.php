<?php
require 'config.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM recipes WHERE id = $id");
$data = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Detail Resep</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container mt-4">
    <h2>Detail Resep</h2>
    <table class="table table-bordered mt-3">
        <tr>
            <th width="20%">Nama Resep</th>
            <td><?= $data['name']; ?></td>
        </tr>
        <tr>
            <th>Base Kopi</th>
            <td><?= $data['base_coffee']; ?></td>
        </tr>
        <tr>
            <th>Bahan-bahan</th>
            <td><?= nl2br($data['ingredients']); ?></td>
        </tr>
        <tr>
            <th>Metode</th>
            <td><?= $data['method']; ?></td>
        </tr>
        <tr>
            <th>Catatan Rasa</th>
            <td><?= $data['flavor_notes']; ?></td>
        </tr>
        <tr>
            <th>Tingkat Kesulitan</th>
            <td><?= $data['difficulty']; ?></td>
        </tr>
    </table>
    <a href="index.php" class="btn btn-primary">Kembali</a>
</div>
</body>
</html>