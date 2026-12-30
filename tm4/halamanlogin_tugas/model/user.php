<?php
class User {
    private int    $iduser;
    private string $nama;
    private string $email;
    private array  $role = [];

    public function __construct(int $iduser, string $nama, string $email) {
        $this->iduser = $iduser;
        $this->nama   = $nama;
        $this->email  = strtolower(trim($email));
    }

    public function get_user(): array {
        $role_aktif = $this->get_role_aktif();
        return [
            'iduser' => $this->iduser,
            'nama'   => $this->nama,
            'email'  => $this->email,
            'role'   => $role_aktif === null ? '-' : $role_aktif->get_data()['nama_role'],
        ];
    }

    public function set_role(Role $role): void {
        if ($role->get_status() === true) {
            foreach ($this->role as $r) {
                $r->set_status(false);
            }
        }
        $this->role[] = $role;
    }

    public function get_role_aktif(): ?Role {
        foreach ($this->role as $r) {
            if ($r->get_status() === true) {
                return $r;
            }
        }
        return null;
    }

    /*
     * hapus_role()
     * Flow  : cari role dengan idrole yang sama -> hapus dari array $role -> true.
     *         Jika tidak ditemukan -> false.
     * Logic : unset() menghapus elemen, lalu array_values() menyusun ulang index
     *         (0, 1, 2, ...) agar tidak ada index yang bolong.
     * Catatan: jika role yang dihapus adalah role aktif, user tidak memiliki role aktif
     *          lagi sehingga get_user() menampilkan role '-'.
     */
    public function hapus_role(int $idrole): bool {
        foreach ($this->role as $index => $r) {
            if ($r->get_data()['idrole'] === $idrole) {
                unset($this->role[$index]);
                $this->role = array_values($this->role);
                return true;
            }
        }
        return false;
    }

    /*
     * set_role_aktif()
     * Flow  : cari role dengan idrole yang diminta -> jika tidak ada, false
     *         -> jika ada, nonaktifkan semua role -> aktifkan role tersebut -> true.
     * Logic : aturan "hanya satu role aktif" sama seperti pada set_role(), bedanya
     *         set_role_aktif() memilih role yang SUDAH dimiliki user, bukan menambah role baru.
     *         Pencarian dilakukan dulu agar role lama tidak ikut nonaktif ketika idrole salah.
     */
    public function set_role_aktif(int $idrole): bool {
        $target = null;
        foreach ($this->role as $r) {
            if ($r->get_data()['idrole'] === $idrole) {
                $target = $r;
            }
        }
        if ($target === null) {
            return false;
        }

        foreach ($this->role as $r) {
            $r->set_status(false);
        }
        $target->set_status(true);
        return true;
    }

    // Method pembantu untuk test_user_role.php: menampilkan seluruh role milik user
    // beserta statusnya (array $role bersifat private sehingga tidak bisa dibaca dari luar).
    public function get_daftar_role(): array {
        $daftar = [];
        foreach ($this->role as $r) {
            $daftar[] = $r->get_data();
        }
        return $daftar;
    }
    // =============================================================

    // magic method: dieksekusi ketika object diperlakukan sebagai string
    public function __toString(): string {
        return $this->nama . " <" . $this->email . ">";
    }
}
