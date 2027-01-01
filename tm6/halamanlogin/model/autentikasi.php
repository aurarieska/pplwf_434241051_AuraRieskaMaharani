<?php
/*
 * interface Autentikasi
 * Flow   : mendeklarasikan kewajiban verifikasi(email, password)
 * Logic  : tipe kembalian ?User: object pengguna jika cocok, null jika gagal.
 * Kenapa : kemampuan autentikasi hanya dimiliki UserModel, sehingga dipisah dari Crudable
 *          dan dapat diperiksa dengan instanceof tanpa menyebut nama class.
 * Return : - (kontrak)
 */
interface Autentikasi {
    public function verifikasi(string $email, string $password): ?User;
}
