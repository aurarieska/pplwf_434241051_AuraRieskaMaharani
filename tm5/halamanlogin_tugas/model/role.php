<?php
// Class Role: satu role beserta status aktifnya (hasil Modul 4).
class Role {
    private int    $idrole;
    private string $nama_role;
    private bool   $status;

    /*
     * __construct()
     * Flow   : terima idrole, nama_role, status -> simpan ke property
     * Logic  : $status default false sehingga role baru tidak otomatis aktif.
     * Kenapa : nilai wajib diisi saat object dibentuk agar tidak ada Role yang kosong.
     * Return : void (constructor)
     */
    public function __construct(int $idrole, string $nama_role, bool $status = false) {
        $this->idrole    = $idrole;
        $this->nama_role = $nama_role;
        $this->status    = $status;
    }

    // getter: seluruh data role dalam bentuk array
    public function get_data(): array {
        return ['idrole' => $this->idrole, 'nama_role' => $this->nama_role, 'status' => $this->status];
    }

    public function set_status(bool $newstatus): void { $this->status = $newstatus; } // setter status aktif
    public function get_status(): bool { return $this->status; }                      // getter status aktif

    /*
     * get_opsi_role()
     * Flow   : buka DBconnection -> SELECT role -> tutup koneksi -> ubah tiap baris menjadi object Role
     * Logic  : (int) mengubah idrole dari string PostgreSQL menjadi int sesuai tipe constructor.
     * Kenapa : static karena belum ada object Role saat daftar role diambil; justru method ini yang membuatnya.
     * Return : array berisi object Role (kosong jika table role kosong)
     */
    public static function get_opsi_role(): array {
        $db     = new DBconnection();
        $respon = $db->send_query('SELECT idrole, nama_role FROM role ORDER BY idrole');
        $db->close_connection();

        $opsi = [];
        foreach ($respon->data as $row) {
            $opsi[] = new Role((int) $row['idrole'], $row['nama_role'], false);
        }
        return $opsi;
    }
}
