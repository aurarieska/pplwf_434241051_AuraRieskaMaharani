<?php
// abstract class: induk seluruh model, tidak dapat dibentuk menjadi object.
abstract class BaseModel implements Crudable {
    protected DBconnection $db;
    protected string $tabel = '';
    protected string $primary_key = '';
    /*
     * __construct()
     * Flow   : terima object DBconnection -> simpan ke $this->db
     * Logic  : koneksi diterima dari luar sehingga beberapa model berbagi satu koneksi.
     * Kenapa : abstract class tetap boleh memiliki constructor; dijalankan lewat parent::__construct() class turunan.
     * Return : void (constructor)
     */
    public function __construct(DBconnection $db) {
        $this->db = $db;
    }
    /*
     * find_all()  [memenuhi Crudable]
     * Flow   : susun SELECT * FROM tabel ORDER BY primary_key -> send_query() -> ambil data
     * Logic  : nama table dan primary key diambil dari property yang diisi class turunan.
     * Kenapa : method konkret di abstract class, sehingga ditulis sekali dan diwarisi semua model.
     * Return : array seluruh baris (kosong jika tidak ada data atau query gagal)
     */
    public function find_all(): array {
        $respon = $this->db->send_query(
            'SELECT * FROM ' . $this->tabel . ' ORDER BY ' . $this->primary_key
        );
        return $respon->data;
    }
    /*
     * find_by_id()  [memenuhi Crudable]
     * Flow   : terima id -> SELECT ... WHERE primary_key = $1 -> ambil baris pertama
     * Logic  : id dikirim sebagai parameter $1; operator ?? mengembalikan null jika tidak ada baris.
     * Kenapa : tipe ?array sama persis dengan deklarasi Crudable, karena data bisa tidak ditemukan.
     * Return : array satu baris, atau null jika tidak ditemukan
     */
    public function find_by_id(int $id): ?array {
        $respon = $this->db->send_query(
            'SELECT * FROM ' . $this->tabel . ' WHERE ' . $this->primary_key . ' = $1',
            [$id]
        );
        return $respon->data[0] ?? null;
    }
    // getter: nama table yang dikelola model
    public function nama_tabel(): string {
        return $this->tabel;
    }
    /*
     * insert()  [abstract]
     * Flow   : hanya deklarasi, tanpa badan method
     * Logic  : keyword abstract mewajibkan setiap class turunan konkret menulis isi insert().
     * Kenapa : kolom setiap table berbeda; class turunan yang lupa menulis insert() ditolak PHP
     *          saat file dimuat, bukan baru ketahuan saat method dipanggil.
     * Return : Respon (isi ditentukan class turunan)
     */
    // wajib diimplementasikan oleh setiap class turunan
    abstract public function insert(array $data): Respon;
}
