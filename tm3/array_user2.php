
<?php

// MULTIDIMENSIONAL ARRAY DENGAN KEY TERTENTU
// Format umum:
// $namaVariabel = array(
// array("namaKey1" => "nilaiKey1"), 
// array("namaKey1" => "nilaiKey2"));

// Level pertama menggunakan alamat email sebagai identitas pengguna.
// Setiap email memiliki associative array yang menyimpan detail pengguna.

$daftar_user = array(
    "john@mail.com" => array(
        "nama" => "John Doe",
        "role" => "Admin"
    ),

    "siti@mail.com" => array(
        "nama" => "Siti Aminah",
        "role" => "Dokter"
    )
);

// Menampilkan seluruh struktur array beserta key dan value.
print_r($daftar_user);

// Mengakses data berdasarkan dua tingkat key:
// ["siti@mail.com"] mengambil data pengguna Siti.
// ["nama"] mengambil nilai nama dari data pengguna tersebut.
echo $daftar_user["siti@mail.com"]["nama"]; // Siti Aminah

?>
