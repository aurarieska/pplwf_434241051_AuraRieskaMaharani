<?php
// Class BaseModel: induk seluruh class model; menampung pola query yang sama untuk setiap table.
class BaseModel {
    protected DBconnection $db;
    protected string $tabel = '';
    protected string $primary_key = '';

    /*
     * __construct()
     * Flow   : terima object DBconnection -> simpan ke $this->db
     * Logic  : koneksi diterima dari luar (bukan dibuat sendiri) sehingga beberapa model berbagi satu koneksi.
     * Kenapa : property protected agar class turunan bisa memakai $this->db, $this->tabel, $this->primary_key.
     * Return : void (constructor)
     */
    public function __construct(DBconnection $db) {
        $this->db = $db;
    }

    /*
     * find_all()
     * Flow   : susun SELECT * FROM tabel ORDER BY primary_key -> send_query() -> ambil data
     * Logic  : nama tabel dan primary key diambil dari property yang diisi class turunan.
     * Kenapa : satu method dipakai bersama oleh UserModel, RoleModel, dan PemilikModel.
     * Return : array seluruh baris (kosong jika tidak ada data atau query gagal)
     */
    public function find_all(): array {
        $respon = $this->db->send_query(
            'SELECT * FROM ' . $this->tabel . ' ORDER BY ' . $this->primary_key
        );
        return $respon->data;
    }

    /*
     * find_by_id()
     * Flow   : terima id -> SELECT ... WHERE primary_key = $1 -> ambil baris pertama
     * Logic  : nilai id dikirim sebagai parameter $1; operator ?? mengembalikan null jika tidak ada baris.
     * Kenapa : tipe ?array karena data dengan id tersebut bisa tidak ditemukan.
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
     * insert()
     * Flow   : kembalikan Respon gagal beserta nama class pemanggil
     * Logic  : get_class($this) menghasilkan nama class turunan yang belum meng-override method ini.
     * Kenapa : kolom setiap table berbeda, sehingga isi insert() diserahkan ke class turunan (overriding).
     * Return : Respon(false, "Method insert() belum diimplementasikan pada ...")
     */
    // diharapkan ditulis ulang (overriding) oleh setiap class turunan
    public function insert(array $data): Respon {
        return new Respon(false, "Method insert() belum diimplementasikan pada " . get_class($this));
    }
}
