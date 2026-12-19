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

$judul_halaman = "Daftar Mahasiswa";
$halaman_aktif = "index";

// Parameter pencarian, filter, dan pengurutan
$kata   = bersihkan($_GET["q"] ?? "");
$prodi  = bersihkan($_GET["prodi"] ?? "");
$urut   = bersihkan($_GET["urut"] ?? "nama");

$kolom_urut = ["nama", "nim", "semester", "program_studi"];
if (!in_array($urut, $kolom_urut, true)) {
    $urut = "nama";
}

$sql = "SELECT id, nim, nama, program_studi, semester, status FROM mahasiswa WHERE 1=1";
$tipe = "";
$param = [];

if ($kata !== "") {
    $sql .= " AND (nama LIKE ? OR nim LIKE ?)";
    $like = "%" . $kata . "%";
    $tipe .= "ss";
    $param[] = $like;
    $param[] = $like;
}
if ($prodi !== "") {
    $sql .= " AND program_studi = ?";
    $tipe .= "s";
    $param[] = $prodi;
}
$sql .= " ORDER BY " . $urut . " ASC";

$stmt = mysqli_prepare($koneksi, $sql);
if ($tipe !== "") {
    mysqli_stmt_bind_param($stmt, $tipe, ...$param);
}
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

$data = [];
$jumlah_aktif = 0;
while ($baris = mysqli_fetch_assoc($hasil)) {
    $data[] = $baris;
    if ($baris["status"] === "aktif") {
        $jumlah_aktif++;
    }
}
$jumlah = count($data);

require "header.php";
?>
<section class="ringkasan">
    <div><span>Jumlah data</span><strong><?php echo $jumlah; ?></strong></div>
    <div><span>Aktif</span><strong><?php echo $jumlah_aktif; ?></strong></div>
    <div><span>Tidak aktif</span><strong><?php echo $jumlah - $jumlah_aktif; ?></strong></div>
</section>

<section class="kartu">
    <form class="filter" method="get" action="index.php">
        <div class="field grow">
            <label for="q">Cari nama / NIM</label>
            <input type="text" id="q" name="q" value="<?php echo h($kata); ?>" placeholder="Contoh: andi atau 2310114">
        </div>
        <div class="field">
            <label for="prodi">Program studi</label>
            <select id="prodi" name="prodi">
                <option value="">Semua</option>
                <?php foreach ($daftar_prodi as $p): ?>
                    <option value="<?php echo h($p); ?>" <?php echo $prodi === $p ? "selected" : ""; ?>><?php echo h($p); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="urut">Urutkan</label>
            <select id="urut" name="urut">
                <option value="nama" <?php echo $urut === "nama" ? "selected" : ""; ?>>Nama</option>
                <option value="nim" <?php echo $urut === "nim" ? "selected" : ""; ?>>NIM</option>
                <option value="semester" <?php echo $urut === "semester" ? "selected" : ""; ?>>Semester</option>
                <option value="program_studi" <?php echo $urut === "program_studi" ? "selected" : ""; ?>>Program studi</option>
            </select>
        </div>
        <button class="btn" type="submit">Terapkan</button>
        <a class="btn btn-abu" href="index.php">Reset</a>
    </form>

    <div class="tabel-wrap">
        <table>
            <thead>
                <tr><th>No</th><th>NIM</th><th>Nama</th><th>Program Studi</th><th>Semester</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            <?php if ($jumlah === 0): ?>
                <tr><td colspan="7" class="kosong">Data mahasiswa tidak ditemukan.</td></tr>
            <?php else: ?>
                <?php foreach ($data as $i => $mhs): ?>
                <tr>
                    <td><?php echo $i + 1; ?></td>
                    <td><?php echo h($mhs["nim"]); ?></td>
                    <td><?php echo h($mhs["nama"]); ?></td>
                    <td><?php echo h($mhs["program_studi"]); ?></td>
                    <td><?php echo h($mhs["semester"]); ?></td>
                    <td><?php echo h($mhs["status"]); ?></td>
                    <td class="aksi">
                        <a class="btn btn-kecil" href="edit.php?id=<?php echo (int) $mhs["id"]; ?>">Edit</a>
                        <form class="inline" method="post" action="hapus.php"
                              data-konfirmasi-hapus="Hapus data <?php echo h($mhs["nama"]); ?>?">
                            <input type="hidden" name="id" value="<?php echo (int) $mhs["id"]; ?>">
                            <button class="btn btn-kecil btn-abu" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require "footer.php"; ?>
