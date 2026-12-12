<?php
declare(strict_types=1); session_start();
require __DIR__ . '/db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
$fields = ['nisn','nama','asal_sekolah','jurusan','jenis_kelamin','alamat']; $data=[];
foreach ($fields as $field) { $data[$field] = trim((string)($_POST[$field] ?? '')); }
$validJurusan = ['RPL','TKJ']; $validGender = ['Laki-laki','Perempuan'];
$errors=[];
if (!preg_match('/^\d{10}$/',$data['nisn'])) $errors[]='NISN harus terdiri dari tepat 10 digit.';
if (mb_strlen($data['nama']) < 3) $errors[]='Nama lengkap minimal 3 karakter.';
if ($data['asal_sekolah']==='' || $data['alamat']==='') $errors[]='Asal sekolah dan alamat wajib diisi.';
if (!in_array($data['jurusan'],$validJurusan,true)) $errors[]='Jurusan tidak valid.';
if (!in_array($data['jenis_kelamin'],$validGender,true)) $errors[]='Jenis kelamin wajib dipilih.';
if ($errors) { $_SESSION['error']=implode(' ',$errors); $_SESSION['old']=$data; header('Location: index.php#formulir'); exit; }
try {
    $stmt=$conn->prepare('INSERT INTO pendaftaran (nisn,nama,asal_sekolah,jurusan,jenis_kelamin,alamat) VALUES (?,?,?,?,?,?)');
    $stmt->bind_param('ssssss',$data['nisn'],$data['nama'],$data['asal_sekolah'],$data['jurusan'],$data['jenis_kelamin'],$data['alamat']);
    $stmt->execute();
    $id=$conn->insert_id;
    $stmt->close();
    header('Location: hasil.php?id='.$id); exit;
} catch (mysqli_sql_exception $exception) {
    $_SESSION['error'] = $exception->getCode() === 1062
        ? 'NISN tersebut sudah terdaftar. Gunakan NISN yang berbeda.'
        : 'Data belum dapat disimpan. Jalankan fix_database.sql terlebih dahulu jika struktur tabel lama masih digunakan.';
    $_SESSION['old']=$data;
    header('Location: index.php#formulir'); exit;
}
