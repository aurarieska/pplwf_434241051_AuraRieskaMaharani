<?php
// Class RoleModel: akses table role.
class RoleModel extends BaseModel {
    /*
     * __construct()
     * Flow   : parent::__construct($db) -> isi nama tabel role dan primary key idrole
     * Logic  : find_all() dan find_by_id() milik BaseModel langsung bekerja untuk table role.
     * Kenapa : hanya bagian yang berbeda (nama table) yang ditulis di class turunan.
     * Return : void (constructor)
     */
    public function __construct(DBconnection $db) {
        parent::__construct($db);
        $this->tabel = 'role';
        $this->primary_key = 'idrole';
    }

    /*
     * insert()  [overriding]
     * Flow   : terima nama_role -> INSERT INTO role ... RETURNING idrole
     * Logic  : nilai dikirim sebagai parameter $1 lewat send_query().
     * Kenapa : kolom table role berbeda dengan table lain, sehingga insert() milik BaseModel ditulis ulang.
     * Return : Respon berisi idrole baru jika berhasil; Respon gagal jika query error
     */
    public function insert(array $data): Respon {
        return $this->db->send_query(
            'INSERT INTO role (nama_role) VALUES ($1) RETURNING idrole',
            [$data['nama_role']]
        );
    }
}
