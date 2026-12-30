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

    // magic method: dieksekusi ketika object diperlakukan sebagai string
    public function __toString(): string {
        return $this->nama . " <" . $this->email . ">";
    }
}
