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
     * hasil_perubahan()  [Tugas 1: helper untuk update() dan delete()]
     * Flow   : terima Respon query UPDATE/DELETE ... RETURNING -> cek status query -> cek ada baris kembali
     *          -> kembalikan Respon berhasil atau gagal dengan pesan yang jelas
     * Logic  : query yang sukses tetapi tidak mengembalikan baris berarti id tidak ditemukan;
     *          pg_query_params() tidak menganggap kondisi ini sebagai error, sehingga dicek manual;
 *          trim() membuang tanda kutip pada nama table "user" agar pesan rapi.
     * Kenapa : protected karena hanya dipakai class turunan; ditulis sekali di induk agar pesan
     *          "tidak ditemukan" seragam untuk semua model.
     * Return : Respon(true, pesan sukses, data) jika ada baris berubah; Respon(false, pesan) jika gagal
     */
    protected function hasil_perubahan(Respon $respon, int $id, string $aksi): Respon {
        $nama = trim($this->tabel, '"'); // "user" ditampilkan tanpa tanda kutip
        if (!$respon->status) {
            return new Respon(false, "Gagal $aksi data $nama: " . $respon->message);
        }
        if (count($respon->data) === 0) {
            return new Respon(false, "Data $nama dengan {$this->primary_key} = $id tidak ditemukan.");
        }
        return new Respon(true, "Berhasil $aksi data $nama dengan {$this->primary_key} = $id.", $respon->data);
    }

    /*
     * insert(), update(), delete()  [abstract]
     * Flow   : hanya deklarasi, tanpa badan method
     * Logic  : keyword abstract mewajibkan setiap class turunan konkret menulis isi ketiga method ini.
     * Kenapa : kolom dan aturan setiap table berbeda; class turunan yang belum lengkap ditolak PHP
     *          saat file dimuat, bukan baru ketahuan saat method dipanggil.
     * Return : Respon (isi ditentukan class turunan)
     */
    // wajib diimplementasikan oleh setiap class turunan
    abstract public function insert(array $data): Respon;
    abstract public function update(int $id, array $data): Respon;
    abstract public function delete(int $id): Respon;
}
