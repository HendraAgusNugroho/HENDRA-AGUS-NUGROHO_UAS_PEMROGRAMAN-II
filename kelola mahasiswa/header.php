<?php
/*
========================================
Nama file : Kelas_UAS_07TPLE007_Hendra_Agus_Nugroho.php
Nama mahasiswa: HENDRA AGUS NUGROHO
Tanggal uas : 19 Desember 2026
Kelas : 07TPLE007
========================================
*/
if (!isset($judul_halaman)) {
    $judul_halaman = "Data Mahasiswa";
}
$halaman_aktif = $halaman_aktif ?? "index";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo h($judul_halaman); ?> | Data Mahasiswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <strong>Aplikasi Data Mahasiswa</strong>
        <div>
            <a class="<?php echo $halaman_aktif === 'index' ? 'aktif' : ''; ?>" href="index.php">Daftar Mahasiswa</a>
            <a class="<?php echo $halaman_aktif === 'tambah' ? 'aktif' : ''; ?>" href="tambah.php">Tambah Mahasiswa</a>
        </div>
    </nav>
    <main class="wrap">
        <h1><?php echo h($judul_halaman); ?></h1>
        <?php tampil_pesan(); ?>
