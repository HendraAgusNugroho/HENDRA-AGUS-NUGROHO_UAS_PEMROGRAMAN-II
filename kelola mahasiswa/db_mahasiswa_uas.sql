-- ========================================
-- Nama file : Kelas_UAS_07TPLE007_Hendra_Agus_Nugroho.php
-- Nama mahasiswa: HENDRA AGUS NUGROHO
-- Tanggal uas : 19 Desember 2026
-- Kelas : 07TPLE007
-- ========================================

CREATE DATABASE IF NOT EXISTS db_mahasiswa_uas
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE db_mahasiswa_uas;

DROP TABLE IF EXISTS mahasiswa;

CREATE TABLE mahasiswa (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    nim            VARCHAR(12)  NOT NULL UNIQUE,
    nama           VARCHAR(100) NOT NULL,
    program_studi  VARCHAR(50)  NOT NULL,
    semester       TINYINT UNSIGNED NOT NULL,
    status         ENUM('aktif', 'tidak aktif') NOT NULL DEFAULT 'aktif'
);

INSERT INTO mahasiswa (nim, nama, program_studi, semester, status) VALUES
('231011400331', 'Hendra Agus Nugroho', 'Teknik Informatika', 5, 'aktif'),
('231011400101', 'Andi Pratama',        'Teknik Informatika', 5, 'aktif'),
('231011400202', 'Siti Rahmawati',      'Sistem Informasi',   3, 'aktif'),
('231011400303', 'Budi Santoso',        'Teknik Informatika', 7, 'tidak aktif'),
('231011400404', 'Dewi Lestari',        'Sistem Informasi',   3, 'aktif');
