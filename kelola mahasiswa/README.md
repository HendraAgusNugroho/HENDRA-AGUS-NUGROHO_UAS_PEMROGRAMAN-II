# Aplikasi Data Mahasiswa (UAS Web 2)

Aplikasi web CRUD untuk mengelola **NIM, nama mahasiswa, program studi, semester**, dan status.

Identitas: **HENDRA AGUS NUGROHO** (NIM 231011400331) - kelas **07TPLE007**.

## Cara menjalankan

1. Pastikan MySQL aktif (XAMPP / Laragon).
2. Import `database.sql` (membuat database `db_mahasiswa_uas`).
3. Jika password MySQL tidak kosong, ubah pada `koneksi.php`.
4. Jalankan server PHP di folder proyek:

```bash
php -S localhost:8080
```

5. Buka `http://localhost:8080`

Jika memakai XAMPP, salin folder ini ke `htdocs` lalu buka `http://localhost/kelola mahasiswa/`.

## Fitur

- CRUD data mahasiswa
- Pencarian nama / NIM
- Filter program studi
- Pengurutan data
- Validasi input (JavaScript + PHP)
- Status aktif / tidak aktif
