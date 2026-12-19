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

/** @var mysqli $koneksi */
/** @var array<int, string> $daftar_prodi */

$judul_halaman = "Edit Mahasiswa";
$halaman_aktif = "index";
$error = [];

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int) ($_POST["id"] ?? 0);
}

if ($id <= 0) {
    set_pesan("ID mahasiswa tidak valid.", "error");
    header("Location: index.php");
    exit;
}

// Ambil data lama
$stmt = mysqli_prepare($koneksi, "SELECT nim, nama, program_studi, semester, status FROM mahasiswa WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$lama = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$lama) {
    set_pesan("Data mahasiswa tidak ditemukan.", "error");
    header("Location: index.php");
    exit;
}

$nim      = $lama["nim"];
$nama     = $lama["nama"];
$prodi    = $lama["program_studi"];
$semester = (string) $lama["semester"];
$status   = $lama["status"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nim      = bersihkan($_POST["nim"] ?? "");
    $nama     = bersihkan($_POST["nama"] ?? "");
    $prodi    = bersihkan($_POST["program_studi"] ?? "");
    $semester = bersihkan($_POST["semester"] ?? "");
    $status   = bersihkan($_POST["status"] ?? "aktif");

    $error = validasi_mahasiswa($nim, $nama, $prodi, $semester, $status, $daftar_prodi);

    // NIM tidak boleh sama dengan milik mahasiswa lain
    if (!$error) {
        $cek = mysqli_prepare($koneksi, "SELECT id FROM mahasiswa WHERE nim = ? AND id != ?");
        mysqli_stmt_bind_param($cek, "si", $nim, $id);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);
        if (mysqli_stmt_num_rows($cek) > 0) {
            $error[] = "NIM sudah digunakan mahasiswa lain.";
        }
        mysqli_stmt_close($cek);
    }

    if (!$error) {
        $smt = (int) $semester;
        $update = mysqli_prepare(
            $koneksi,
            "UPDATE mahasiswa SET nim = ?, nama = ?, program_studi = ?, semester = ?, status = ? WHERE id = ?"
        );
        mysqli_stmt_bind_param($update, "sssisi", $nim, $nama, $prodi, $smt, $status, $id);

        if (mysqli_stmt_execute($update)) {
            set_pesan("Data mahasiswa berhasil diubah.");
            header("Location: index.php");
            exit;
        }
        $error[] = "Data gagal diubah: " . mysqli_error($koneksi);
        mysqli_stmt_close($update);
    }
}

require "header.php";
?>
<section class="kartu kartu-edit">
    <div class="edit-heading">
        <span class="edit-kicker">Perbarui Informasi</span>
        <h2>Detail Mahasiswa</h2>
        <p>Periksa kembali data mahasiswa, lalu simpan perubahan dengan nyaman.</p>
    </div>
    <?php if ($error): ?>
        <div class="pesan pesan-error">
            <ul>
                <?php foreach ($error as $e): ?>
                    <li><?php echo h($e); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <form id="formMahasiswa" class="form-grid" method="post" action="edit.php?id=<?php echo $id; ?>" novalidate>
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <div class="field">
            <label for="nim">NIM (12 digit)</label>
            <input type="text" id="nim" name="nim" maxlength="12" value="<?php echo h($nim); ?>" required>
            <small>Masukkan 12 digit angka NIM.</small>
        </div>
        <div class="field">
            <label for="nama">Nama Mahasiswa</label>
            <input type="text" id="nama" name="nama" maxlength="100" value="<?php echo h($nama); ?>" required>
            <small>Gunakan nama lengkap mahasiswa.</small>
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
            <small>Pilih semester aktif dari 1 sampai 14.</small>
        </div>
        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="aktif" <?php echo $status === "aktif" ? "selected" : ""; ?>>Aktif</option>
                <option value="tidak aktif" <?php echo $status === "tidak aktif" ? "selected" : ""; ?>>Tidak aktif</option>
            </select>
        </div>
        <div class="form-aksi">
            <button class="btn btn-edit" type="submit">Simpan Perubahan</button>
            <a class="btn btn-abu btn-edit" href="index.php">Batal</a>
        </div>
    </form>
</section>
<?php require "footer.php"; ?>
