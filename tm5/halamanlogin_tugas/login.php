<?php
// Halaman form login untuk menguji verifikasi() versi tugas (akun dibuat lewat test_tugas1_dokter.php
// atau registrasi pada folder kegiatan, karena keduanya memakai database yang sama).
include_once("bootstrap.php");
?>

<!DOCTYPE html>
<html lang="id">
<head><title>Halaman Login</title></head>
<body>
    <h1>Halaman Login</h1>
    <?php Flash::tampilkan(); ?>

    <form action="login_post.php" method="post">
        <input type="text" name="username" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" value="Login">
    </form>
</body>
</html>
