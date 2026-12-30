
<?php
    include_once("fungsi_lib.php");

    // Memulai session agar data pengguna yang sedang login dapat diakses.
    mulai_session();

    // Mengambil email pengguna sebelum session dihapus untuk dicatat ke log.
    $email = $_SESSION['user']['email'] ?? '';

    // Mencatat aktivitas logout ke file log.
     catat_log("LOGOUT", ["email" => $email]);

    // Menghapus seluruh data session pengguna.
    session_unset();
    session_destroy();

    // Mengarahkan pengguna kembali ke halaman login.
    session_start();
    $_SESSION['flash_message'] = "Anda berhasil logout.";

    header("Location: login.php");
    exit;
?>

