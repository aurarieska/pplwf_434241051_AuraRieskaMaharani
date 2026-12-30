<?php
include_once("bootstrap.php");

if ($_POST['password'] !== $_POST['retype_password']) {
    Flash::set("Password dan Retype Password tidak cocok.");
    header("Location: registrasi.php");
    exit();
}

try {
    $db    = new DBconnection();
    $email = strtolower(trim($_POST['email']));

    $cek = $db->send_query('SELECT iduser FROM "user" WHERE email = $1', [$email]);
    if (count($cek->data) > 0) {
        Flash::set("Email tersebut sudah terdaftar.");
        header("Location: registrasi.php");
        exit();
    }

    $hash   = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $respon = $db->send_query(
        'INSERT INTO "user" (nama, email, password) VALUES ($1, $2, $3) RETURNING iduser',
        [$_POST['nama'], $email, $hash]
    );

    if ($respon->status) {
        $iduser = (int) $respon->data[0]['iduser'];
        $db->send_query(
            'INSERT INTO user_role (iduser, idrole, status) VALUES ($1, $2, TRUE)',
            [$iduser, (int) $_POST['idrole']]
        );
        Log::catat("REGISTRASI", ["email" => $email, "iduser" => $iduser]);
        Flash::set("Registrasi berhasil. ID pengguna: " . $iduser);
    } else {
        Flash::set("Registrasi gagal: " . $respon->message);
    }

    $db->close_connection();
} catch (DatabaseException $e) {
    Flash::set("Kesalahan database: " . $e->getMessage());
}

header("Location: registrasi.php");
exit();
