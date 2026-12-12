<?php
require __DIR__ . '/db.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$row = null;
if ($id) { $stmt = $conn->prepare('SELECT * FROM pendaftaran WHERE id = ?'); $stmt->bind_param('i', $id); $stmt->execute(); $row = $stmt->get_result()->fetch_assoc(); }
function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Hasil Pendaftaran - SMK TERATE WINONGO</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="assets/style.css"></head>
<body><nav class="navbar navbar-dark bg-primary"><div class="container"><a class="navbar-brand fw-bold" href="index.php">PPDB SMK TERATE WINONGO</a><a class="btn btn-outline-light btn-sm" href="data_pendaftar.php">Data Pendaftar</a></div></nav>
<main class="container py-5"><div class="row justify-content-center"><div class="col-lg-7">
<?php if (!$row): ?><div class="alert alert-danger">Data pendaftaran tidak ditemukan.</div><a href="index.php" class="btn btn-primary">Kembali</a>
<?php else: ?><div class="card border-0 shadow-sm"><div class="card-body p-4 p-md-5"><div class="text-center mb-4"><div class="display-6 text-success">&#10003;</div><h1 class="h3">Pendaftaran Berhasil</h1><p class="text-secondary">Data Anda telah tersimpan di database.</p></div><dl class="row"><dt class="col-sm-5">Nomor Pendaftaran</dt><dd class="col-sm-7 fw-bold">PPDB-<?= str_pad((string)$row['id'], 4, '0', STR_PAD_LEFT) ?></dd><dt class="col-sm-5">NISN</dt><dd class="col-sm-7"><?= e($row['nisn']) ?></dd><dt class="col-sm-5">Nama</dt><dd class="col-sm-7"><?= e($row['nama']) ?></dd><dt class="col-sm-5">Asal Sekolah</dt><dd class="col-sm-7"><?= e($row['asal_sekolah']) ?></dd><dt class="col-sm-5">Jurusan</dt><dd class="col-sm-7"><?= e($row['jurusan']) ?></dd><dt class="col-sm-5">Jenis Kelamin</dt><dd class="col-sm-7"><?= e($row['jenis_kelamin']) ?></dd></dl><a href="index.php" class="btn btn-primary w-100 mt-3">Kembali ke Halaman Utama</a></div></div><?php endif; ?>
</div></div></main></body></html>
