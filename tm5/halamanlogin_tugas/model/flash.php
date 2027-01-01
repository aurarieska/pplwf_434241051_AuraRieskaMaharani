<?php
// Class Flash: pesan sementara antarhalaman yang disimpan di session (hasil Modul 4).
class Flash {
    /*
     * mulai_session()
     * Flow   : cek status session -> jika belum aktif, session_start()
     * Logic  : session_status() mencegah warning "session already started" bila dipanggil berulang.
     * Kenapa : private karena hanya kebutuhan internal set() dan tampilkan().
     * Return : void
     */
    private static function mulai_session(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /*
     * set()
     * Flow   : terima pesan -> pastikan session aktif -> simpan ke $_SESSION['flash_msg']
     * Logic  : pesan disimpan di session agar tetap ada setelah header("Location: ...").
     * Kenapa : public static supaya halaman proses cukup memanggil Flash::set() sebelum redirect.
     * Return : void
     */
    public static function set(string $pesan): void {
        self::mulai_session();
        $_SESSION['flash_msg'] = $pesan;
    }

    /*
     * tampilkan()
     * Flow   : pastikan session aktif -> jika ada pesan, cetak -> hapus pesan
     * Logic  : unset() setelah echo membuat pesan hanya muncul sekali.
     * Kenapa : public static agar bisa dipanggil langsung di registrasi.php dan login.php.
     * Return : void
     */
    public static function tampilkan(): void {
        self::mulai_session();
        if (isset($_SESSION['flash_msg'])) {
            echo "<p style='color:red;'>" . $_SESSION['flash_msg'] . "</p>";
            unset($_SESSION['flash_msg']);
        }
    }
}
