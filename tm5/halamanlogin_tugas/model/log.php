<?php
// Class Log: pencatatan aktivitas ke file log (hasil Modul 4).
class Log {
    private static int $jumlah_baris = 0;

    /*
     * catat()
     * Flow   : terima jenis + data -> susun baris "waktu jenis key=value" -> tulis ke file log -> tambah penghitung
     * Logic  : date() memberi waktu kejadian; file_put_contents() dengan FILE_APPEND menambah baris
     *          tanpa menimpa isi lama; nama file diambil dari Konfigurasi::FILE_LOG.
     * Kenapa : public static agar bisa dipanggil dari halaman mana pun tanpa membentuk object Log.
     * Return : void
     */
    public static function catat(string $jenis, array $data): void {
        $baris = date('Y-m-d H:i:s') . " " . $jenis;
        foreach ($data as $key => $value) {
            $baris .= " " . $key . "=" . $value;
        }
        file_put_contents(Konfigurasi::FILE_LOG, $baris . PHP_EOL, FILE_APPEND);
        self::$jumlah_baris++;
    }

    // getter: jumlah baris log yang ditulis selama script berjalan
    public static function jumlah_baris(): int {
        return self::$jumlah_baris;
    }
}
