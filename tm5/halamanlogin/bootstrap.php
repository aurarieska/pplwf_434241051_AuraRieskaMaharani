<?php
/*
 * spl_autoload_register(function ...)
 * Flow   : terima nama class -> susun path model/namaclass.php -> cek file ada -> include file
 * Logic  : strtolower() menyamakan nama class (UserModel) dengan nama file (usermodel.php);
 *          __DIR__ membuat path tetap benar walaupun halaman dipanggil dari folder lain.
 * Kenapa : class turunan (Pemilik, UserModel, dst.) bergantung pada class induk; autoload memuat
 *          induk dan turunan sesuai kebutuhan tanpa deretan include_once di setiap halaman.
 * Return : void
 */
spl_autoload_register(function (string $nama_class) {
    $file = __DIR__ . "/model/" . strtolower($nama_class) . ".php";
    if (file_exists($file)) {
        include_once($file);
    }
});
