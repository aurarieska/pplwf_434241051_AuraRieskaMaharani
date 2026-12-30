<?php
include_once("bootstrap.php");

// dilengkapi dengan pemeriksaan session untuk mengetahui apakah sebelumnya sudah login atau blm untuk mengatur hak akses pada dashboard
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user'])) {
    Flash::set("Silakan login terlebih dahulu.");
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
Log::catat("AKSES", [
    "email"  => $user['email'],
    "method" => $_SERVER['REQUEST_METHOD'],
    "url"    => $_SERVER['REQUEST_URI']
]);
?>

<h1>Selamat datang, <?= $user['nama'] ?></h1>
<p>Role aktif : <strong><?= $user['role'] ?></strong></p>
<p><?= Konfigurasi::APP_NAME ?> versi <?= Konfigurasi::VERSI ?></p>
<a href="logout.php">Logout</a>
