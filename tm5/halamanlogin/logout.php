<?php
// Halaman logout (dibutuhkan alur Kegiatan 6): catat log -> hapus session -> flash -> kembali ke login.
include_once("bootstrap.php");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// email diambil sebelum session dihapus agar bisa dicatat ke log
$email = $_SESSION['user']['email'] ?? '-';
Log::catat("LOGOUT", ["email" => $email]);

session_unset();
session_destroy();

Flash::set("Anda berhasil logout.");
header("Location: login.php");
exit();
