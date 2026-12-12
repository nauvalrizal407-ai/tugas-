-- Jalankan file ini jika database db_ppdb sudah pernah dibuat sebelumnya.
USE db_ppdb;

ALTER TABLE pendaftaran
  ADD COLUMN IF NOT EXISTS nama VARCHAR(100) NOT NULL AFTER nisn,
  ADD COLUMN IF NOT EXISTS asal_sekolah VARCHAR(150) NOT NULL AFTER nama,
  ADD COLUMN IF NOT EXISTS jurusan ENUM('RPL','TKJ') NOT NULL AFTER asal_sekolah,
  ADD COLUMN IF NOT EXISTS jenis_kelamin ENUM('Laki-laki','Perempuan') NOT NULL AFTER jurusan,
  ADD COLUMN IF NOT EXISTS alamat TEXT NOT NULL AFTER jenis_kelamin,
  ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP;

-- NISN harus unik agar pendaftaran ganda ditolak.
ALTER TABLE pendaftaran ADD UNIQUE KEY IF NOT EXISTS uq_pendaftaran_nisn (nisn);
