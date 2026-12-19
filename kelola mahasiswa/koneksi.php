<?php
/*
========================================
Nama file : Kelas_UAS_07TPLE007_Hendra_Agus_Nugroho.php
Nama mahasiswa: HENDRA AGUS NUGROHO
Tanggal uas : 19 Desember 2026
Kelas : 07TPLE007
========================================
*/
// Koneksi database dan fungsi bantu

$host     = "localhost";
$user     = "root";
$password = "";
$database = "db_mahasiswa_uas";

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, "utf8mb4");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$daftar_prodi = ["Teknik Informatika", "Sistem Informasi", "Teknik Industri", "Manajemen"];

function bersihkan($data)
{
    return trim($data);
}

function h($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, "UTF-8");
}

function set_pesan($teks, $tipe = "sukses")
{
    $_SESSION["pesan"] = $teks;
    $_SESSION["tipe_pesan"] = $tipe;
}

function tampil_pesan()
{
    if (empty($_SESSION["pesan"])) {
        return;
    }
    $kelas = (($_SESSION["tipe_pesan"] ?? "sukses") === "error") ? "pesan pesan-error" : "pesan pesan-sukses";
    echo '<div class="' . $kelas . '" role="alert">' . h($_SESSION["pesan"]) . "</div>";
    unset($_SESSION["pesan"], $_SESSION["tipe_pesan"]);
}

// Validasi input mahasiswa. Mengembalikan array pesan error (kosong = valid).
function validasi_mahasiswa($nim, $nama, $prodi, $semester, $status, $daftar_prodi)
{
    $error = [];
    if (!preg_match("/^[0-9]{12}$/", $nim)) {
        $error[] = "NIM wajib 12 digit angka.";
    }
    if (!preg_match("/^[A-Za-z .'-]{3,100}$/", $nama)) {
        $error[] = "Nama 3-100 karakter, hanya huruf, spasi, titik, apostrof, atau tanda hubung.";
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
