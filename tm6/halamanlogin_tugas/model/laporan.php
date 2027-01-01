<?php
// [Tugas 2] abstract class Laporan: kerangka laporan; isi tabel ditentukan class turunan.
abstract class Laporan {
    protected string $judul;
    protected Crudable $model;
    protected int $jumlah_baris = 0;

    /*
     * __construct()
     * Flow   : terima judul + object model -> simpan ke property protected
     * Logic  : tipe parameter Crudable (interface), sehingga model apa pun yang memenuhi kontrak CRUD dapat dipakai.
     * Kenapa : protected agar isi() milik class turunan dapat membaca $this->model dan mengisi $this->jumlah_baris.
     * Return : void (constructor)
     */
    public function __construct(string $judul, Crudable $model) {
        $this->judul = $judul;
        $this->model = $model;
    }

    /*
     * header()  [method konkret]
     * Flow   : cetak judul laporan -> cetak nama table sumber dan waktu cetak
     * Logic  : htmlspecialchars() mengamankan teks; trim() membuang tanda kutip pada "user"; date() memberi waktu cetak.
     * Kenapa : bagian pembuka sama untuk semua laporan, sehingga cukup ditulis sekali di induk.
     * Return : void
     */
    public function header(): void {
        echo "<h2>" . htmlspecialchars($this->judul) . "</h2>";
        echo "<p>Sumber tabel: " . htmlspecialchars(trim($this->model->nama_tabel(), '"'))
            . " | Dicetak: " . date('d-m-Y H:i') . "</p>";
    }

    /*
     * footer()  [method konkret]
     * Flow   : cetak jumlah baris yang ditampilkan isi() -> garis pemisah
     * Logic  : $jumlah_baris diisi oleh isi() milik class turunan sebelum footer() dipanggil.
     * Kenapa : bagian penutup seragam untuk semua laporan.
     * Return : void
     */
    public function footer(): void {
        echo "<p><i>Jumlah data: {$this->jumlah_baris} baris</i></p><hr>";
    }

    /*
     * isi()  [abstract]
     * Flow   : hanya deklarasi, tanpa badan method
     * Logic  : setiap class turunan wajib menulis cara mengambil dan menampilkan datanya sendiri.
     * Kenapa : kolom dan sumber data tiap laporan berbeda, sehingga tidak bisa ditulis di induk.
     * Return : void (isi ditentukan class turunan)
     */
    abstract public function isi(): void;

    /*
     * cetak()
     * Flow   : header() -> isi() -> footer()
     * Logic  : urutan tiga bagian laporan dikunci di satu method (template method).
     * Kenapa : final agar class turunan tidak bisa mengubah urutan, sehingga setiap laporan
     *          pasti punya header dan footer yang sama walaupun isi() berbeda.
     * Return : void
     */
    final public function cetak(): void {
        $this->header();
        $this->isi();
        $this->footer();
    }
}
