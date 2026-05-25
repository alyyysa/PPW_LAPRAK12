<?php
require 'config.php';

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $base = mysqli_real_escape_string($conn, $_POST['base_coffee']);
    $ingr = mysqli_real_escape_string($conn, $_POST['ingredients']);
    $meth = $_POST['method'];
    $flav = mysqli_real_escape_string($conn, $_POST['flavor_notes']);
    $diff = $_POST['difficulty'];

    $query = "INSERT INTO recipes (name, base_coffee, ingredients, method, flavor_notes, difficulty) 
              VALUES ('$name', '$base', '$ingr', '$meth', '$flav', '$diff')";
    
    mysqli_query($conn, $query);
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Resep</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container mt-4">
    <h2>Tambah Resep Baru</h2>
    <form method="POST" action="">
        <div class="mb-3">
            <label>Nama Resep</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Base Kopi</label>
            <input type="text" name="base_coffee" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Bahan-bahan</label>
            <textarea name="ingredients" class="form-control" rows="3" required></textarea>
        </div>
        <div class="mb-3">
            <label>Metode</label>
            <select name="method" class="form-select">
                <option value="Shake">Shake</option>
                <option value="Stir">Stir</option>
                <option value="Build">Build</option>
                <option value="Blend">Blend</option>
                <option value="Pour Over">Pour Over</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Catatan Rasa</label>
            <input type="text" name="flavor_notes" class="form-control">
        </div>
        <div class="mb-3">
            <label>Tingkat Kesulitan</label>
            <select name="difficulty" class="form-select">
                <option value="Easy">Easy</option>
                <option value="Medium">Medium</option>
                <option value="Hard">Hard</option>
            </select>
        </div>
        <button type="submit" name="submit" class="btn btn-success">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>