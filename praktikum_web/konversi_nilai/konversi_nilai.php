<?php
$pesan_hasil = '';
$alert_class = '';

if (isset($_POST['submit'])) {
    $nilai = $_POST['nilai'];

    if ($nilai === '' || !is_numeric($nilai) || $nilai < 0 || $nilai > 100) {
        $pesan_hasil = "Mohon masukkan angka antara 0 sampai 100.";
        $alert_class = "alert-danger";
    } else {
        // Logika konversi grade
        if ($nilai >= 85) {
            $grade = 'A';
            $deskripsi = 'Sangat Baik';
            $alert_class = 'alert-success';
        } elseif ($nilai >= 70) {
            $grade = 'B';
            $deskripsi = 'Baik';
            $alert_class = 'alert-primary';
        } elseif ($nilai >= 55) {
            $grade = 'C';
            $deskripsi = 'Cukup';
            $alert_class = 'alert-warning';
        } elseif ($nilai >= 40) {
            $grade = 'D';
            $deskripsi = 'Kurang';
            $alert_class = 'alert-secondary';
        } else {
            $grade = 'E';
            $deskripsi = 'Tidak Lulus';
            $alert_class = 'alert-danger';
        }
        
        $pesan_hasil = "Nilai Anda: <strong>$nilai</strong> <br> Grade: <strong>$grade</strong> ($deskripsi)";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konversi Nilai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 500px;">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white text-center">
            <h4 class="mb-0">Konversi Nilai</h4>
        </div>
        
        <div class="card-body">
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Masukkan Nilai Angka (0-100):</label>
                    <input type="number" name="nilai" class="form-control" step="0.1" required autofocus>
                </div>
                <button type="submit" name="submit" class="btn btn-primary w-100">Cek Grade</button>
            </form>

            <?php if ($pesan_hasil != ''): ?>
                <div class="alert <?= $alert_class ?> mt-4 text-center" role="alert">
                    <?= $pesan_hasil ?>
                </div>
            <?php endif; ?>

            <hr class="my-4">
            <p class="small text-muted mb-2">Tabel Referensi:</p>
            <table class="table table-sm table-bordered text-center mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Grade</th>
                        <th>Rentang Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>A</td><td>85 - 100</td></tr>
                    <tr><td>B</td><td>70 - 84</td></tr>
                    <tr><td>C</td><td>55 - 69</td></tr>
                    <tr><td>D</td><td>40 - 54</td></tr>
                    <tr><td>E</td><td>0 - 39</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>