# Rancangan UML dan Flowchart PPDB

## Use Case Diagram
```mermaid
flowchart LR
 A([Calon Siswa]) --> B((Melihat informasi PPDB))
 A --> C((Membuka formulir pendaftaran))
 A --> D((Mengisi data pendaftaran))
 A --> E((Memvalidasi data))
 A --> F((Melihat konfirmasi data))
 A --> G((Mengirim data pendaftaran))
 A --> H((Melihat hasil pendaftaran))
```

## Activity Diagram
```mermaid
flowchart TD
 S([Mulai]) --> A[Buka halaman utama] --> B[Isi formulir] --> C{Data valid?}
 C -- Tidak --> E[Tampilkan pesan kesalahan] --> B
 C -- Ya --> D[Tampilkan konfirmasi] --> F{Setuju mengirim?}
 F -- Tidak --> B
 F -- Ya --> G[Simpan ke database] --> H{Berhasil?}
 H -- Tidak --> I[Tampilkan notifikasi gagal] --> B
 H -- Ya --> J[Tampilkan hasil pendaftaran] --> K([Selesai])
```

## Flowchart
```mermaid
flowchart TD
 S([Mulai]) --> A[O. Buka aplikasi] --> B[/I. Isi formulir/] --> C{D. Lengkap & format benar?}
 C -- Tidak --> D[/O. Tampilkan pesan kesalahan/] --> B
 C -- Ya --> E[/O. Tampilkan konfirmasi/] --> F{D. Pengguna menyetujui?}
 F -- Tidak --> B
 F -- Ya --> G[P. Simpan ke database] --> H{D. Penyimpanan berhasil?}
 H -- Tidak --> I[/O. Tampilkan pesan gagal/] --> B
 H -- Ya --> J[/O. Tampilkan hasil pendaftaran/] --> K([Selesai])
```
