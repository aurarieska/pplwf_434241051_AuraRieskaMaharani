<?php
// akses table pemilik.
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
     * insert()  [implementasi abstract method BaseModel / Crudable]
     * Flow   : terima no_wa, alamat, iduser -> INSERT INTO pemilik ... RETURNING idpemilik
     * Logic  : iduser menghubungkan data pemilik ke table "user" (UNIQUE: satu user satu data pemilik).
     * Kenapa : kolom table pemilik berbeda, sehingga isi insert() ditulis di class ini.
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
     * Logic  : pencarian berdasarkan foreign key, sehingga tidak bisa memakai find_by_id().
     * Kenapa : dipakai verifikasi() untuk menentukan object yang dibentuk User atau Pemilik.
     * Return : array data pemilik, atau null jika user bukan pemilik
     */
    public function find_by_iduser(int $iduser): ?array {
        $respon = $this->db->send_query('SELECT * FROM pemilik WHERE iduser = $1', [$iduser]);
        return $respon->data[0] ?? null;
    }

    /*
     * update()  [Tugas 1: implementasi Crudable]
     * Flow   : terima idpemilik + no_wa, alamat -> trim -> UPDATE pemilik ... RETURNING idpemilik -> hasil_perubahan()
     * Logic  : iduser tidak ikut diubah agar data pemilik tetap menempel pada user yang sama.
     * Kenapa : wajib ditulis untuk memenuhi kontrak Crudable; trim() mencegah nomor atau alamat berisi spasi saja.
     * Return : Respon berhasil berisi idpemilik; Respon gagal jika idpemilik tidak ditemukan
     */
    public function update(int $id, array $data): Respon {
        $respon = $this->db->send_query(
            'UPDATE pemilik SET no_wa = $1, alamat = $2 WHERE idpemilik = $3 RETURNING idpemilik',
            [trim($data['no_wa']), trim($data['alamat']), $id]
        );
        return $this->hasil_perubahan($respon, $id, 'mengubah');
    }

    /*
     * delete()  [Tugas 1: implementasi Crudable]
     * Flow   : terima idpemilik -> DELETE FROM pemilik ... RETURNING idpemilik -> hasil_perubahan()
     * Logic  : hanya baris pemilik yang dihapus; akun user tetap ada dan saat login menjadi object User biasa.
     * Kenapa : data pemilik bersifat opsional, sehingga boleh dihapus tanpa menghapus akunnya.
     * Return : Respon berhasil berisi idpemilik; Respon gagal jika idpemilik tidak ditemukan
     */
    public function delete(int $id): Respon {
        $respon = $this->db->send_query('DELETE FROM pemilik WHERE idpemilik = $1 RETURNING idpemilik', [$id]);
        return $this->hasil_perubahan($respon, $id, 'menghapus');
    }
}
