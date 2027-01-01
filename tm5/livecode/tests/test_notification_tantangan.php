<?php
// Uji method tantangan: unread(), countUnread(), __toString().
// Object dibentuk langsung lewat constructor (tanpa database) untuk membuktikan ketiganya tidak melakukan query.
// Jalankan dari folder tm5/livecode: php tests/test_notification_tantangan.php
include_once(__DIR__ . "/../bootstrap.php");
$nl = (PHP_SAPI === 'cli') ? PHP_EOL : "<br>";

$waktu = date('Y-m-d H:i:s');
$campuran = [
    new Notification(1, 1, "Selamat datang",      "-", true,  $waktu),
    new Notification(2, 1, "Jadwal vaksin",       "-", false, $waktu),
    new Notification(3, 1, "Pembayaran diterima", "-", true,  $waktu),
    new Notification(4, 1, "Hasil lab tersedia",  "-", false, $waktu),
];
$semua_dibaca = [
    new Notification(5, 1, "Promo grooming",      "-", true,  $waktu),
    new Notification(6, 1, "Selamat datang",      "-", true,  $waktu),
];
$kosong = [];

// __toString()
echo "[__toString] echo object:" . $nl;
foreach ($campuran as $n) {
    echo "  " . $n . $nl;            // operator titik memanggil __toString() otomatis
}
echo "  (string) cast: " . (string) $campuran[1] . $nl . $nl;

// unread() dan countUnread() untuk tiga jenis array
foreach (["campuran" => $campuran, "semua sudah dibaca" => $semua_dibaca, "kosong" => $kosong] as $nama => $list) {
    $belum = Notification::unread($list);
    echo "[array $nama] jumlah object: " . count($list) . $nl;
    echo "  unread() -> " . count($belum) . " object, index: [" . implode(", ", array_keys($belum)) . "]" . $nl;
    foreach ($belum as $b) {
        echo "    #" . $b->getId() . " " . $b . $nl;
    }
    echo "  countUnread() -> " . Notification::countUnread($list) . $nl;
}

// array asli tidak berubah setelah difilter
echo $nl . "Array campuran setelah unread() tetap berisi " . count($campuran) . " object" . $nl;

// sinkronisasi: object yang sama setelah markAsRead() tidak lagi dihitung (memakai database)
try {
    $n = Notification::create(1, "Uji sinkronisasi", "-");
    $list = [$n];
    echo "Sebelum markAsRead(): countUnread = " . Notification::countUnread($list) . " | " . $n . $nl;
    $n->markAsRead();
    echo "Sesudah markAsRead(): countUnread = " . Notification::countUnread($list) . " | " . $n . $nl;
    $n->delete();
} catch (DatabaseException $e) {
    echo "Bagian sinkronisasi dilewati, kesalahan database: " . $e->getMessage() . $nl;
}
