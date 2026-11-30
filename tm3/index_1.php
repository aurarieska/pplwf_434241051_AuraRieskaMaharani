<?php
// var_dump untuk print informasi lengkap tentang sebuah variabel meliputi tipe data, ukuran, dan nilai variabel
$nama   = "John Doe";     var_dump($nama);   echo "<br>"; 
$iduser = 123;            var_dump($iduser); echo "<br>"; 
$aktif  = true;           var_dump($aktif);  echo "<br>"; 
  
$saldo  = 3.14;           var_dump($saldo);  echo "<br>"; 
$saldo  = "hello";        var_dump($saldo);          // variabel yang sama, tipe data berubah 
// ketika suatu variabel dioverwrite dengan value yang tipe datanya berbeda maka tipe datanya akan berubah 
// sesuai dengan tipe data dari nilai variabel terbaru
// Hal ini dapat terjadi karena PHP menggunakan tipe data dinamis,
// sehingga tipe data variabel tidak perlu ditentukan secara eksplisit saat deklarasi.
?> 
