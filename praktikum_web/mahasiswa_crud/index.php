<?php
require_once 'config/db.php';
$conn    = getConnection();
$search  = isset($_GET['search']) ? trim($_GET['search']) : '';
$message = '';

if (isset($_GET['msg'])) {
    $msgs = [
        'added'   => ['success', 'Data mahasiswa berhasil ditambahkan!'],
        'updated' => ['success', 'Data mahasiswa berhasil diperbarui!'],
        'deleted' => ['danger',  'Data mahasiswa berhasil dihapus!'],
    ];
    if (isset($msgs[$_GET['msg']])) {
        [$type, $text] = $msgs[$_GET['msg']];
        $message = "<div class='alert alert-{$type} alert-dismissible fade show' role='alert'>
                        <i class='bi bi-check-circle-fill me-2'></i>{$text}
                        <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                    </div>";
    }
}

if ($search !== '') {
    $stmt = $conn->prepare("SELECT * FROM mahasiswa WHERE nama LIKE ? OR nim LIKE ? OR prodi LIKE ? ORDER BY id DESC");
    $like = "%{$search}%";
    $stmt->bind_param('sss', $like, $like, $like);
} else {
    $stmt = $conn->prepare("SELECT * FROM mahasiswa ORDER BY id DESC");
}
$stmt->execute();
$result = $stmt->get_result();
$rows   = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();

function predikat(float $ipk): array {
    if ($ipk >= 3.51) return ['Cumlaude',          'success'];
    if ($ipk >= 3.01) return ['Sangat Memuaskan',  'primary'];
    if ($ipk >= 2.76) return ['Memuaskan',          'info'];
    if ($ipk >= 2.00) return ['Cukup',              'warning'];
    return                   ['Tidak Memenuhi',     'danger'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background: #f0f4f8; font-family: 'Segoe UI', sans-serif; color: #0a1628; }
    .navbar-brand { font-weight: 700; letter-spacing: .5px; }
    .card-header-custom {
      background: #1e3a8a;
      color: #fff; padding: 1.2rem 1.5rem; border-radius: .5rem .5rem 0 0;
    }
    .table thead th { background: #1e3a8a; color: #fff; font-size: .85rem; text-transform: uppercase; letter-spacing: .5px; }
    .table tbody tr:hover { background: #eff6ff; }
    .badge-ipk { font-size: .78rem; padding: .4em .7em; }
    .btn-action { padding: .25rem .55rem; font-size: .8rem; }
    .search-box { max-width: 320px; }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <i class="bi bi-mortarboard-fill me-2"></i>Data Mahasiswa
    </a>
    <span class="navbar-text text-dark-50 small">Praktikum Pemrograman Web</span>
  </div>
</nav>

<div class="container py-4">

  <?= $message ?>

  <div class="card shadow-sm border-0">
    <div class="card-header-custom d-flex justify-content-between align-items-center flex-wrap gap-2">
      <div>
        <h5 class="mb-0"><i class="bi bi-table me-2"></i>Data Mahasiswa</h5>
        <small class="opacity-75">Total: <?= count($rows) ?> data</small>
      </div>
      <a href="create.php" class="btn btn-warning fw-semibold btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Tambah Mahasiswa
      </a>
    </div>

    <div class="card-body">
      <form method="GET" class="mb-3 d-flex gap-2 search-box">
        <input type="text" name="search" class="form-control form-control-sm"
               placeholder="Cari nama / NIM / prodi…"
               value="<?= htmlspecialchars($search) ?>">
        <button class="btn btn-warning btn-sm"><i class="bi bi-search"></i></button>
        <?php if ($search): ?>
          <a href="index.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-x-lg"></i></a>
        <?php endif; ?>
      </form>

      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
          <thead>
            <tr>
              <th style="width:50px">#</th>
              <th>Nama</th>
              <th>NIM</th>
              <th>Program Studi</th>
              <th>IPK</th>
              <th>Semester</th>
              <th>Predikat</th>
              <th style="width:120px">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($rows)): ?>
              <tr><td colspan="8" class="text-center text-muted py-4">
                <i class="bi bi-inbox fs-4 d-block mb-1"></i>Tidak ada data ditemukan.
              </td></tr>
            <?php else: ?>
              <?php foreach ($rows as $i => $row):
                [$pred, $color] = predikat((float)$row['ipk']); ?>
              <tr>
                <td class="text-center text-muted small"><?= $i + 1 ?></td>
                <td class="fw-semibold"><?= htmlspecialchars($row['nama']) ?></td>
                <td><code><?= htmlspecialchars($row['nim']) ?></code></td>
                <td><?= htmlspecialchars($row['prodi']) ?></td>
                <td class="text-center">
                  <span class="badge bg-secondary badge-ipk"><?= number_format($row['ipk'], 2) ?></span>
                </td>
                <td class="text-center"><?= $row['semester'] ?></td>
                <td><span class="badge bg-<?= $color ?> badge-ipk"><?= $pred ?></span></td>
                <td class="text-center">
                  <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-action" title="Edit">
                    <i class="bi bi-pencil-fill"></i>
                  </a>
                  <a href="delete.php?id=<?= $row['id'] ?>"
                     class="btn btn-danger btn-action"
                     onclick="return confirm('Yakin hapus data <?= htmlspecialchars(addslashes($row['nama'])) ?>?')"
                     title="Hapus">
                    <i class="bi bi-trash-fill"></i>
                  </a>
                </td>
              </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
