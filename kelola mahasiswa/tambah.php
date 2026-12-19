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

$judul_halaman = "Tambah Mahasiswa";
$halaman_aktif = "tambah";
$error = [];

$nim = "";
$nama = "";
$prodi = "";
$semester = "";
$status = "aktif";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nim      = bersihkan($_POST["nim"] ?? "");
    $nama     = bersihkan($_POST["nama"] ?? "");
    $prodi    = bersihkan($_POST["program_studi"] ?? "");
    $semester = bersihkan($_POST["semester"] ?? "");
    $status   = bersihkan($_POST["status"] ?? "aktif");

    $error = validasi_mahasiswa($nim, $nama, $prodi, $semester, $status, $daftar_prodi);

    // Cek NIM ganda sebelum INSERT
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
        $stmt = mysqli_prepare(
            $koneksi,
            "INSERT INTO mahasiswa (nim, nama, program_studi, semester, status) VALUES (?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "sssis", $nim, $nama, $prodi, $smt, $status);

        if (mysqli_stmt_execute($stmt)) {
            set_pesan("Data mahasiswa berhasil disimpan.");
            header("Location: index.php");
            exit;
        }
        $error[] = "Data gagal disimpan: " . mysqli_error($koneksi);
        mysqli_stmt_close($stmt);
    }
}

require "header.php";
?>
<section class="kartu">
    <p>Lengkapi semua kolom, lalu tekan Simpan Data.</p>
    <?php if ($error): ?>
        <div class="pesan pesan-error">
            <ul>
                <?php foreach ($error as $e): ?>
                    <li><?php echo h($e); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <form id="formMahasiswa" class="form-grid" method="post" action="tambah.php" novalidate>
        <div class="field">
            <label for="nim">NIM (12 digit)</label>
            <input type="text" id="nim" name="nim" maxlength="12" value="<?php echo h($nim); ?>" required>
        </div>
        <div class="field">
            <label for="nama">Nama Mahasiswa</label>
            <input type="text" id="nama" name="nama" maxlength="100" value="<?php echo h($nama); ?>" required>
        </div>
        <div class="field">
            <label for="program_studi">Program Studi</label>
            <select id="program_studi" name="program_studi" required>
                <option value="">-- pilih --</option>
                <?php foreach ($daftar_prodi as $p): ?>
                    <option value="<?php echo h($p); ?>" <?php echo $prodi === $p ? "selected" : ""; ?>><?php echo h($p); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="semester">Semester (1-14)</label>
            <input type="number" id="semester" name="semester" min="1" max="14" value="<?php echo h($semester); ?>" required>
        </div>
        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="aktif" <?php echo $status === "aktif" ? "selected" : ""; ?>>Aktif</option>
                <option value="tidak aktif" <?php echo $status === "tidak aktif" ? "selected" : ""; ?>>Tidak aktif</option>
            </select>
        </div>
        <div class="form-aksi">
            <button class="btn" type="submit">Simpan Data</button>
            <a class="btn btn-abu" href="index.php">Batal</a>
        </div>
    </form>
</section>
<?php require "footer.php"; ?>
