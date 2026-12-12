<?php
session_start();
$error = $_SESSION['error'] ?? '';
$old = $_SESSION['old'] ?? [];
unset($_SESSION['error'], $_SESSION['old']);
function old(string $key, array $old): string { return htmlspecialchars((string)($old[$key] ?? ''), ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PPDB SMK TERATE WINONGO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<nav class="navbar navbar-dark bg-primary shadow-sm"><div class="container"><a class="navbar-brand fw-bold" href="index.php">PPDB SMK TERATE WINONGO</a><div class="d-flex gap-2"><a class="btn btn-outline-light btn-sm" href="data_pendaftar.php">Data Pendaftar</a><a class="btn btn-light btn-sm" href="#formulir">Daftar Sekarang</a></div></div></nav>
<main>
    <section class="hero py-5"><div class="container py-4"><div class="row align-items-center g-4"><div class="col-lg-7"><span class="badge text-bg-warning mb-3">TAHUN AJARAN 2026/2027</span><h1 class="display-5 fw-bold">Mulai langkahmu bersama SMK TERATE WINONGO</h1><p class="lead">Pendaftaran peserta didik baru secara mudah, cepat, dan transparan.</p><a href="#formulir" class="btn btn-light btn-lg">Buka Formulir Pendaftaran</a></div><div class="col-lg-5"><div class="info-card"><h5>Informasi PPDB</h5><p class="mb-2">Pendaftaran dibuka untuk kompetensi keahlian:</p><div class="d-flex gap-2 flex-wrap"><span class="badge rounded-pill text-bg-primary">RPL</span><span class="badge rounded-pill text-bg-primary">TKJ</span></div><hr><small>Siapkan NISN 10 digit dan data diri yang benar.</small></div></div></div></div></section>
    <section id="formulir" class="py-5"><div class="container"><div class="row justify-content-center"><div class="col-lg-8"><div class="card border-0 shadow-sm"><div class="card-body p-4 p-md-5"><h2 class="h3 mb-1">Formulir Pendaftaran</h2><p class="text-secondary mb-4">Isi data dengan lengkap dan benar.</p>
<?php if ($error): ?><div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<div id="clientAlert" class="alert d-none" role="alert"></div>
<form id="registrationForm" action="submit.php" method="post" novalidate>
<div class="row g-3"><div class="col-md-6"><label class="form-label" for="nisn">NISN <span class="text-danger">*</span></label><input class="form-control" id="nisn" name="nisn" value="<?= old('nisn',$old) ?>" inputmode="numeric" maxlength="10" required><div class="form-text" id="nisnHelp">Harus tepat 10 digit.</div></div>
<div class="col-md-6"><label class="form-label" for="nama">Nama Lengkap <span class="text-danger">*</span></label><input class="form-control" id="nama" name="nama" value="<?= old('nama',$old) ?>" required><div class="form-text" id="namaHelp">Nama minimal 3 karakter.</div></div>
<div class="col-md-6"><label class="form-label" for="asal_sekolah">Asal Sekolah <span class="text-danger">*</span></label><input class="form-control" id="asal_sekolah" name="asal_sekolah" value="<?= old('asal_sekolah',$old) ?>" required></div>
<div class="col-md-6"><label class="form-label" for="jurusan">Pilihan Jurusan <span class="text-danger">*</span></label><select class="form-select" id="jurusan" name="jurusan" required><option value="">-- Pilih jurusan --</option><option value="RPL" <?= old('jurusan',$old)==='RPL'?'selected':'' ?>>Rekayasa Perangkat Lunak (RPL)</option><option value="TKJ" <?= old('jurusan',$old)==='TKJ'?'selected':'' ?>>Teknik Komputer dan Jaringan (TKJ)</option></select><div id="jurusanHelp" class="form-text">Pilih salah satu kompetensi keahlian.</div></div>
<div class="col-12"><label class="form-label d-block">Jenis Kelamin <span class="text-danger">*</span></label><div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="jenis_kelamin" id="laki" value="Laki-laki" <?= old('jenis_kelamin',$old)==='Laki-laki'?'checked':'' ?> required><label class="form-check-label" for="laki">Laki-laki</label></div><div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="jenis_kelamin" id="perempuan" value="Perempuan" <?= old('jenis_kelamin',$old)==='Perempuan'?'checked':'' ?>><label class="form-check-label" for="perempuan">Perempuan</label></div></div>
<div class="col-12"><label class="form-label" for="alamat">Alamat <span class="text-danger">*</span></label><textarea class="form-control" id="alamat" name="alamat" rows="3" required><?= old('alamat',$old) ?></textarea></div>
<div class="col-12 d-flex justify-content-end gap-2 mt-4"><button type="reset" class="btn btn-outline-secondary">Reset</button><button type="submit" class="btn btn-primary px-4">Periksa &amp; Konfirmasi</button></div></div></form>
</div></div></div></div></div></section>
</main>
<footer class="py-4 bg-dark text-white-50 text-center"><small>&copy; 2026 SMK TERATE WINONGO &middot; Sistem PPDB</small></footer>
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmTitle" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><h5 class="modal-title" id="confirmTitle">Konfirmasi Data Pendaftaran</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div><div class="modal-body"><p class="text-secondary">Pastikan seluruh data sudah benar sebelum dikirim.</p><dl class="row mb-0" id="summary"></dl></div><div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Kembali Periksa</button><button type="button" id="confirmBtn" class="btn btn-primary">Kirim Pendaftaran</button></div></div></div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script><script src="assets/app.js"></script>
</body></html>
