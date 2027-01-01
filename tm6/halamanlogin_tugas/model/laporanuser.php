<?php
// [Tugas 2] laporan seluruh user dari table "user".
class LaporanUser extends Laporan {
    /*
     * __construct()
     * Flow   : terima UserModel -> parent::__construct(judul, model)
     * Logic  : parameter bertipe UserModel agar laporan ini hanya menerima model table "user".
     * Kenapa : judul tetap untuk laporan user, sehingga pemanggil cukup mengirim modelnya.
     * Return : void (constructor)
     */
    public function __construct(UserModel $model) {
        parent::__construct("Laporan Data User", $model);
    }

    /*
     * isi()  [implementasi abstract method]
     * Flow   : find_all() -> susun tabel HTML kolom iduser, nama, email -> hitung jumlah baris
     * Logic  : kolom password sengaja tidak dicetak walaupun ikut terbawa SELECT *;
     *          htmlspecialchars() mencegah nama berisi tag HTML dijalankan browser.
     * Kenapa : hash password adalah data sensitif dan tidak diperlukan pada laporan.
     * Return : void
     */
    public function isi(): void {
        $data = $this->model->find_all();
        echo "<table border='1' cellpadding='4'><tr><th>ID</th><th>Nama</th><th>Email</th></tr>";
        foreach ($data as $baris) {
            echo "<tr><td>{$baris['iduser']}</td><td>" . htmlspecialchars($baris['nama'])
                . "</td><td>" . htmlspecialchars($baris['email']) . "</td></tr>";
        }
        echo "</table>";
        $this->jumlah_baris = count($data);
    }
}
