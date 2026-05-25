<?php
require 'config.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM recipes WHERE id = $id");
$data = mysqli_fetch_assoc($result);

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $base = mysqli_real_escape_string($conn, $_POST['base_coffee']);
    $ingr = mysqli_real_escape_string($conn, $_POST['ingredients']);
    $meth = $_POST['method'];
    $flav = mysqli_real_escape_string($conn, $_POST['flavor_notes']);
    $diff = $_POST['difficulty'];

    $query = "UPDATE recipes SET 
              name='$name', base_coffee='$base', ingredients='$ingr', 
              method='$meth', flavor_notes='$flav', difficulty='$diff' 
              WHERE id=$id";
    
    mysqli_query($conn, $query);
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Resep</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container mt-4">
    <h2>Edit Resep: <?= $data['name']; ?></h2>
    <form method="POST" action="">
        <div class="mb-3">
            <label>Nama Resep</label>
            <input type="text" name="name" class="form-control" value="<?= $data['name']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Base Kopi</label>
            <input type="text" name="base_coffee" class="form-control" value="<?= $data['base_coffee']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Bahan-bahan</label>
            <textarea name="ingredients" class="form-control" rows="3" required><?= $data['ingredients']; ?></textarea>
        </div>
        <div class="mb-3">
            <label>Metode</label>
            <select name="method" class="form-select">
                <option value="Shake" <?= $data['method']=='Shake' ? 'selected' : ''; ?>>Shake</option>
                <option value="Stir" <?= $data['method']=='Stir' ? 'selected' : ''; ?>>Stir</option>
                <option value="Build" <?= $data['method']=='Build' ? 'selected' : ''; ?>>Build</option>
                <option value="Blend" <?= $data['method']=='Blend' ? 'selected' : ''; ?>>Blend</option>
                <option value="Pour Over" <?= $data['method']=='Pour Over' ? 'selected' : ''; ?>>Pour Over</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Catatan Rasa</label>
            <input type="text" name="flavor_notes" class="form-control" value="<?= $data['flavor_notes']; ?>">
        </div>
        <div class="mb-3">
            <label>Tingkat Kesulitan</label>
            <select name="difficulty" class="form-select">
                <option value="Easy" <?= $data['difficulty']=='Easy' ? 'selected' : ''; ?>>Easy</option>
                <option value="Medium" <?= $data['difficulty']=='Medium' ? 'selected' : ''; ?>>Medium</option>
                <option value="Hard" <?= $data['difficulty']=='Hard' ? 'selected' : ''; ?>>Hard</option>
            </select>
        </div>
        <button type="submit" name="submit" class="btn btn-success">Update Data</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>