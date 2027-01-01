<?php
include_once("bootstrap.php");

$email    = $_POST['username'];
$password = $_POST['password'];
$ip       = $_SERVER['REMOTE_ADDR'] ?? '-';

try {
    $db = new DBconnection();
    $userModel = new UserModel($db);

    $user = $userModel->verifikasi($email, $password); // object User, Pemilik, Dokter, atau null
    $db->close_connection();

    if ($user === null) {
        Log::catat("LOGIN", ["email" => $email, "status" => "GAGAL", "ip" => $ip]);
        Flash::set("Email atau password tidak sesuai.");
        header("Location: login.php");
        exit();
    }

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['user'] = $user->get_user();       // isinya menyesuaikan class object
    $_SESSION['jenis_user'] = get_class($user);

    Log::catat("LOGIN", ["email" => $user->get_user()['email'], "status" => "SUKSES", "ip" => $ip]);
    header("Location: dashboard.php");
    exit();

// isting modul berhenti setelah exit() tanpa menutup blok try; ditambahkan catch
// agar tidak terjadi parse error dan kegagalan koneksi tetap ditampilkan sebagai flash message.
} catch (DatabaseException $e) {
    Flash::set("Kesalahan database: " . $e->getMessage());
    header("Location: login.php");
    exit();
}
