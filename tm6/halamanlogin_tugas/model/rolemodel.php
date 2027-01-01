<?php
// akses table role; memenuhi Crudable melalui BaseModel, tetapi tidak memenuhi Autentikasi.
class RoleModel extends BaseModel {
    /*
     * __construct()
     * Flow   : parent::__construct($db) -> isi nama tabel role dan primary key idrole
     * Logic  : find_all() dan find_by_id() milik BaseModel langsung bekerja untuk table role.
     * Kenapa : hanya identitas table yang berbeda, sehingga hanya bagian ini yang ditulis.
     * Return : void (constructor)
     */
    public function __construct(DBconnection $db) {
        parent::__construct($db);
        $this->tabel = 'role';
        $this->primary_key = 'idrole';
    }

    /*
     * insert()  [implementasi abstract method BaseModel / Crudable]
     * Flow   : terima nama_role -> INSERT INTO role ... RETURNING idrole
     * Logic  : nilai dikirim sebagai parameter $1 lewat send_query().
     * Kenapa : wajib ditulis; tanpa method ini RoleModel ditolak karena masih memiliki abstract method.
     * Return : Respon berisi idrole baru jika berhasil; Respon gagal jika query error
     */
    public function insert(array $data): Respon {
        return $this->db->send_query(
            'INSERT INTO role (nama_role) VALUES ($1) RETURNING idrole',
            [$data['nama_role']]
        );
    }

    /*
     * update()  [Tugas 1: implementasi Crudable]
     * Flow   : terima idrole + nama_role -> UPDATE role ... RETURNING idrole -> hasil_perubahan()
     * Logic  : RETURNING mengembalikan baris yang berubah, kosong jika idrole tidak ada.
     * Kenapa : wajib ditulis karena Crudable dan BaseModel mendeklarasikan update() sebagai kewajiban.
     * Return : Respon berhasil berisi idrole; Respon gagal jika idrole tidak ditemukan
     */
    public function update(int $id, array $data): Respon {
        $respon = $this->db->send_query(
            'UPDATE role SET nama_role = $1 WHERE idrole = $2 RETURNING idrole',
            [$data['nama_role'], $id]
        );
        return $this->hasil_perubahan($respon, $id, 'mengubah');
    }

    /*
     * delete()  [Tugas 1: implementasi Crudable]
     * Flow   : terima idrole -> DELETE FROM role ... RETURNING idrole -> hasil_perubahan()
     * Logic  : user_role.idrole tidak memakai ON DELETE CASCADE, sehingga PostgreSQL menolak penghapusan
     *          role yang masih dipakai user; pesan foreign key diteruskan lewat Respon gagal.
     * Kenapa : role yang dipakai tidak boleh hilang diam-diam karena akan membuat user tanpa role.
     * Return : Respon berhasil berisi idrole; Respon gagal jika tidak ditemukan atau masih dipakai user
     */
    public function delete(int $id): Respon {
        $respon = $this->db->send_query('DELETE FROM role WHERE idrole = $1 RETURNING idrole', [$id]);
        return $this->hasil_perubahan($respon, $id, 'menghapus');
    }
}
