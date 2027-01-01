<?php
// Uji kasus berhasil seluruh method wajib Notification + find() untuk id yang tidak ada.
// Jalankan dari folder tm5/livecode: php tests/test_notification_crud.php
include_once(__DIR__ . "/../bootstrap.php");
$nl = (PHP_SAPI === 'cli') ? PHP_EOL : "<br>";

$email_uji = 'mingyuganteng@gmail.com'; // user pemilik notifikasi uji (ganti jika perlu)

try {
    // user_id diambil dari table "user" agar sesuai dengan database yang dipakai
    $db  = new DBconnection();
    $row = (new UserModel($db))->find_by_email($email_uji);
    $db->close_connection();
    if ($row === null) {
        exit("User $email_uji tidak ditemukan. Ganti \$email_uji dengan email yang ada." . $nl);
    }
    $userId = (int) $row['iduser'];
    echo "User uji: {$row['nama']} ($email_uji), iduser $userId" . $nl . $nl;

    // CREATE
    $n = Notification::create($userId, "Uji create", "Notifikasi dibuat oleh test_notification_crud.php");
    echo "[CREATE] create() -> " . get_class($n) . " id " . $n->getId() . $nl;
    echo "  getUserId(): " . $n->getUserId() . " | getTitle(): " . $n->getTitle() . $nl;
    echo "  getBody(): " . $n->getBody() . $nl;
    echo "  isRead(): " . var_export($n->isRead(), true) . " | getCreatedAt(): " . $n->getCreatedAt() . $nl . $nl;

    // READ: find()
    $f = Notification::find($n->getId());
    echo "[READ] find(" . $n->getId() . ") -> " . ($f === null ? "null" : get_class($f) . " \"" . $f->getTitle() . "\"") . $nl;
    $tidak_ada = Notification::find(999999);
    echo "[READ] find(999999) -> " . var_export($tidak_ada, true) . " (id tidak ada, bukan error)" . $nl;

    // READ: findByUser()
    $list = Notification::findByUser($userId);
    echo "[READ] findByUser($userId) -> " . count($list) . " object" . $nl;
    foreach ($list as $item) {
        echo "  #" . $item->getId() . " " . get_class($item) . " | " . $item . $nl;
    }
    echo "[READ] findByUser(999999) -> " . count(Notification::findByUser(999999)) . " object (array kosong)" . $nl . $nl;

    // UPDATE: update()
    $n->update("Uji update", "Judul dan isi sudah diubah");
    $cek = Notification::find($n->getId());
    echo "[UPDATE] update() -> property: \"" . $n->getTitle() . "\" / \"" . $n->getBody() . "\"" . $nl;
    echo "  database (find ulang): \"" . $cek->getTitle() . "\" / \"" . $cek->getBody() . "\"" . $nl;

    // UPDATE: markAsRead()
    $n->markAsRead();
    $cek = Notification::find($n->getId());
    echo "[UPDATE] markAsRead() -> property isRead(): " . var_export($n->isRead(), true)
        . " | database is_read: " . var_export($cek->isRead(), true) . $nl . $nl;

    // DELETE
    $id_hapus = $n->getId();
    $n->delete();
    echo "[DELETE] delete() id $id_hapus -> find($id_hapus) sekarang: " . var_export(Notification::find($id_hapus), true) . $nl;
    echo "  findByUser($userId) kembali berisi " . count(Notification::findByUser($userId)) . " object" . $nl;
} catch (DatabaseException $e) {
    echo "Kesalahan database: " . $e->getMessage() . $nl;
}
