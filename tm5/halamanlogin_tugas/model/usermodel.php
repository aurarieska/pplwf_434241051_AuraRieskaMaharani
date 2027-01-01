<?php
// Class UserModel (versi tugas): find_all() di-override, verifikasi() mengenali Dokter,
// dan semua_pengguna() menyiapkan daftar object untuk daftar_user.php.
class UserModel extends BaseModel {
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
     * find_all()  [overriding - Tugas 2]
     * Flow   : SELECT iduser, nama, email (tanpa password) ORDER BY iduser -> ambil data
     * Logic  : kolom ditulis eksplisit menggantikan SELECT * milik BaseModel, sehingga hash password
     *          tidak ikut terbaca ke halaman.
     * Kenapa : signature sama dengan BaseModel::find_all(): array; BaseModel tetap generik untuk
     *          table lain (role, pemilik, dokter) yang tidak punya kolom password.
     * Return : array seluruh user tanpa kolom password (kosong jika tidak ada data atau query gagal)
     */
    public function find_all(): array {
        $respon = $this->db->send_query(
            'SELECT iduser, nama, email FROM ' . $this->tabel . ' ORDER BY ' . $this->primary_key
        );
        return $respon->data;
    }

    /*
     * insert()  [overriding]
     * Flow   : hash password -> normalisasi email -> INSERT ... RETURNING iduser
     * Logic  : password_hash() dengan PASSWORD_DEFAULT; RETURNING mengembalikan iduser baru.
     * Kenapa : signature sama dengan BaseModel::insert(array): Respon.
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
     * Logic  : SELECT * tetap dipakai karena verifikasi() membutuhkan kolom password untuk password_verify().
     * Kenapa : satu-satunya jalur yang memang perlu membaca hash password.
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
     * Kenapa : aturan role aktif dikumpulkan di model, bukan di halaman.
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
     * verifikasi() 
     * Flow   : cari user by email -> password_verify() -> serahkan pembentukan object ke bentuk_object()
     * Logic  : pemeriksaan password tetap di sini; penentuan jenis object dipindah ke bentuk_object()
     *          agar bisa dipakai ulang oleh semua_pengguna().
     * Kenapa : tipe kembalian ?User sah berisi Dokter atau Pemilik karena keduanya turunan User.
     * Return : object Dokter / Pemilik / User jika email dan password cocok; null jika tidak
     */
    public function verifikasi(string $email, string $password): ?User {
        $row = $this->find_by_email($email);

        if ($row === null || !password_verify($password, $row['password'])) {
            return null;
        }

        return $this->bentuk_object((int) $row['iduser'], $row['nama'], $row['email']);
    }

    /*
     * semua_pengguna()  [Tugas 3]
     * Flow   : ambil seluruh user lewat find_all() -> bentuk object yang tepat untuk tiap baris -> kumpulkan
     * Logic  : memakai find_all() hasil overriding, sehingga daftar tidak pernah memuat password.
     * Kenapa : halaman cukup menerima array object bertipe User (beserta turunannya) lalu memprosesnya
     *          dalam satu perulangan (polymorphism).
     * Return : array object User / Pemilik / Dokter (kosong jika belum ada user)
     */
    public function semua_pengguna(): array {
        $daftar = [];
        foreach ($this->find_all() as $row) {
            $daftar[] = $this->bentuk_object((int) $row['iduser'], $row['nama'], $row['email']);
        }
        return $daftar;
    }

    /*
     * bentuk_object() 
     * Flow   : cek data dokter -> jika tidak ada, cek data pemilik -> bentuk Dokter / Pemilik / User ->
     *          isi role dari user_role -> kembalikan object
     * Logic  : DokterModel dan PemilikModel::find_by_iduser() menentukan class object; status 't'
     *          dibandingkan karena boolean PostgreSQL tiba di PHP sebagai string.
     * Kenapa : private karena hanya kebutuhan internal verifikasi() dan semua_pengguna(); satu object
     *          hanya bisa satu class, sehingga data dokter diprioritaskan di atas data pemilik.
     * Return : object Dokter, Pemilik, atau User
     */
    private function bentuk_object(int $iduser, string $nama, string $email): User {
        $dokter = (new DokterModel($this->db))->find_by_iduser($iduser);

        if ($dokter !== null) {
            $user = new Dokter($iduser, $nama, $email, $dokter['no_izin'], $dokter['spesialisasi']);
        } else {
            $pemilik = (new PemilikModel($this->db))->find_by_iduser($iduser);
            $user = ($pemilik === null)
                ? new User($iduser, $nama, $email)
                : new Pemilik($iduser, $nama, $email, $pemilik['no_wa'], $pemilik['alamat']);
        }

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
}
