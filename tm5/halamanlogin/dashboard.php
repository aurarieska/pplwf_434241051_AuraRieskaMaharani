<?php
include_once("bootstrap.php");

// $_SESSION['user'] ditulis lengkap agar $user terisi dan halaman tidak bisa dibuka sebelum login.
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
<!-- bris Email ditambahkan agar tampilan sama dengan contoh output modul -->
<p>Email : <?= $user['email'] ?></p>
<p>Role aktif : <strong><?= $user['role'] ?></strong></p>
<p>Jenis akun : <?= $_SESSION['jenis_user'] ?? 'User' ?></p>
<?php if (isset($user['no_wa'])) { ?>
    <p>No. WhatsApp : <?= $user['no_wa'] ?></p>
    <p>Alamat : <?= $user['alamat'] ?></p>
<?php } ?>
<p><?= Konfigurasi::APP_NAME ?> versi <?= Konfigurasi::VERSI ?></p>
<a href="logout.php">Logout</a>
