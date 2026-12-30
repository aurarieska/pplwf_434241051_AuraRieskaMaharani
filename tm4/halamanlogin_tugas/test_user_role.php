<?php
// menguji hapus_role() dan set_role_aktif() pada class User.
include_once("bootstrap.php");

function tampil(string $judul, User $user): void {
    echo "<b>{$judul}</b><br>";
    foreach ($user->get_daftar_role() as $r) {
        echo "- [{$r['idrole']}] {$r['nama_role']} : " . ($r['status'] ? "AKTIF" : "tidak aktif") . "<br>";
    }
    echo "Role aktif pada get_user(): " . $user->get_user()['role'] . "<br><br>";
}

$user = new User(1, "John Doe", "john@mail.com");
$user->set_role(new Role(1, "Admin", true));
$user->set_role(new Role(2, "Dokter", false));
$user->set_role(new Role(3, "Paramedis", false));
tampil("1. Kondisi awal", $user);

$user->set_role_aktif(2);
tampil("2. Setelah set_role_aktif(2)", $user);

$user->hapus_role(1);
tampil("3. Setelah hapus_role(1)", $user);

$user->hapus_role(2);
tampil("4. Setelah hapus_role(2) (role yang sedang aktif)", $user);

echo "set_role_aktif(9) untuk role yang tidak dimiliki : ";
var_dump($user->set_role_aktif(9));
echo "<br>hapus_role(9) untuk role yang tidak dimiliki     : ";
var_dump($user->hapus_role(9));
