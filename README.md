# Aplikasi PPDB SMK TERATE WINONGO

1. Salin folder ini ke `C:\xampp2\htdocs\tugas_baru`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Import `database.sql` melalui phpMyAdmin.
   Jika database/tabel sudah pernah dibuat sebelum versi aplikasi ini, import juga `fix_database.sql` agar kolom `nama`, `asal_sekolah`, `jurusan`, `jenis_kelamin`, dan `alamat` ditambahkan tanpa menghapus data lama.
4. Buka `http://localhost/tugas_baru/`.

Fitur: Bootstrap responsif, validasi client/server, modal ringkasan, lima event JavaScript (`click`, `change`, `input`, `submit`, `keyup`), prepared statement, dan penanganan NISN duplikat.

Diagram UML/flowchart tersedia di `diagram.md` dan dapat dirender menggunakan Mermaid Live Editor atau draw.io.
