<?php
// [PENYESUAIAN] Modul tidak memberi listing logout.php, tetapi alur logout diuji pada
// poin 10 Kegiatan 6. logout.php dibuat memakai class Log dan Flash agar sejalan
// dengan halaman lain: catat log -> hapus session -> simpan flash -> kembali ke login.
include_once("bootstrap.php");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Mengambil email pengguna sebelum session dihapus untuk dicatat ke log.
$email = $_SESSION['user']['email'] ?? '-';
Log::catat("LOGOUT", ["email" => $email]);

// Menghapus seluruh data session pengguna.
session_unset();
session_destroy();

// Flash::set() memulai session baru untuk menitipkan pesan logout.
Flash::set("Anda berhasil logout.");
header("Location: login.php");
exit();
