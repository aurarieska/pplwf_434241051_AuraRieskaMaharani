<?php
/*
 * ==========================================================================
 * Menampung seluruh aturan validasi input registrasi dalam bentuk static method.
 * Static dipilih karena validasi tidak membutuhkan data object apa pun (sama alasannya
 * dengan class Flash dan Log), sehingga cukup dipanggil Validasi::nama_method().
 * (validasi_tidak_kosong, validasi_format_email, validasi_panjang_password).
 * ==========================================================================
 */
class Validasi {
    // Batas minimal panjang password dijadikan constant agar nilainya tidak bisa diubah dan cukup diganti di satu tempat jika aturannya berubah.
    const PANJANG_MIN_PASSWORD = 8;
    /*
     * email_valid()
     * Flow  : terima email -> periksa dengan filter_var() + FILTER_VALIDATE_EMAIL -> true/false.
     * Logic : filter_var() mengembalikan email itu sendiri jika valid dan false jika tidak,
     *         sehingga dibandingkan dengan !== false agar hasilnya boolean murni.
     */
    public static function email_valid(string $email): bool {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /*
     * password_kuat()
     * Flow  : terima password -> cek panjang -> cek ada huruf -> cek ada angka -> true/false.
     * Logic : strlen() >= PANJANG_MIN_PASSWORD (8 karakter), lalu preg_match() memastikan
     *         minimal ada satu huruf ([A-Za-z]) dan satu angka ([0-9]).
     *         preg_match() mengembalikan 1 jika pola ditemukan, 0 jika tidak.
     */
    public static function password_kuat(string $password): bool {
        return strlen($password) >= self::PANJANG_MIN_PASSWORD
            && preg_match('/[A-Za-z]/', $password) === 1
            && preg_match('/[0-9]/', $password) === 1;
    }

    /*
     * tidak_kosong()
     * Flow  : terima seluruh data ($_POST) dan daftar key wajib -> periksa satu per satu
     *         -> jika ada key yang tidak ada atau isinya kosong, kembalikan false.
     * Logic : $data adalah array asal (misalnya $_POST), $wajib berisi nama key yang harus diisi.
     *         isset() mencegah warning "undefined array key" jika field tidak terkirim,
     *         trim() membuat input yang hanya berisi spasi tetap dianggap kosong.
     *         Tidak memakai empty() karena empty("0") bernilai true.
     */
    public static function tidak_kosong(array $data, array $wajib): bool {
        foreach ($wajib as $key) {
            if (!isset($data[$key]) || trim((string) $data[$key]) === '') {
                return false;
            }
        }
        return true;
    }
}
