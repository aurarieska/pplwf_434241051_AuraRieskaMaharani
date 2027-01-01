<?php
// [Tugas 1] akses table "user" sekaligus satu-satunya model yang memenuhi kontrak Autentikasi.
class UserModel extends BaseModel implements Autentikasi {
    /*
     * __construct()
     * Flow   : parent::__construct($db) -> isi nama tabel dan primary key
     * Logic  : "user" ditulis dengan tanda kutip ganda karena user adalah reserved word PostgreSQL.
     * Kenapa : $db diisi oleh BaseModel, bagian khusus table diisi di sini.
     * Return : void (constructor)
     */
    public function __construct(DBconnection $db) {
        parent::__construct($db);
        $this->tabel = '"user"'; // user adalah reserved word PostgreSQL
        $this->primary_key = 'iduser';
    }

    /*
     * insert()  [implementasi abstract method BaseModel / Crudable]
     * Flow   : hash password -> normalisasi email -> INSERT ... RETURNING iduser
     * Logic  : password_hash() dengan PASSWORD_DEFAULT (bcrypt); RETURNING mengembalikan iduser baru.
     * Kenapa : signature wajib sama dengan insert(array $data): Respon pada Crudable dan BaseModel.
     * Return : Respon berisi data[0]['iduser'] jika berhasil; Respon gagal jika query error
     */
    public function insert(array $data): Respon {
        $hash = password_hash($data['password'], PASSWORD_DEFAULT);

        return $this->db->send_query(
            'INSERT INTO "user" (nama, email, password) VALUES ($1, $2, $3) RETURNING iduser',
            [$data['nama'], strtolower(trim($data['email'])), $hash]
        );
    }

    /*
     * find_by_email()
     * Flow   : normalisasi email -> SELECT * FROM "user" WHERE email = $1 -> ambil baris pertama
     * Logic  : strtolower(trim()) membuat pencarian tidak peka huruf besar dan spasi.
     * Kenapa : dipakai untuk cek email terdaftar (registrasi) dan mengambil hash password (login).
     * Return : array satu baris user, atau null jika email tidak terdaftar
     */
    public function find_by_email(string $email): ?array {
        $respon = $this->db->send_query(
            'SELECT * FROM "user" WHERE email = $1',
            [strtolower(trim($email))]
        );
        return $respon->data[0] ?? null;
    }

    /*
     * simpan_role_aktif()
     * Flow   : nonaktifkan semua role user -> INSERT role baru berstatus TRUE
     * Logic  : UPDATE status = FALSE lebih dulu menjaga aturan satu role aktif di database.
     * Kenapa : aturan role aktif dikumpulkan di model, bukan ditulis di halaman.
     * Return : Respon hasil INSERT user_role
     */
    public function simpan_role_aktif(int $iduser, int $idrole): Respon {
        $this->db->send_query('UPDATE user_role SET status = FALSE WHERE iduser = $1', [$iduser]);
        return $this->db->send_query(
            'INSERT INTO user_role (iduser, idrole, status) VALUES ($1, $2, TRUE)',
            [$iduser, $idrole]
        );
    }

    /*
     * verifikasi()  [implementasi interface Autentikasi]
     * Flow   : cari user by email -> cek password_verify() -> cek data pemilik ->
     *          bentuk User atau Pemilik -> isi role dari user_role -> kembalikan object
     * Logic  : password_verify() mencocokkan password dengan hash; PemilikModel::find_by_iduser()
     *          menentukan jenis object; status 't' dibandingkan karena boolean PostgreSQL tiba sebagai string.
     * Kenapa : signature sama persis dengan Autentikasi::verifikasi(); ?User boleh berisi Pemilik.
     * Return : object User / Pemilik jika email dan password cocok; null jika tidak
     */
    public function verifikasi(string $email, string $password): ?User {
        $row = $this->find_by_email($email);

        if ($row === null || !password_verify($password, $row['password'])) {
            return null;
        }

        $iduser = (int) $row['iduser'];
        $pemilik = (new PemilikModel($this->db))->find_by_iduser($iduser);

        $user = ($pemilik === null)
            ? new User($iduser, $row['nama'], $row['email'])
            : new Pemilik($iduser, $row['nama'], $row['email'], $pemilik['no_wa'], $pemilik['alamat']);

        $respon = $this->db->send_query(
            'SELECT r.idrole, r.nama_role, ur.status
               FROM user_role ur JOIN role r ON r.idrole = ur.idrole
              WHERE ur.iduser = $1',
            [$iduser]
        );

        foreach ($respon->data as $baris) {
            $user->set_role(new Role((int) $baris['idrole'], $baris['nama_role'], $baris['status'] === 't'));
        }
        return $user;
    }

    /*
     * update()  [Tugas 1: implementasi Crudable]
     * Flow   : terima iduser + data -> normalisasi email -> jika password diisi, hash ulang ->
     *          UPDATE "user" ... RETURNING iduser -> olah lewat hasil_perubahan()
     * Logic  : password_hash() hanya dijalankan bila key password tidak kosong, sehingga update nama/email
     *          tidak mengganti password lama; RETURNING dipakai untuk mengetahui apakah iduser ada.
     * Kenapa : password tidak pernah disimpan polos; email tetap dinormalisasi seperti saat insert().
     * Return : Respon berhasil berisi iduser; Respon gagal jika iduser tidak ada atau email bentrok (UNIQUE)
     */
    public function update(int $id, array $data): Respon {
        $email = strtolower(trim($data['email']));

        if (trim($data['password'] ?? '') !== '') {
            $respon = $this->db->send_query(
                'UPDATE "user" SET nama = $1, email = $2, password = $3 WHERE iduser = $4 RETURNING iduser',
                [$data['nama'], $email, password_hash($data['password'], PASSWORD_DEFAULT), $id]
            );
        } else {
            $respon = $this->db->send_query(
                'UPDATE "user" SET nama = $1, email = $2 WHERE iduser = $3 RETURNING iduser',
                [$data['nama'], $email, $id]
            );
        }
        return $this->hasil_perubahan($respon, $id, 'mengubah');
    }

    /*
     * delete()  [Tugas 1: implementasi Crudable]
     * Flow   : terima iduser -> DELETE FROM "user" WHERE iduser = $1 RETURNING iduser -> hasil_perubahan()
     * Logic  : baris user_role dan pemilik milik user ikut terhapus oleh ON DELETE CASCADE di database.
     * Kenapa : aturan keterkaitan data dijaga database, sehingga model cukup menghapus baris induknya.
     * Return : Respon berhasil berisi iduser terhapus; Respon gagal jika iduser tidak ditemukan
     */
    public function delete(int $id): Respon {
        $respon = $this->db->send_query('DELETE FROM "user" WHERE iduser = $1 RETURNING iduser', [$id]);
        return $this->hasil_perubahan($respon, $id, 'menghapus');
    }
}
