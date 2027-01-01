<?php
// Uji kasus gagal: setiap operasi database yang gagal melempar DatabaseException berisi pesan dari Respon.
// Jalankan dari folder tm5/livecode: php tests/test_notification_gagal.php
include_once(__DIR__ . "/../bootstrap.php");
$nl = (PHP_SAPI === 'cli') ? PHP_EOL : "<br>";

/*
 * uji()
 * Flow   : cetak nama kasus -> jalankan callback -> jika tidak ada exception cetak "TIDAK GAGAL" ->
 *          jika DatabaseException tertangkap, cetak nama class dan baris pertama pesannya
 * Logic  : strtok($pesan, "\n") mengambil baris pertama pesan PostgreSQL agar output ringkas.
 * Kenapa : setiap kasus diberi try-catch sendiri sehingga satu kasus gagal tidak menghentikan kasus lain.
 * Return : void
 */
function uji(string $kasus, callable $aksi, string $nl): void {
    echo $kasus . $nl;
    try {
        $aksi();
        echo "  -> TIDAK GAGAL (tidak sesuai harapan)" . $nl;
    } catch (DatabaseException $e) {
        echo "  -> " . get_class($e) . ": " . trim(strtok($e->getMessage(), "\n")) . $nl;
    }
}

$id_besar   = 9999999999;          // di luar batas INTEGER PostgreSQL (maks 2147483647)
$judul_151  = str_repeat("A", 151); // melebihi VARCHAR(150)
$userId     = 1;                    // user_id bebas, karena kolom tidak memakai foreign key

// 1) create(): title lebih dari 150 karakter ditolak PostgreSQL
uji("[1] create() dengan title 151 karakter", fn() => Notification::create($userId, $judul_151, "isi"), $nl);

// 2) find(): id di luar batas INTEGER -> query error (berbeda dengan id tidak ada yang menghasilkan null)
uji("[2] find($id_besar)", fn() => Notification::find($id_besar), $nl);
echo "    pembanding: find(999999) -> " . var_export(Notification::find(999999), true) . " (tidak error)" . $nl;

// 3) findByUser(): user_id di luar batas INTEGER
uji("[3] findByUser($id_besar)", fn() => Notification::findByUser($id_besar), $nl);

// 4) update(): title 151 karakter; property object tidak boleh ikut berubah
$n = Notification::create($userId, "Judul asli", "Isi asli");
uji("[4] update() dengan title 151 karakter pada id " . $n->getId(), fn() => $n->update($judul_151, "isi baru"), $nl);
echo "    property setelah gagal: \"" . $n->getTitle() . "\" / \"" . $n->getBody() . "\" (tidak berubah)" . $nl;

// 5) markAsRead() dan 6) delete(): object dengan id di luar batas INTEGER
$palsu = new Notification($id_besar, $userId, "Object palsu", "-", false, date('Y-m-d H:i:s'));
uji("[5] markAsRead() pada id $id_besar", fn() => $palsu->markAsRead(), $nl);
echo "    property isRead() setelah gagal: " . var_export($palsu->isRead(), true) . $nl;
uji("[6] delete() pada id $id_besar", fn() => $palsu->delete(), $nl);

// 7) baris sudah dihapus: update, markAsRead, dan delete tidak mengenai baris mana pun
$n->delete();
uji("[7a] update() setelah id " . $n->getId() . " dihapus", fn() => $n->update("Baru", "Baru"), $nl);
uji("[7b] markAsRead() setelah id " . $n->getId() . " dihapus", fn() => $n->markAsRead(), $nl);
uji("[7c] delete() kedua kali pada id " . $n->getId(), fn() => $n->delete(), $nl);
