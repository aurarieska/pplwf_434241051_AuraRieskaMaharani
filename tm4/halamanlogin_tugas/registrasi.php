<?php
include_once("bootstrap.php");

// [PENYESUAIAN] Listing modul langsung memakai $daftar_role pada <select>, tetapi variabel
// tersebut belum pernah diisi di registrasi.php sehingga muncul warning "Undefined variable".
// Pengisiannya diambil dari opsi_role.php (Kegiatan 5) tanpa mengubah logikanya.
try {
    $daftar_role = Role::get_opsi_role();
} catch (DatabaseException $e) {
    die("Kesalahan database: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="id">
<head><title>Registrasi</title></head>
<body>
    <h1>Halaman Registrasi</h1>

    <!-- registrasi.php dan login.php: pemanggilan flash message -->
    <?php Flash::tampilkan(); ?>

    <form action="proses_registrasi.php" method="POST">
        <label>Nama:</label>            <input type="text" name="nama" required><br><br>
        <label>Email:</label>           <input type="email" name="email" required><br><br>
        <label>Password:</label>        <input type="password" name="password" required><br><br>
        <label>Retype Password:</label> <input type="password" name="retype_password" required><br><br>

        <!-- registrasi.php: pilihan role diambil langsung dari database -->
        <label>Role:</label>
        <select name="idrole" required>
            <?php foreach ($daftar_role as $role) { $data = $role->get_data(); ?>
                <option value="<?= $data['idrole'] ?>"><?= $data['nama_role'] ?></option>
            <?php } ?>
        </select><br><br>

        <input type="submit" value="Daftar">
    </form>
    <p>Sudah punya akun? <a href="login.php">Login</a></p>
</body>
</html>
