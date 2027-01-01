<?php
// find_all() pada UserModel (hasil overriding) tidak memuat kolom password.
include_once("bootstrap.php");
$nl = (PHP_SAPI === 'cli') ? PHP_EOL : "<br>";

try {
    $db = new DBconnection();
    $userModel = new UserModel($db);
    $roleModel = new RoleModel($db);

    $users = $userModel->find_all();   // versi UserModel (overriding)
    $roles = $roleModel->find_all();   // versi BaseModel (tidak di-override)

    echo "UserModel::find_all() -> " . count($users) . " baris, kolom: "
        . implode(", ", array_keys($users[0] ?? [])) . $nl;
    echo "  memuat password? " . (isset($users[0]['password']) ? "YA" : "TIDAK") . $nl;
    echo "RoleModel::find_all() -> " . count($roles) . " baris, kolom: "
        . implode(", ", array_keys($roles[0] ?? [])) . $nl;

    // find_by_email() tetap memuat password karena dibutuhkan verifikasi() saat login
    $satu = $userModel->find_by_email($users[0]['email'] ?? '');
    echo "find_by_email() memuat password? " . (isset($satu['password']) ? "YA (untuk login)" : "TIDAK") . $nl;

    foreach ($users as $u) {
        echo "  " . json_encode($u) . $nl;
    }
    $db->close_connection();
} catch (DatabaseException $e) {
    echo "Kesalahan database: " . $e->getMessage() . $nl;
}
