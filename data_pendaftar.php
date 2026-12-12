<?php
declare(strict_types=1);
require __DIR__ . '/db.php';

$keyword = trim((string)($_GET['q'] ?? ''));
if ($keyword !== '') {
    $search = '%' . $keyword . '%';
    $stmt = $conn->prepare('SELECT id, nisn, nama, asal_sekolah, jurusan, jenis_kelamin, alamat, created_at FROM pendaftaran WHERE nisn LIKE ? OR nama LIKE ? OR asal_sekolah LIKE ? OR jurusan LIKE ? ORDER BY id DESC');
    $stmt->bind_param('ssss', $search, $search, $search, $search);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query('SELECT id, nisn, nama, asal_sekolah, jurusan, jenis_kelamin, alamat, created_at FROM pendaftaran ORDER BY id DESC');
}

function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Pendaftar - SMK TERATE WINONGO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<nav class="navbar navbar-dark bg-primary shadow-sm"><div class="container"><a class="navbar-brand fw-bold" href="index.php">PPDB SMK TERATE WINONGO</a><a class="btn btn-light btn-sm" href="index.php">Kembali</a></div></nav>
<main class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4"><div><h1 class="h3 mb-1">Data Semua Pendaftar</h1><p class="text-secondary mb-0">Daftar peserta yang telah tersimpan di database.</p></div><span class="badge text-bg-primary fs-6">Total: <?= $result->num_rows ?> pendaftar</span></div>
    <form class="row g-2 mb-4" method="get"><div class="col-sm-9 col-md-10"><input class="form-control" name="q" value="<?= e($keyword) ?>" placeholder="Cari NISN, nama, asal sekolah, atau jurusan..."></div><div class="col-sm-3 col-md-2"><button class="btn btn-primary w-100" type="submit">Cari</button></div></form>
    <div class="card border-0 shadow-sm"><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th>No</th><th>Nomor</th><th>NISN</th><th>Nama</th><th>Asal Sekolah</th><th>Jurusan</th><th>Jenis Kelamin</th><th>Alamat</th><th>Tanggal</th></tr></thead><tbody>
<?php if ($result->num_rows === 0): ?><tr><td colspan="9" class="text-center text-secondary py-5">Belum ada data pendaftar.</td></tr>
<?php else: $no=1; while ($row=$result->fetch_assoc()): ?><tr><td><?= $no++ ?></td><td class="fw-semibold">PPDB-<?= str_pad((string)$row['id'], 4, '0', STR_PAD_LEFT) ?></td><td><?= e((string)$row['nisn']) ?></td><td><?= e((string)$row['nama']) ?></td><td><?= e((string)$row['asal_sekolah']) ?></td><td><span class="badge text-bg-primary"><?= e((string)$row['jurusan']) ?></span></td><td><?= e((string)$row['jenis_kelamin']) ?></td><td><?= e((string)$row['alamat']) ?></td><td><?= e(date('d/m/Y H:i', strtotime((string)$row['created_at']))) ?></td></tr><?php endwhile; endif; ?>
    </tbody></table></div></div></div>
</main>
<footer class="py-4 bg-dark text-white-50 text-center"><small>&copy; 2026 SMK TERATE WINONGO &middot; Sistem PPDB</small></footer>
</body></html>
