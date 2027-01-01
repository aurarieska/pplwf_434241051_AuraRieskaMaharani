<?php
// [Tugas 1] uji update() dan delete() pada seluruh class turunan BaseModel, termasuk kasus gagal.
include_once("bootstrap.php");

/*
 * tampil()
 * Flow   : terima label + Respon -> cetak status (BERHASIL/GAGAL) dan pesan
 * Logic  : operator ternary mengubah bool status menjadi teks.
 * Kenapa : semua hasil uji dicetak dengan format yang sama agar mudah dibaca di laporan.
 * Return : void
 */
function tampil(string $label, Respon $respon): void {
    echo $label . " -> " . ($respon->status ? "BERHASIL" : "GAGAL") . ": " . $respon->message . "<br>";
}

try {
    $db = new DBconnection();
    $userModel = new UserModel($db);
    $roleModel = new RoleModel($db);
    $pemilikModel = new PemilikModel($db);

    echo "<b>0. Pemeriksaan kontrak</b><br>";
    foreach ([$userModel, $roleModel, $pemilikModel] as $model) {
        echo get_class($model) . " : Crudable=" . ($model instanceof Crudable ? "ya" : "tidak")
            . ", punya update()=" . (method_exists($model, 'update') ? "ya" : "tidak")
            . ", punya delete()=" . (method_exists($model, 'delete') ? "ya" : "tidak") . "<br>";
    }

    // bersihkan data uji dari eksekusi sebelumnya agar file aman dijalankan ulang
    $lama = $userModel->find_by_email('uji.tugas@mail.com');
    if ($lama !== null) {
        $userModel->delete((int) $lama['iduser']);
    }

    echo "<br><b>1. RoleModel</b><br>";
    $idrole = (int) $roleModel->insert(['nama_role' => 'Role Uji'])->data[0]['idrole'];
    tampil("update($idrole) nama_role = 'Role Uji Diubah'", $roleModel->update($idrole, ['nama_role' => 'Role Uji Diubah']));
    echo "find_by_id($idrole) -> " . $roleModel->find_by_id($idrole)['nama_role'] . "<br>";
    tampil("delete($idrole)", $roleModel->delete($idrole));
    tampil("update(9999) [id tidak ada]", $roleModel->update(9999, ['nama_role' => 'X']));
    tampil("delete(1) [role masih dipakai user]", $roleModel->delete(1));

    echo "<br><b>2. UserModel</b><br>";
    $iduser = (int) $userModel->insert([
        'nama' => 'User Uji', 'email' => 'uji.tugas@mail.com', 'password' => 'uji123'
    ])->data[0]['iduser'];
    $userModel->simpan_role_aktif($iduser, 4);
    tampil("update($iduser) nama = 'User Uji Diubah'", $userModel->update($iduser, [
        'nama' => 'User Uji Diubah', 'email' => 'UJI.TUGAS@mail.com'
    ]));
    $baris = $userModel->find_by_id($iduser);
    echo "find_by_id($iduser) -> {$baris['nama']} / {$baris['email']}<br>";
    echo "login dengan password lama tetap bisa? "
        . ($userModel->verifikasi('uji.tugas@mail.com', 'uji123') !== null ? "ya" : "tidak") . "<br>";
    tampil("update($iduser) email bentrok dengan user lain", $userModel->update($iduser, [
        'nama' => 'User Uji Diubah', 'email' => $userModel->find_all()[0]['email']
    ]));

    echo "<br><b>3. PemilikModel</b><br>";
    $idpemilik = (int) $pemilikModel->insert([
        'no_wa' => '089900001111', 'alamat' => 'Jl. Uji 1', 'iduser' => $iduser
    ])->data[0]['idpemilik'];
    tampil("update($idpemilik) alamat = 'Jl. Uji Baru 2'", $pemilikModel->update($idpemilik, [
        'no_wa' => '089900002222', 'alamat' => 'Jl. Uji Baru 2'
    ]));
    $p = $pemilikModel->find_by_id($idpemilik);
    echo "find_by_id($idpemilik) -> {$p['no_wa']} / {$p['alamat']}<br>";
    tampil("delete(9999) [id tidak ada]", $pemilikModel->delete(9999));

    echo "<br><b>4. Hapus user (cascade ke user_role dan pemilik)</b><br>";
    tampil("UserModel delete($iduser)", $userModel->delete($iduser));
    echo "data pemilik $idpemilik setelah user dihapus -> "
        . ($pemilikModel->find_by_id($idpemilik) === null ? "ikut terhapus" : "masih ada") . "<br>";
    tampil("UserModel delete($iduser) [kedua kali]", $userModel->delete($iduser));

    $db->close_connection();
} catch (DatabaseException $e) {
    echo "Kesalahan database: " . $e->getMessage();
}
