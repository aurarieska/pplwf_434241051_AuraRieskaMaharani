<?php
// Class Pemilik: User yang memiliki data tambahan no_wa dan alamat.
class Pemilik extends User {
    private string $no_wa;
    private string $alamat;

    /*
     * __construct()
     * Flow   : terima data user + no_wa + alamat -> parent::__construct(iduser, nama, email) -> isi no_wa, alamat
     * Logic  : bagian iduser, nama, email (private milik User) diisi oleh constructor User,
     *          termasuk normalisasi email yang ada di sana.
     * Kenapa : child tidak bisa menyentuh property private parent; tanpa parent::__construct()
     *          property User tidak terisi dan get_user() error.
     * Return : void (constructor)
     */
    public function __construct(int $iduser, string $nama, string $email, string $no_wa, string $alamat) {
        parent::__construct($iduser, $nama, $email); // memanggil constructor parent
        $this->no_wa = $no_wa;
        $this->alamat = $alamat;
    }

    public function get_no_wa(): string { return $this->no_wa; }    // getter nomor WhatsApp
    public function get_alamat(): string { return $this->alamat; }  // getter alamat

    /*
     * get_user()  [overriding]
     * Flow   : ambil array dari parent::get_user() -> tambah no_wa dan alamat -> kembalikan
     * Logic  : parent::get_user() dipakai ulang agar logika role aktif tidak ditulis dua kali.
     * Kenapa : signature tetap sama dengan User (public, tanpa parameter, return array).
     * Return : array data user + no_wa + alamat
     */
    // overriding: data pemilik memuat dua kolom tambahan
    public function get_user(): array {
        $data = parent::get_user();
        $data['no_wa'] = $this->no_wa;
        $data['alamat'] = $this->alamat;
        return $data;
    }

    /*
     * __toString()  [overriding]
     * Flow   : ambil string parent -> tambah keterangan pemilik dan nomor WA
     * Logic  : parent::__toString() menghasilkan "nama <email>".
     * Kenapa : format dasar tetap dikelola User; Pemilik hanya menambahkan bagian miliknya.
     * Return : string "nama <email> — pemilik, WA no_wa"
     */
    // overriding magic method milik parent
    public function __toString(): string {
        return parent::__toString() . " — pemilik, WA " . $this->no_wa;
    }
}
