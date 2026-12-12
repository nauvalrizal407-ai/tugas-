<?php
declare(strict_types=1);

$host = '127.0.0.1';
$user = 'root';
$pass = '';
$database = 'db_ppdb';

$conn = new mysqli($host, $user, $pass, $database);
if ($conn->connect_error) {
    http_response_code(500);
    exit('Koneksi database gagal. Pastikan MySQL aktif dan database db_ppdb sudah dibuat.');
}
$conn->set_charset('utf8mb4');

// Kompatibilitas dengan tabel pendaftaran lama. CREATE TABLE IF NOT EXISTS
// tidak mengubah tabel yang sudah ada, sehingga kolom yang hilang ditambahkan
// otomatis tanpa menghapus data lama.
$requiredColumns = [
    'nama' => 'VARCHAR(100) NULL AFTER nisn',
    'asal_sekolah' => 'VARCHAR(150) NULL AFTER nama',
    'jurusan' => "ENUM('RPL','TKJ') NULL AFTER asal_sekolah",
    'jenis_kelamin' => "ENUM('Laki-laki','Perempuan') NULL AFTER jurusan",
    'alamat' => 'TEXT NULL AFTER jenis_kelamin',
    'created_at' => 'TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP'
];

$tableCheck = $conn->query("SHOW TABLES LIKE 'pendaftaran'");
if ($tableCheck && $tableCheck->num_rows > 0) {
    $columns = [];
    $columnResult = $conn->query('SHOW COLUMNS FROM pendaftaran');
    while ($column = $columnResult->fetch_assoc()) {
        $columns[$column['Field']] = true;
    }
    foreach ($requiredColumns as $columnName => $definition) {
        if (!isset($columns[$columnName])) {
            $safeName = $conn->real_escape_string($columnName);
            try {
                $conn->query("ALTER TABLE pendaftaran ADD COLUMN `$safeName` $definition");
            } catch (mysqli_sql_exception $ignored) {
                // submit.php akan menampilkan pesan yang aman jika migrasi gagal.
            }
        }
    }
}

