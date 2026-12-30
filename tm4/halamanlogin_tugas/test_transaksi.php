<?php
// TUGAS MODUL NO. 2: membuktikan rollback.
// INSERT user berhasil, tetapi INSERT user_role sengaja memakai idrole 999 yang tidak ada
// pada table role (melanggar foreign key) sehingga gagal. Karena keduanya berada dalam satu
// transaksi, data user yang sudah di-INSERT ikut dibatalkan.
include_once("bootstrap.php");

$email = "uji.transaksi@mail.com";

try {
    $db = new DBconnection();

    $db->mulai_transaksi();
    echo "BEGIN<br>";

    $r1 = $db->send_query(
        'INSERT INTO "user" (nama, email, password) VALUES ($1, $2, $3) RETURNING iduser',
        ["Uji Transaksi", $email, password_hash("rahasia123", PASSWORD_DEFAULT)]
    );
    echo "INSERT user      : " . ($r1->status ? "berhasil, iduser = " . $r1->data[0]['iduser'] : $r1->message) . "<br>";

    $r2 = $db->send_query(
        'INSERT INTO user_role (iduser, idrole, status) VALUES ($1, $2, TRUE)',
        [(int) $r1->data[0]['iduser'], 999]
    );
    echo "INSERT user_role : " . ($r2->status ? "berhasil" : "gagal -> " . $r2->message) . "<br>";

    if ($r1->status && $r2->status) {
        $db->commit();
        echo "COMMIT<br>";
    } else {
        $db->rollback();
        echo "ROLLBACK<br>";
    }

    // cek ulang setelah transaksi selesai
    $cek = $db->send_query('SELECT iduser FROM "user" WHERE email = $1', [$email]);
    echo "<br>Jumlah user dengan email {$email} setelah transaksi: " . count($cek->data);

    $db->close_connection();
} catch (DatabaseException $e) {
    echo "Kesalahan database: " . $e->getMessage();
}
