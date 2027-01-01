<?php
// Class User: parent class untuk Pemilik (hasil Modul 4).
class User {
    private int    $iduser;
    private string $nama;
    private string $email;
    private array  $role = [];

    /*
     * __construct()
     * Flow   : terima iduser, nama, email -> normalisasi email -> simpan ke property
     * Logic  : strtolower(trim()) menyeragamkan email sehingga " John@Mail.Com " disimpan john@mail.com.
     * Kenapa : property private; child class (Pemilik) mengisinya lewat parent::__construct().
     * Return : void (constructor)
     */
    public function __construct(int $iduser, string $nama, string $email) {
        $this->iduser = $iduser;
        $this->nama   = $nama;
        $this->email  = strtolower(trim($email));
    }

    /*
     * get_user()
     * Flow   : ambil role aktif -> susun array iduser, nama, email, role
     * Logic  : jika belum ada role aktif (null), kolom role diisi '-'.
     * Kenapa : public dan bisa di-override; Pemilik menambah no_wa dan alamat ke array ini.
     * Return : array data user
     */
    public function get_user(): array {
        $role_aktif = $this->get_role_aktif();
        return [
            'iduser' => $this->iduser,
            'nama'   => $this->nama,
            'email'  => $this->email,
            'role'   => $role_aktif === null ? '-' : $role_aktif->get_data()['nama_role'],
        ];
    }

    /*
     * set_role()
     * Flow   : terima Role -> jika role aktif, nonaktifkan role lain -> tambahkan ke array $role
     * Logic  : foreach + set_status(false) menjaga aturan hanya satu role aktif.
     * Kenapa : $role private sehingga penambahan role hanya lewat method ini.
     * Return : void
     */
    public function set_role(Role $role): void {
        if ($role->get_status() === true) {
            foreach ($this->role as $r) {
                $r->set_status(false);
            }
        }
        $this->role[] = $role;
    }

    /*
     * get_role_aktif()
     * Flow   : telusuri array $role -> kembalikan role pertama berstatus true
     * Logic  : return di dalam foreach menghentikan pencarian saat role aktif ditemukan.
     * Kenapa : tipe nullable ?Role karena user bisa belum punya role aktif.
     * Return : object Role aktif, atau null jika tidak ada
     */
    public function get_role_aktif(): ?Role {
        foreach ($this->role as $r) {
            if ($r->get_status() === true) {
                return $r;
            }
        }
        return null;
    }

    /*
     * __toString()
     * Flow   : object diperlakukan sebagai string -> gabungkan nama dan email
     * Logic  : magic method yang dijalankan otomatis oleh echo atau operator titik.
     * Kenapa : format tampilan user cukup ditulis sekali; Pemilik meng-override-nya.
     * Return : string "nama <email>"
     */
    public function __toString(): string {
        return $this->nama . " <" . $this->email . ">";
    }
}
