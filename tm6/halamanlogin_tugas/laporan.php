<?php
// [Tugas 2] menampilkan LaporanUser dan LaporanPemilik melalui satu perulangan.
include_once("bootstrap.php");

try {
    $db = new DBconnection();
    $userModel = new UserModel($db);

    $daftar_laporan = [
        new LaporanUser($userModel),
        new LaporanPemilik(new PemilikModel($db), $userModel),
    ];

    // satu perulangan untuk dua class laporan yang berbeda
    foreach ($daftar_laporan as $laporan) {
        if ($laporan instanceof Laporan) {
            $laporan->cetak(); // header() -> isi() sesuai class -> footer()
        }
    }

    $db->close_connection();
} catch (DatabaseException $e) {
    echo "Kesalahan database: " . $e->getMessage();
}

$uji = new Laporan("Uji", $userModel);
// -> Fatal error: Cannot instantiate abstract class Laporan
