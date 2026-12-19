/*
========================================
Nama file : Kelas_UAS_07TPLE007_Hendra_Agus_Nugroho.php
Nama mahasiswa: HENDRA AGUS NUGROHO
Tanggal uas : 19 Desember 2026
Kelas : 07TPLE007
========================================
*/

document.addEventListener("DOMContentLoaded", function () {
    // Konfirmasi sebelum menghapus
    document.querySelectorAll("[data-konfirmasi-hapus]").forEach(function (form) {
        form.addEventListener("submit", function (event) {
            var pesan = form.getAttribute("data-konfirmasi-hapus") || "Hapus data ini?";
            if (!window.confirm(pesan)) {
                event.preventDefault();
            }
        });
    });

    // Validasi form tambah / edit
    var form = document.getElementById("formMahasiswa");
    if (!form) {
        return;
    }

    form.addEventListener("submit", function (event) {
        bersihkanError(form);
        var daftar = [];

        if (!/^[0-9]{12}$/.test(form.nim.value.trim())) {
            daftar.push({ field: "nim", pesan: "NIM wajib 12 digit angka." });
        }
        if (form.nama.value.trim().length < 3) {
            daftar.push({ field: "nama", pesan: "Nama minimal 3 karakter." });
        }
        if (form.program_studi.value === "") {
            daftar.push({ field: "program_studi", pesan: "Pilih program studi." });
        }
        var smt = parseInt(form.semester.value, 10);
        if (isNaN(smt) || smt < 1 || smt > 14) {
            daftar.push({ field: "semester", pesan: "Semester 1 sampai 14." });
        }

        if (daftar.length > 0) {
            event.preventDefault();
            daftar.forEach(function (item) {
                tampilkanError(form[item.field], item.pesan);
            });
        }
    });
});

function bersihkanError(form) {
    form.querySelectorAll(".pesan-error-field").forEach(function (el) { el.remove(); });
    form.querySelectorAll(".tidak-valid").forEach(function (el) { el.classList.remove("tidak-valid"); });
}

function tampilkanError(input, pesan) {
    if (!input) { return; }
    input.classList.add("tidak-valid");
    var info = document.createElement("small");
    info.className = "pesan-error-field";
    info.textContent = pesan;
    input.parentElement.appendChild(info);
}
