<?php
// File uji Kegiatan 4 langkah 3: membuktikan BaseModel tidak dapat dibentuk menjadi object.
include_once("bootstrap.php");

try {
    $model = new BaseModel(new DBconnection());
} catch (Error $e) {
    // Error (bukan Exception) dilempar PHP saat abstract class di-new
    echo "Error: " . $e->getMessage() . "<br>";
}

// pembanding: class turunan konkret tetap dapat dibentuk
try {
    $db = new DBconnection();
    $role = new RoleModel($db);
    echo get_class($role) . " berhasil dibentuk, tabel " . $role->nama_tabel()
        . " berisi " . count($role->find_all()) . " baris<br>";
    $db->close_connection();
} catch (DatabaseException $e) {
    echo "Kesalahan database: " . $e->getMessage();
}
