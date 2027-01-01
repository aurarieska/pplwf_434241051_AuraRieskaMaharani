<?php
// [Tugas 2] laporan data pemilik beserta nama user pemiliknya.
class LaporanPemilik extends Laporan {
    private UserModel $userModel;

    /*
     * __construct()
     * Flow   : terima PemilikModel + UserModel -> parent::__construct(judul, PemilikModel) -> simpan UserModel
     * Logic  : UserModel disimpan sebagai property tambahan untuk mencari nama dari iduser.
     * Kenapa : table pemilik hanya menyimpan iduser, sedangkan laporan perlu menampilkan nama.
     * Return : void (constructor)
     */
    public function __construct(PemilikModel $model, UserModel $userModel) {
        parent::__construct("Laporan Data Pemilik", $model);
        $this->userModel = $userModel;
    }

    /*
     * isi()  [implementasi abstract method]
     * Flow   : find_all() pemilik -> untuk tiap baris ambil nama lewat find_by_id(iduser) -> susun tabel
     * Logic  : find_by_id() milik UserModel dipakai ulang (method kontrak Crudable); operator ?? memberi '-'
     *          jika user tidak ditemukan.
     * Kenapa : isi laporan pemilik berbeda kolom dengan laporan user, karena itu isi() dibuat abstract di induk.
     * Return : void
     */
    public function isi(): void {
        $data = $this->model->find_all();
        echo "<table border='1' cellpadding='4'><tr><th>ID Pemilik</th><th>Nama</th><th>No. WhatsApp</th><th>Alamat</th></tr>";
        foreach ($data as $baris) {
            $user = $this->userModel->find_by_id((int) $baris['iduser']);
            echo "<tr><td>{$baris['idpemilik']}</td><td>" . htmlspecialchars($user['nama'] ?? '-')
                . "</td><td>" . htmlspecialchars($baris['no_wa'])
                . "</td><td>" . htmlspecialchars($baris['alamat']) . "</td></tr>";
        }
        echo "</table>";
        $this->jumlah_baris = count($data);
    }
}
