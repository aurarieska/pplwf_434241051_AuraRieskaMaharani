
<?php

// ASSOCIATIVE ARRAY
// Format umum:
// $namaVariabel = array(
// "namaKey1" => "nilaiKey1", 
// "namaKey2" => "nilaiKey2");

// Setiap elemen memiliki pasangan key => value.
// Key digunakan sebagai identitas untuk mengakses suatu nilai.

$user = array(
    "iduser" => 1,                  
    "nama"   => "John Doe",         
    "email"  => "john@mail.com",    
    "role"   => "Admin"             
);

// Mengakses nilai menggunakan key, bukan indeks angka.
echo $user["nama"]; // John Doe

// var_dump() menampilkan key, tipe data, panjang, dan nilai setiap elemen.
var_dump($user);

?>
