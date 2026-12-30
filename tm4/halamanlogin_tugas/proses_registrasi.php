<?php
include_once("bootstrap.php");
// Seluruh aturan validasi dipanggil dari class Validasi, sehingga tidak ada lagi
// pemeriksaan yang ditulis berulang di file ini. Urutannya dari yang paling ringan
// (tanpa database) ke yang paling berat; hanya kesalahan pertama yang disimpan.
$wajib = ['nama', 'email', 'password', 'retype_password', 'idrole'];
$error = null;

if (!Validasi::tidak_kosong($_POST, $wajib)) {
    $error = "Semua kolom wajib diisi.";
} elseif (!Validasi::email_valid(strtolower(trim($_POST['email'])))) {
    $error = "Format email tidak valid.";
} elseif (!Validasi::password_kuat($_POST['password'])) {
    $error = "Password minimal " . Validasi::PANJANG_MIN_PASSWORD . " karakter serta mengandung huruf dan angka.";
} elseif ($_POST['password'] !== $_POST['retype_password']) {
    $error = "Password dan Retype Password tidak cocok.";
}

if ($error !== null) {
    Flash::set($error);
    header("Location: registrasi.php");
    exit();
}
// ======================================================================

try {
    $db    = new DBconnection();
    $email = strtolower(trim($_POST['email']));

    $cek = $db->send_query('SELECT iduser FROM "user" WHERE email = $1', [$email]);
    if (count($cek->data) > 0) {
        Flash::set("Email tersebut sudah terdaftar.");
        header("Location: registrasi.php");
        exit();
    }

    $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // ==========================================
    // INSERT ke "user" dan INSERT ke user_role dijadikan satu kesatuan.
    // Jika salah satu gagal -> rollback, sehingga tidak ada user yang tersimpan tanpa role.
    $db->mulai_transaksi();

    $respon = $db->send_query(
        'INSERT INTO "user" (nama, email, password) VALUES ($1, $2, $3) RETURNING iduser',
        [trim($_POST['nama']), $email, $hash]
    );

    if (!$respon->status) {
        $db->rollback();
        Flash::set("Registrasi gagal: " . $respon->message);
    } else {
        $iduser = (int) $respon->data[0]['iduser'];
        $respon_role = $db->send_query(
            'INSERT INTO user_role (iduser, idrole, status) VALUES ($1, $2, TRUE)',
            [$iduser, (int) $_POST['idrole']]
        );

        if (!$respon_role->status) {
            // penetapan role gagal -> data user yang baru di-INSERT ikut dibatalkan
            $db->rollback();
            Log::catat("REGISTRASI", ["email" => $email, "status" => "ROLLBACK"]);
            Flash::set("Registrasi dibatalkan karena role gagal disimpan: " . $respon_role->message);
        } else {
            $db->commit();
            Log::catat("REGISTRASI", ["email" => $email, "iduser" => $iduser]);
            Flash::set("Registrasi berhasil. ID pengguna: " . $iduser);
        }
    }
    // ========================================================================

    $db->close_connection();
} catch (DatabaseException $e) {
    Flash::set("Kesalahan database: " . $e->getMessage());
}

header("Location: registrasi.php");
exit();
