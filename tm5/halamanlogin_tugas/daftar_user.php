<?php
// Tugas 3: daftar seluruh pengguna beserta role aktif dan keterangan pemilik dalam satu perulangan.
include_once("bootstrap.php");

// daftar user hanya boleh dilihat pengguna yang sudah login
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user'])) {
    Flash::set("Silakan login terlebih dahulu.");
    header("Location: login.php");
    exit();
}

try {
    $db = new DBconnection();
    $daftar_pengguna = (new UserModel($db))->semua_pengguna(); // berisi object User, Pemilik, dan Dokter
    $db->close_connection();
} catch (DatabaseException $e) {
    die("Kesalahan database: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="id">
<head><title>Daftar User</title></head>
<body>
    <h1>Daftar User</h1>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>No</th><th>Nama</th><th>Email</th><th>Role Aktif</th>
            <th>Jenis Akun</th><th>Pemilik?</th><th>Keterangan</th>
        </tr>
        <?php $no = 1; foreach ($daftar_pengguna as $pengguna) {
            $data = $pengguna->get_user();   // hasil overriding sesuai class object ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($data['nama']) ?></td>
                <td><?= htmlspecialchars($data['email']) ?></td>
                <td><?= $data['role'] ?></td>
                <td><?= get_class($pengguna) ?></td>
                <td><?= ($pengguna instanceof Pemilik) ? 'Ya' : 'Bukan pemilik' ?></td>
                <td><?= htmlspecialchars((string) $pengguna) ?></td>  <!-- __toString() sesuai class -->
            </tr>
        <?php } ?>
    </table>
    <p>Jumlah pengguna: <?= count($daftar_pengguna) ?></p>
    <a href="dashboard.php">Kembali ke Dashboard</a>
</body>
</html>
