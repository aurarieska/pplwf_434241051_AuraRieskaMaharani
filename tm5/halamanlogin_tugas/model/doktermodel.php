<?php
// turunan BaseModel untuk table dokter.
class DokterModel extends BaseModel {
    /*
     * __construct()
     * Flow   : parent::__construct($db) -> isi nama tabel dokter dan primary key iddokter
     * Logic  : find_all() dan find_by_id() langsung diwarisi dari BaseModel.
     * Kenapa : class turunan cukup menulis bagian yang berbeda (identitas table).
     * Return : void (constructor)
     */
    public function __construct(DBconnection $db) {
        parent::__construct($db);
        $this->tabel = 'dokter';
        $this->primary_key = 'iddokter';
    }

    /*
     * insert()  [overriding]
     * Flow   : terima no_izin, spesialisasi, iduser -> INSERT INTO dokter ... RETURNING iddokter
     * Logic  : nilai dikirim sebagai parameter $1-$3; UNIQUE pada no_izin dan iduser ditolak oleh PostgreSQL
     *          dan dilaporkan lewat Respon(false, ...).
     * Kenapa : kolom table dokter berbeda, sehingga insert() milik BaseModel ditulis ulang.
     * Return : Respon berisi iddokter baru jika berhasil; Respon gagal jika query error
     */
    public function insert(array $data): Respon {
        return $this->db->send_query(
            'INSERT INTO dokter (no_izin, spesialisasi, iduser) VALUES ($1, $2, $3) RETURNING iddokter',
            [$data['no_izin'], $data['spesialisasi'], $data['iduser']]
        );
    }

    /*
     * find_by_iduser()
     * Flow   : terima iduser -> SELECT * FROM dokter WHERE iduser = $1 -> ambil baris pertama
     * Logic  : pencarian lewat foreign key iduser, bukan primary key iddokter.
     * Kenapa : dipakai UserModel untuk menentukan apakah object yang dibentuk Dokter.
     * Return : array data dokter, atau null jika user bukan dokter
     */
    public function find_by_iduser(int $iduser): ?array {
        $respon = $this->db->send_query('SELECT * FROM dokter WHERE iduser = $1', [$iduser]);
        return $respon->data[0] ?? null;
    }
}
