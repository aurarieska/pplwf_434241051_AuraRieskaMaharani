<?php
// Proses registrasi: cek password -> cek email -> insert user -> simpan role -> (opsional) insert pemilik.
include_once("bootstrap.php");

if ($_POST['password'] !== $_POST['retype_password']) {
    Flash::set("Password dan Retype Password tidak cocok.");
    header("Location: registrasi.php");
    exit();
}

try {
    $db = new DBconnection();
    $userModel = new UserModel($db);
    $pemilikModel = new PemilikModel($db);

    if ($userModel->find_by_email($_POST['email']) !== null) {
        Flash::set("Email tersebut sudah terdaftar.");
        header("Location: registrasi.php");
        exit();
    }

    $respon = $userModel->insert($_POST);
    if ($respon->status) {
        $iduser = (int) $respon->data[0]['iduser'];
        $userModel->simpan_role_aktif($iduser, (int) $_POST['idrole']);

        // data pemilik bersifat opsional
        if (trim($_POST['no_wa'] ?? '') !== '' && trim($_POST['alamat'] ?? '') !== '') {
            $pemilikModel->insert([
                'no_wa'  => trim($_POST['no_wa']),
                'alamat' => trim($_POST['alamat']),
                'iduser' => $iduser,
            ]);
        }
        Log::catat("REGISTRASI", ["email" => strtolower(trim($_POST['email'])), "iduser" => $iduser]);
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
