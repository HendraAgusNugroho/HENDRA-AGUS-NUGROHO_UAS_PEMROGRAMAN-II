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

// Penghapusan hanya diterima lewat POST (tombol Hapus di index.php)
$id = 0;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int) ($_POST["id"] ?? 0);
}

if ($id <= 0) {
    set_pesan("ID mahasiswa tidak valid, data tidak dihapus.", "error");
    header("Location: index.php");
    exit;
}

$cek = mysqli_prepare($koneksi, "SELECT nama FROM mahasiswa WHERE id = ?");
mysqli_stmt_bind_param($cek, "i", $id);
mysqli_stmt_execute($cek);
$mhs = mysqli_fetch_assoc(mysqli_stmt_get_result($cek));
mysqli_stmt_close($cek);

if (!$mhs) {
    set_pesan("Data mahasiswa tidak ditemukan.", "error");
    header("Location: index.php");
    exit;
}

$hapus = mysqli_prepare($koneksi, "DELETE FROM mahasiswa WHERE id = ?");
mysqli_stmt_bind_param($hapus, "i", $id);

if (mysqli_stmt_execute($hapus) && mysqli_stmt_affected_rows($hapus) > 0) {
    set_pesan("Data mahasiswa " . $mhs["nama"] . " berhasil dihapus.");
} else {
    set_pesan("Data gagal dihapus.", "error");
}

mysqli_stmt_close($hapus);
header("Location: index.php");
exit;
