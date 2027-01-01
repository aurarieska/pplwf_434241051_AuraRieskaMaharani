<?php
include_once("bootstrap.php");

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
<p>Email : <?= $user['email'] ?></p>
<p>Role aktif : <strong><?= $user['role'] ?></strong></p>
<p>Jenis akun : <?= $_SESSION['jenis_user'] ?? 'User' ?></p>
<?php if (isset($user['no_wa'])) { ?>
    <p>No. WhatsApp : <?= $user['no_wa'] ?></p>
    <p>Alamat : <?= $user['alamat'] ?></p>
<?php } ?>
<?php if (isset($user['no_izin'])) { // Tugas 1: data tambahan hanya untuk object Dokter ?>
    <p>No. Izin Praktik : <?= $user['no_izin'] ?></p>
    <p>Spesialisasi : <?= $user['spesialisasi'] ?></p>
<?php } ?>
<p><?= Konfigurasi::APP_NAME ?> versi <?= Konfigurasi::VERSI ?></p>
<a href="daftar_user.php">Daftar User</a> | <a href="logout.php">Logout</a>
