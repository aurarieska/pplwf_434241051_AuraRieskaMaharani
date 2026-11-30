
<?php

// MULTIDIMENSIONAL ARRAY DENGAN KEY DEFAULT
// Format umum:
// $namaVariabel = array(
// "namaKey1" => array("namaKey2" => "nilaiKey1"), 
// "namaKey3" => array("namaKey2" => "nilaiKey2"));

// Level pertama menggunakan indeks angka otomatis (0, 1, 2, dst.).
// Setiap indeks menyimpan associative array berisi detail pengguna.

$daftar_user = array(
    array(
        "nama"  => "John Doe",
        "email" => "john@mail.com",
        "role"  => "Admin"
    ),

    array(
        "nama"  => "Siti Aminah",
        "email" => "siti@mail.com",
        "role"  => "Dokter"
    )
);
?>

<!-- Membuat tabel untuk menampilkan data user -->
<table border="1" cellpadding="8" cellspacing="0">
    <!-- TR : Membuat satu baris pada tabel -->
    <tr>
        <!-- TH : Membuat judul kolom tabel -->
        <th>No</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Role</th>
    </tr>

    <?php
    // FOREACH: Melakukan perulangan untuk mengambil data user satu per satu
    // $daftar_user = Array yang berisi kumpulan data user
    // $index = Menyimpan indeks atau posisi data dalam array
    // $user = Menyimpan isi data user pada setiap perulangan
    foreach ($daftar_user as $index => $user) {
    ?> // menutup php karena berikutnya adalah html uhntuk menampilkan data bukan logic php
        <!-- Membuat baris baru untuk setiap data user -->
        <tr>
            <!-- TD (Table Data): Membuat kolom untuk menampilkan nomor urut -->
            <!-- $index + 1: Agar nomor dimulai dari 1, bukan 0 -->
            <td><?= $index + 1 ?></td>

            <!-- Menampilkan nilai dari key "nama" pada array $user -->
            <td><?= $user["nama"] ?></td>

            <!-- Menampilkan nilai dari key "email" pada array $user -->
            <td><?= $user["email"] ?></td>

            <!-- Menampilkan nilai dari key "role" pada array $user -->
            <td><?= $user["role"] ?></td>
        </tr>
    <?php
    } // menutup foreach
    ?>

</table>
