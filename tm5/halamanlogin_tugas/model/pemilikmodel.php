<?php
// Class PemilikModel: akses table pemilik.
class PemilikModel extends BaseModel {
    /*
     * __construct()
     * Flow   : parent::__construct($db) -> isi nama tabel pemilik dan primary key idpemilik
     * Logic  : find_all() dan find_by_id() diwarisi dari BaseModel.
     * Kenapa : hanya identitas table yang berbeda dari model lain.
     * Return : void (constructor)
     */
    public function __construct(DBconnection $db) {
        parent::__construct($db);
        $this->tabel = 'pemilik';
        $this->primary_key = 'idpemilik';
    }

    /*
     * insert()  [overriding]
     * Flow   : terima no_wa, alamat, iduser -> INSERT INTO pemilik ... RETURNING idpemilik
     * Logic  : iduser menghubungkan data pemilik ke table "user" (UNIQUE: satu user satu data pemilik).
     * Kenapa : kolom table pemilik berbeda, sehingga insert() milik BaseModel ditulis ulang.
     * Return : Respon berisi idpemilik baru jika berhasil; Respon gagal jika query error
     */
    public function insert(array $data): Respon {
        return $this->db->send_query(
            'INSERT INTO pemilik (no_wa, alamat, iduser) VALUES ($1, $2, $3) RETURNING idpemilik',
            [$data['no_wa'], $data['alamat'], $data['iduser']]
        );
    }

    /*
     * find_by_iduser()
     * Flow   : terima iduser -> SELECT * FROM pemilik WHERE iduser = $1 -> ambil baris pertama
     * Logic  : pencarian berdasarkan foreign key, bukan primary key, sehingga tidak bisa memakai find_by_id().
     * Kenapa : dipakai verifikasi() untuk menentukan apakah object yang dibentuk User atau Pemilik.
     * Return : array data pemilik, atau null jika user bukan pemilik
     */
    public function find_by_iduser(int $iduser): ?array {
        $respon = $this->db->send_query('SELECT * FROM pemilik WHERE iduser = $1', [$iduser]);
        return $respon->data[0] ?? null;
    }
}
