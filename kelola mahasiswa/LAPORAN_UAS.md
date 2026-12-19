# Laporan UAS Pemrograman Web 2

**Nama file acuan:** Kelas_UAS_07TPLE007_Hendra_Agus_Nugroho.php  
**Nama mahasiswa:** HENDRA AGUS NUGROHO (NIM 231011400331)  
**Tanggal UAS:** 19 Desember 2026  
**Kelas:** 07TPLE007  
**Studi kasus:** Aplikasi Data Mahasiswa (akhiran NIM 0-1)  
Aplikasi yang dibuat mengelola data mahasiswa: NIM, nama mahasiswa, program studi, semester, dan status (aktif atau tidak aktif).  

---


## 1. Aplikasi Web CRUD (Data Mahasiswa)

Soal nomor 1 dijawab dalam bentuk script pada folder `kelola mahasiswa` (file ZIP). Struktur file:

- `index.php`: halaman daftar mahasiswa (Read), pencarian, filter, dan pengurutan.
- `tambah.php`: form dan proses tambah data (Create).
- `edit.php`: form dan proses ubah data (Update).
- `hapus.php`: proses hapus data (Delete).
- `koneksi.php`: koneksi database dan fungsi bantu (bersihkan, h, set_pesan, tampil_pesan, validasi_mahasiswa).
- `header.php` dan `footer.php`: kerangka halaman yang dipakai bersama.
- `database.sql`: pembuatan database `db_mahasiswa_uas`, tabel `mahasiswa`, dan data contoh.
- `assets/css/style.css` dan `assets/js/script.js`: tampilan dan validasi sisi klien.
- `README.md` dan `LAPORAN_UAS.md`: petunjuk menjalankan dan laporan.

## 2. Komentar Identitas pada Setiap File

Seluruh file (PHP, CSS, JS, SQL) memuat komentar identitas di bagian paling atas. Contoh:

```
<?php
/*
========================================
Nama file : Kelas_UAS_07TPLE007_Hendra_Agus_Nugroho.php
Nama mahasiswa: HENDRA AGUS NUGROHO
Tanggal uas : 19 Desember 2026
Kelas : 07TPLE007
========================================
*/
require_once "koneksi.php";
```


## 3. Analisis Struktur dan Alur Program

### a. Fungsi HTML, CSS, PHP, JavaScript, dan MySQL

- **HTML:** membentuk struktur halaman, yaitu menu navigasi, form tambah/edit (NIM, nama, program studi, semester, status), form pencarian, tabel daftar mahasiswa, dan tombol Edit serta Hapus.
- **CSS:** mengatur tampilan di `assets/css/style.css`, meliputi tata letak, kartu ringkasan, tabel, tombol, serta kotak pesan sukses dan error.
- **PHP:** bahasa sisi server. PHP membuka koneksi database, membersihkan dan memvalidasi input, menjalankan query SQL, lalu menampilkan hasilnya ke HTML. PHP juga menyimpan pesan sukses atau error di session.
- **JavaScript:** berada di `assets/js/script.js`. JavaScript memvalidasi form sebelum dikirim (NIM 12 digit, nama minimal 3 karakter, program studi dipilih, semester 1-14) dan meminta konfirmasi sebelum data dihapus. Validasi utama tetap dilakukan PHP.
- **MySQL:** menyimpan data mahasiswa secara permanen pada database `db_mahasiswa_uas`, tabel `mahasiswa`, dan memproses query INSERT, SELECT, UPDATE, serta DELETE.

### b. Alur penyimpanan data dari formulir HTML sampai masuk ke database

1. Pengguna membuka `tambah.php` dan mengisi NIM, nama, program studi, semester, serta status.
2. JavaScript memeriksa isian di browser. Jika salah, pengiriman dibatalkan dan pesan muncul di bawah kolom yang bermasalah.
3. Jika lolos, data dikirim dengan metode POST ke `tambah.php` (atribut `action` pada form).
4. PHP membersihkan input dengan `trim()` lalu memvalidasi ulang di server lewat `validasi_mahasiswa()`.
5. PHP memeriksa apakah NIM sudah ada di database dengan `SELECT id FROM mahasiswa WHERE nim = ?`.
6. Jika valid, PHP menjalankan INSERT memakai prepared statement.
7. MySQL menyimpan baris baru ke tabel `mahasiswa`.
8. PHP menyimpan pesan sukses ke session, lalu mengarahkan pengguna ke `index.php` dengan `header("Location: index.php")`.
9. Halaman daftar memuat data terbaru lewat SELECT dan menampilkan pesan "Data mahasiswa berhasil disimpan."

### c. Fungsi koneksi database dan query SQL yang digunakan

Koneksi dibuat di `koneksi.php` dengan `mysqli_connect()` yang menerima host, user, password, dan nama database. Hasilnya disimpan di variabel `$koneksi` dan dipakai oleh semua query. Jika gagal, program berhenti lewat `die()` dan menampilkan penyebabnya. `mysqli_set_charset()` mengatur utf8mb4 agar karakter tersimpan benar.

```
$koneksi = mysqli_connect("localhost", "root", "", "db_mahasiswa_uas");
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
mysqli_set_charset($koneksi, "utf8mb4");
```

Query yang dipakai:

- **INSERT** menyimpan mahasiswa baru (`tambah.php`): `INSERT INTO mahasiswa (nim, nama, program_studi, semester, status) VALUES (?, ?, ?, ?, ?)`
- **SELECT** menampilkan, mencari, memfilter, mengurutkan, dan mengambil data untuk form edit (`index.php`, `edit.php`).
- **UPDATE** mengubah data (`edit.php`): `UPDATE mahasiswa SET nim = ?, nama = ?, program_studi = ?, semester = ?, status = ? WHERE id = ?`
- **DELETE** menghapus data (`hapus.php`): `DELETE FROM mahasiswa WHERE id = ?`

Tanda tanya (?) adalah placeholder prepared statement. Nilainya diikat oleh `mysqli_stmt_bind_param()`, sehingga input pengguna diperlakukan sebagai data, bukan potongan perintah SQL. Ini mencegah SQL injection.

### d. Dua kemungkinan kesalahan yang menyebabkan data tidak tersimpan

1. **Validasi gagal atau kolom kosong.** Jika NIM bukan 12 digit angka, nama terlalu pendek, atau semester di luar 1-14, `validasi_mahasiswa()` menolak data sehingga INSERT tidak pernah dijalankan.
2. **NIM duplikat atau koneksi database gagal.** Kolom `nim` bersifat UNIQUE, sehingga NIM yang sudah ada ditolak MySQL (error 1062). Jika MySQL tidak aktif atau nama database salah, `mysqli_connect()` gagal dan data tidak sampai ke tabel.

## 4. Analisis dan Modifikasi Query Database

Tabel yang digunakan: `mahasiswa`. Semua query dijalankan pada MariaDB 10.11 (kompatibel dengan MySQL) dengan data contoh dari `database.sql`; hasil yang ditulis adalah keluaran sebenarnya.

### a. Menampilkan seluruh data menggunakan SELECT

```
SELECT id, nim, nama, program_studi, semester, status
FROM mahasiswa
ORDER BY nama ASC;
```

Hasil: 5 baris (NIM - nama - program studi - semester - status).

- 231011400101 - Andi Pratama - Teknik Informatika - 5 - aktif
- 231011400303 - Budi Santoso - Teknik Informatika - 7 - tidak aktif
- 231011400404 - Dewi Lestari - Sistem Informasi - 3 - aktif
- 231011400331 - Hendra Agus Nugroho - Teknik Informatika - 5 - aktif
- 231011400202 - Siti Rahmawati - Sistem Informasi - 3 - aktif

### b. Query pencarian berdasarkan salah satu atribut (nama)

```
SELECT id, nim, nama, program_studi, semester, status
FROM mahasiswa
WHERE nama LIKE '%andi%';
```

Hasil: 1 baris, yaitu 231011400101 - Andi Pratama - Teknik Informatika - 5 - aktif. Tanda % berarti "karakter apa saja", sehingga kata "andi" ditemukan di posisi mana pun pada nama. Pada aplikasi, pencarian juga mencakup NIM:

```
SELECT * FROM mahasiswa
WHERE nama LIKE ? OR nim LIKE ?;
```

### c. Query mengubah salah satu data menggunakan UPDATE

```
UPDATE mahasiswa
SET semester = 6, status = 'aktif'
WHERE nim = '231011400303';
```

Hasil: baris NIM 231011400303 (Budi Santoso) berubah dari semester 7 dengan status tidak aktif menjadi semester 6 dengan status aktif. Klausa WHERE wajib ada; tanpa WHERE, seluruh baris ikut berubah.

### d. Perbedaan INSERT, SELECT, UPDATE, dan DELETE

- **INSERT:** menambah baris data baru ke tabel.
- **SELECT:** membaca atau menampilkan data tanpa mengubah isi tabel.
- **UPDATE:** mengubah isi baris yang sudah ada.
- **DELETE:** menghapus baris data dari tabel.

### e. Modifikasi query agar menampilkan data berdasarkan kriteria tertentu

Query awal menampilkan semua mahasiswa. Query dimodifikasi agar hanya menampilkan mahasiswa berstatus aktif pada program studi tertentu:

```
SELECT nim, nama, program_studi, semester, status
FROM mahasiswa
WHERE status = 'aktif' AND program_studi = 'Sistem Informasi'
ORDER BY nama ASC;
```

Hasil: 2 baris.

- 231011400404 - Dewi Lestari - Sistem Informasi - 3 - aktif
- 231011400202 - Siti Rahmawati - Sistem Informasi - 3 - aktif

Kriteria program studi dipakai pada fitur filter di `index.php`.


## 5. Modifikasi dan Pengembangan Fitur

Dua fitur utama yang ditambahkan:

1. **Pencarian nama/NIM + filter program studi + pengurutan.**
2. **Validasi input + status aktif/tidak aktif.**

### a. Fungsi fitur yang ditambahkan

**Fitur 1: pencarian, filter, dan pengurutan.** Pengguna dapat mencari mahasiswa berdasarkan nama atau NIM, menyaring berdasarkan program studi, dan mengurutkan tabel berdasarkan nama, NIM, semester, atau program studi. Tujuannya mempermudah menemukan data tanpa menelusuri seluruh daftar.

**Fitur 2: validasi dan status.** Validasi mencegah data kosong atau salah masuk ke database (NIM 12 digit, nama huruf, semester 1-14, NIM tidak boleh ganda). Status membedakan mahasiswa yang masih aktif dan yang tidak aktif, dan jumlahnya ditampilkan pada kartu ringkasan di halaman daftar.

### b. Modifikasi source code PHP dan SQL

- **SQL:** tabel `mahasiswa` ditambah kolom `status`, dan kolom `nim` dibuat UNIQUE.
- **index.php:** query SELECT dibuat dinamis (WHERE untuk pencarian dan filter, ORDER BY dari daftar putih).
- **koneksi.php:** ditambah fungsi `validasi_mahasiswa()`.
- **tambah.php dan edit.php:** memanggil validasi, memeriksa NIM ganda, dan menyimpan status.
- **assets/js/script.js:** validasi sisi klien.

### c. Kode sebelum dan sesudah dimodifikasi

**SQL sebelum:**

```
CREATE TABLE mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(12) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    program_studi VARCHAR(50) NOT NULL,
    semester TINYINT UNSIGNED NOT NULL
);
```

**SQL sesudah:**

```
CREATE TABLE mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(12) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    program_studi VARCHAR(50) NOT NULL,
    semester TINYINT UNSIGNED NOT NULL,
    status ENUM('aktif', 'tidak aktif') NOT NULL DEFAULT 'aktif'
);
```

**index.php sebelum (tanpa pencarian, filter, urut):**

```
$hasil = mysqli_query($koneksi,
    "SELECT id, nim, nama, program_studi, semester FROM mahasiswa ORDER BY nim ASC");
```

**index.php sesudah:**

```
$kata  = bersihkan($_GET["q"] ?? "");
$prodi = bersihkan($_GET["prodi"] ?? "");
$urut  = bersihkan($_GET["urut"] ?? "nama");

$kolom_urut = ["nama", "nim", "semester", "program_studi"];
if (!in_array($urut, $kolom_urut, true)) { $urut = "nama"; }

$sql = "SELECT id, nim, nama, program_studi, semester, status FROM mahasiswa WHERE 1=1";
$tipe = ""; $param = [];

if ($kata !== "") {
    $sql .= " AND (nama LIKE ? OR nim LIKE ?)";
    $like = "%" . $kata . "%";
    $tipe .= "ss"; $param[] = $like; $param[] = $like;
}
if ($prodi !== "") {
    $sql .= " AND program_studi = ?";
    $tipe .= "s"; $param[] = $prodi;
}
$sql .= " ORDER BY " . $urut . " ASC";

$stmt = mysqli_prepare($koneksi, $sql);
if ($tipe !== "") { mysqli_stmt_bind_param($stmt, $tipe, ...$param); }
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
```

Catatan: `ORDER BY` tidak dapat memakai placeholder, sehingga nama kolom diambil dari daftar putih `$kolom_urut`.

**tambah.php sebelum (tanpa validasi dan tanpa cek duplikat):**

```
$stmt = mysqli_prepare($koneksi,
    "INSERT INTO mahasiswa (nim, nama, program_studi, semester) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sssi", $_POST["nim"], $_POST["nama"],
    $_POST["program_studi"], $_POST["semester"]);
mysqli_stmt_execute($stmt);
```

**tambah.php sesudah (validasi, cek NIM ganda, status):**

```
$error = validasi_mahasiswa($nim, $nama, $prodi, $semester, $status, $daftar_prodi);

if (!$error) {
    $cek = mysqli_prepare($koneksi, "SELECT id FROM mahasiswa WHERE nim = ?");
    mysqli_stmt_bind_param($cek, "s", $nim);
    mysqli_stmt_execute($cek);
    mysqli_stmt_store_result($cek);
    if (mysqli_stmt_num_rows($cek) > 0) {
        $error[] = "NIM " . $nim . " sudah terdaftar.";
    }
    mysqli_stmt_close($cek);
}

if (!$error) {
    $smt = (int) $semester;
    $stmt = mysqli_prepare($koneksi,
        "INSERT INTO mahasiswa (nim, nama, program_studi, semester, status) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssis", $nim, $nama, $prodi, $smt, $status);
    mysqli_stmt_execute($stmt);
}
```

**koneksi.php (fungsi validasi yang ditambahkan):**

```
function validasi_mahasiswa($nim, $nama, $prodi, $semester, $status, $daftar_prodi)
{
    $error = [];
    if (!preg_match("/^[0-9]{12}$/", $nim)) {
        $error[] = "NIM wajib 12 digit angka.";
    }
    if (!preg_match("/^[A-Za-z .'-]{3,100}$/", $nama)) {
        $error[] = "Nama 3-100 karakter, hanya huruf, spasi, titik, ...";
    }
    if (!in_array($prodi, $daftar_prodi, true)) {
        $error[] = "Program studi tidak valid.";
    }
    if (!ctype_digit($semester) || (int) $semester < 1 || (int) $semester > 14) {
        $error[] = "Semester harus angka 1 sampai 14.";
    }
    if ($status !== "aktif" && $status !== "tidak aktif") {
        $error[] = "Status tidak valid.";
    }
    return $error;
}
```

### d. Pembuktian fitur berjalan

Kedua fitur diuji pada server PHP dengan database MariaDB (hasil lengkap pada bab 7, skenario 5, 6, 7, 8, dan 9). Contoh: pencarian "andi" mengembalikan 1 data; filter Sistem Informasi dengan urutan nama menampilkan Dewi Lestari lalu Siti Rahmawati; NIM "ABC" dan semester 99 ditolak; NIM 231011400101 ditolak karena sudah terdaftar; mengubah status menjadi tidak aktif menambah hitungan kartu "Tidak aktif".

### e. Komentar identitas

Komentar identitas `Kelas_UAS_07TPLE007_Hendra_Agus_Nugroho` tetap ada di baris paling atas seluruh file PHP, serta pada file CSS, JS, dan SQL.


## 6. Analisis Debugging Program

Tiga kondisi berikut direproduksi langsung pada aplikasi, bukan sekadar teori.

### Kesalahan 1: Data tidak berhasil disimpan (NIM duplikat)

- **Penyebab:** kolom `nim` UNIQUE. INSERT dengan NIM 231011400101 yang sudah ada ditolak MySQL: `ERROR 1062 (23000): Duplicate entry '231011400101' for key 'nim'`. Tanpa pengecekan, pengguna tidak mendapat penjelasan.
- **Bagian yang diperbaiki:** `tambah.php` (dan `edit.php`). Ditambahkan SELECT pengecekan NIM sebelum INSERT dan pesan error yang jelas (kode pada bab 5.c).
- **Hasil perbaikan:** pengiriman NIM duplikat ditolak dengan pesan "NIM 231011400101 sudah terdaftar" dan jumlah data tetap 5.

### Kesalahan 2: Pencarian tidak menghasilkan data yang sesuai

- **Penyebab:** `LIKE` ditulis tanpa karakter wildcard %. `LIKE 'andi'` hanya cocok dengan nama yang persis "andi".
- **Sebelum:** `SELECT * FROM mahasiswa WHERE nama LIKE 'andi';` menghasilkan Empty set (0 baris).
- **Perbaikan:** wildcard ditambahkan di PHP, yaitu `$like = "%" . $kata . "%";` pada `index.php`.
- **Sesudah:** `... WHERE nama LIKE '%andi%';` menghasilkan 1 baris, Andi Pratama.

### Kesalahan 3: Data tidak terhapus

- **Penyebab:** `hapus.php` hanya menerima permintaan POST dengan `id` yang valid. Jika tombol Hapus bukan berupa form POST atau input hidden `id` hilang, ID bernilai 0 dan penghapusan dibatalkan. Hal ini terlihat saat `hapus.php?id=1` dibuka langsung lewat URL: muncul pesan "ID mahasiswa tidak valid, data tidak dihapus" dan jumlah data tetap 5.
- **Bagian yang diperbaiki:** tombol Hapus di `index.php` dibuat sebagai form `method="post"` dengan `<input type="hidden" name="id" value="...">`.
- **Hasil perbaikan:** klik Hapus mengirim `id` lewat POST, pesan "berhasil dihapus" muncul, dan baris hilang dari tabel. Menghapus lewat POST juga lebih aman dibanding link GET yang dapat terpicu tanpa sengaja.

## 7. Pengujian dan Pertanggungjawaban Program

Pengujian dijalankan pada PHP 8.3 (built-in server) dan MariaDB 10.11 melalui permintaan HTTP otomatis (curl); hasil di database diperiksa dengan query SELECT. Data awal berisi 5 mahasiswa.


| No | Fitur | Skenario | Hasil yang diharapkan | Hasil aktual | Status |
| --- | --- | --- | --- | --- | --- |
| 1 | Tambah | Input NIM 231011400505, Rina Wulandari, Manajemen, semester 2 | Data tersimpan | Pesan "berhasil disimpan"; baris ada di tabel | Berhasil |
| 2 | Tampil | Membuka halaman daftar | Data muncul | Tabel menampilkan 6 baris; kartu Jumlah data = 6 | Berhasil |
| 3 | Edit | Ubah nama menjadi Rina Wulandari Putri, prodi Sistem Informasi, semester 3 | Data berubah | Pesan "berhasil diubah"; database berisi nilai baru | Berhasil |
| 4 | Hapus | Hapus data Rina Wulandari Putri lewat POST | Data terhapus | Pesan "berhasil dihapus"; COUNT = 0 | Berhasil |
| 5 | Modifikasi: pencarian | Cari kata "andi" | Hanya Andi Pratama | 1 data: Andi Pratama | Berhasil |
| 6 | Modifikasi: filter dan urut | Filter Sistem Informasi, urut nama | Dewi Lestari lalu Siti Rahmawati | Urutan sesuai harapan | Berhasil |
| 7 | Modifikasi: validasi | Input NIM "ABC" dan semester 99 | Ditolak dengan pesan, data tidak masuk | Pesan error muncul; jumlah data tetap 5 | Berhasil |
| 8 | Modifikasi: NIM ganda | Input NIM 231011400101 (sudah ada) | Ditolak "sudah terdaftar" | Ditolak dengan pesan sesuai; jumlah data tetap 5 | Berhasil |
| 9 | Modifikasi: status | Ubah status menjadi tidak aktif | Status berubah, kartu Tidak aktif bertambah | Status tersimpan "tidak aktif"; kartu Tidak aktif = 2 | Berhasil |

Pengujian keamanan tambahan: pencarian dengan input `' OR '1'='1` menghasilkan 0 data (tidak terjadi SQL injection), dan nama berisi tag `<script>` ditolak oleh validasi.

### a. Jumlah pengujian berhasil dan gagal

- Total skenario: 9
- Berhasil: 9
- Gagal: 0

### b. Persentase keberhasilan

```
Persentase keberhasilan = (jumlah berhasil / total pengujian) x 100%
                        = (9 / 9) x 100%
                        = 100%
```

**Catatan pertanggungjawaban:** seluruh skenario berhasil pada lingkungan pengujian di atas. Pengujian belum dilakukan di browser dan XAMPP pada komputer pengguna; bila ada perbedaan hasil di sana, status pada tabel pengujian disesuaikan dengan hasil sebenarnya.

