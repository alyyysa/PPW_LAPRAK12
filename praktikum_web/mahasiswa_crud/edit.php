<?php
require_once 'config/db.php';

$errors     = [];
$prodi_list = ['Teknologi Rekayasa Elektro','Teknologi Rekayasa Instrumentasi Kontrol','Teknologi Rekayasa Perangkat Lunak','Teknologi Rekayasa Internet','Teknologi Rekayasa Perangkat Lunak'];

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: index.php'); exit; }

$conn = getConnection();

// Ambil data yang akan diedit
$fetch = $conn->prepare("SELECT * FROM mahasiswa WHERE id = ?");
$fetch->bind_param('i', $id);
$fetch->execute();
$row = $fetch->get_result()->fetch_assoc();
$fetch->close();

if (!$row) { $conn->close(); header('Location: index.php'); exit; }

$input = [
    'nama'     => $row['nama'],
    'nim'      => $row['nim'],
    'prodi'    => $row['prodi'],
    'ipk'      => $row['ipk'],
    'semester' => $row['semester'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input['nama']     = trim(htmlspecialchars($_POST['nama'] ?? '', ENT_QUOTES, 'UTF-8'));
    $input['nim']      = trim(htmlspecialchars($_POST['nim']  ?? '', ENT_QUOTES, 'UTF-8'));
    $input['prodi']    = trim($_POST['prodi'] ?? '');
    $input['ipk']      = trim($_POST['ipk']   ?? '');
    $input['semester'] = trim($_POST['semester'] ?? '');
    if (empty($input['nama']))    $errors['nama']     = 'Nama wajib diisi.';
    if (empty($input['nim']))     $errors['nim']      = 'NIM wajib diisi.';
    if (!in_array($input['prodi'], $prodi_list)) $errors['prodi'] = 'Pilih program studi yang valid.';
    if (!is_numeric($input['ipk']) || $input['ipk'] < 0 || $input['ipk'] > 4)
        $errors['ipk'] = 'IPK harus angka antara 0.00 – 4.00.';
    if (!is_numeric($input['semester']) || $input['semester'] < 1 || $input['semester'] > 14)
        $errors['semester'] = 'Semester harus angka 1 – 14.';
    if (empty($errors)) {
        // Cek duplikat NIM (kecuali dirinya sendiri)
        $chk = $conn->prepare("SELECT id FROM mahasiswa WHERE nim = ? AND id != ?");
        $chk->bind_param('si', $input['nim'], $id);
        $chk->execute();
        if ($chk->get_result()->num_rows > 0) {
            $errors['nim'] = 'NIM sudah digunakan mahasiswa lain.';
        } else {
            $stmt = $conn->prepare("UPDATE mahasiswa SET nama=?, nim=?, prodi=?, ipk=?, semester=? WHERE id=?");
            $stmt->bind_param('sssdii', $input['nama'], $input['nim'], $input['prodi'], $input['ipk'], $input['semester'], $id);
            $stmt->execute();
            $stmt->close();
            $conn->close();
            header('Location: index.php?msg=updated');
            exit;
        }
        $chk->close();
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background: #f0f4f8; font-family: 'Segoe UI', sans-serif; }
    .form-card { max-width: 600px; margin: 2rem auto; }
    .card-header { background: linear-gradient(135deg,#d97706,#f59e0b); color:#fff; }
  </style>
</head>
<body>
<nav class="navbar navbar-dark bg-primary shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">
      <i class="bi bi-mortarboard-fill me-2"></i> Data Mahasiswa
    </a>
  </div>
</nav>
<div class="container">
  <div class="form-card card shadow-sm border-0">
    <div class="card-header py-3">
      <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Data Mahasiswa</h5>
    </div>
    <div class="card-body p-4">
      <form method="POST" novalidate>

        <div class="mb-3">
          <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
          <input type="text" name="nama" class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                 value="<?= htmlspecialchars($input['nama']) ?>">
          <?php if (isset($errors['nama'])): ?><div class="invalid-feedback"><?= $errors['nama'] ?></div><?php endif; ?>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">NIM <span class="text-danger">*</span></label>
          <input type="text" name="nim" class="form-control <?= isset($errors['nim']) ? 'is-invalid' : '' ?>"
                 value="<?= htmlspecialchars($input['nim']) ?>">
          <?php if (isset($errors['nim'])): ?><div class="invalid-feedback"><?= $errors['nim'] ?></div><?php endif; ?>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Program Studi <span class="text-danger">*</span></label>
          <select name="prodi" class="form-select <?= isset($errors['prodi']) ? 'is-invalid' : '' ?>">
            <option value="">-- Pilih Prodi --</option>
            <?php foreach ($prodi_list as $p): ?>
              <option value="<?= $p ?>" <?= $input['prodi'] === $p ? 'selected' : '' ?>><?= $p ?></option>
            <?php endforeach; ?>
          </select>
          <?php if (isset($errors['prodi'])): ?><div class="invalid-feedback"><?= $errors['prodi'] ?></div><?php endif; ?>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">IPK <span class="text-danger">*</span></label>
          <input type="number" name="ipk" step="0.01" min="0" max="4"
                 class="form-control <?= isset($errors['ipk']) ? 'is-invalid' : '' ?>"
                 value="<?= $input['ipk'] ?>">
          <?php if (isset($errors['ipk'])): ?><div class="invalid-feedback"><?= $errors['ipk'] ?></div><?php endif; ?>
        </div>

        <div class="mb-4">
          <label class="form-label fw-semibold">Semester <span class="text-danger">*</span></label>
          <input type="number" name="semester" min="1" max="14"
                 class="form-control <?= isset($errors['semester']) ? 'is-invalid' : '' ?>"
                 value="<?= $input['semester'] ?>">
          <?php if (isset($errors['semester'])): ?><div class="invalid-feedback"><?= $errors['semester'] ?></div><?php endif; ?>
        </div>

        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-warning text-white">
            <i class="bi bi-save me-1"></i>Perbarui
          </button>
          <a href="index.php" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
          </a>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

