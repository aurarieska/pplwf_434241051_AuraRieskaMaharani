<?php
class Dokter extends User {
    private string $no_izin;
    private string $spesialisasi;

    /*
     * __construct()
     * Flow   : terima data user + no_izin + spesialisasi -> parent::__construct(iduser, nama, email) -> isi data dokter
     * Logic  : iduser, nama, email adalah property private milik User, sehingga hanya bisa diisi
     *          lewat constructor User (termasuk normalisasi email).
     * Kenapa : tanpa parent::__construct(), property User kosong dan get_user() memicu error.
     * Return : void (constructor)
     */
    public function __construct(int $iduser, string $nama, string $email, string $no_izin, string $spesialisasi) {
        parent::__construct($iduser, $nama, $email);
        $this->no_izin = $no_izin;
        $this->spesialisasi = $spesialisasi;
    }

    public function get_no_izin(): string { return $this->no_izin; }            // getter nomor izin praktik
    public function get_spesialisasi(): string { return $this->spesialisasi; }  // getter spesialisasi

    /*
     * get_user()  [overriding]
     * Flow   : ambil array dari parent::get_user() -> tambah no_izin dan spesialisasi -> kembalikan
     * Logic  : parent::get_user() tetap mengurus iduser, nama, email, dan role aktif.
     * Kenapa : signature sama dengan User::get_user() (public, tanpa parameter, return array).
     * Return : array data user + no_izin + spesialisasi
     */
    public function get_user(): array {
        $data = parent::get_user();
        $data['no_izin'] = $this->no_izin;
        $data['spesialisasi'] = $this->spesialisasi;
        return $data;
    }

    /*
     * __toString()  [overriding]
     * Flow   : ambil string parent -> tambah keterangan dokter, spesialisasi, dan nomor izin
     * Logic  : parent::__toString() menghasilkan "nama <email>".
     * Kenapa : format dasar tetap satu sumber di User; Dokter hanya menambah bagiannya.
     * Return : string "nama <email> — dokter spesialisasi, izin no_izin"
     */
    public function __toString(): string {
        return parent::__toString() . " — dokter " . $this->spesialisasi . ", izin " . $this->no_izin;
    }
}
