<?php
/*
 * spl_autoload_register(function ...)
 * Flow   : terima nama class/interface -> susun path model/namaclass.php -> cek file ada -> include file
 * Logic  : strtolower() menyamakan nama (Crudable, UserModel) dengan nama file (crudable.php, usermodel.php);
 *          __DIR__ membuat path tetap benar walaupun halaman dipanggil dari folder lain.
 * Kenapa : autoload juga dipanggil untuk interface, sehingga Crudable dan Autentikasi ikut termuat
 *          saat BaseModel dan UserModel dimuat; tanpa itu instanceof dan implements gagal.
 * Return : void
 */
spl_autoload_register(function (string $nama_class) {
    $file = __DIR__ . "/model/" . strtolower($nama_class) . ".php";
    if (file_exists($file)) {
        include_once($file);
    }
});
