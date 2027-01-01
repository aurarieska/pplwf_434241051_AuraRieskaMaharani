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
}
