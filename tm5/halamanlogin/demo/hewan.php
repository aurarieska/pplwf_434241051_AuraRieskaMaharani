<?php
class Hewan {
    private int $jumlah_kaki;
    private int $tingkat_lapar;
    protected int $posisi; // protected -> dapat diakses class turunan

    /*
     * __construct()
     * Flow   : terima jumlah_kaki, tingkat_lapar, posisi -> simpan ke property
     * Logic  : ketiga property diisi di parent, sehingga child cukup memanggil parent::__construct().
     * Kenapa : jumlah_kaki dan tingkat_lapar private (hanya lewat method Hewan); posisi protected agar
     *          bisa diubah langsung oleh method child seperti Kucing::lompat().
     * Return : void (constructor)
     */
    public function __construct(int $jumlah_kaki, int $tingkat_lapar, int $posisi) {
        $this->jumlah_kaki = $jumlah_kaki;
        $this->tingkat_lapar = $tingkat_lapar;
        $this->posisi = $posisi;
    }

    /*
     * makan()
     * Flow   : terima kalori -> kurangi tingkat_lapar -> jika < 0, set 0 dan return false -> selain itu true
     * Logic  : batas bawah 0 mencegah tingkat lapar bernilai negatif.
     * Kenapa : tingkat_lapar private, sehingga perubahan hanya bisa lewat method ini (aturan terjaga).
     * Return : true jika masih lapar setelah makan; false jika sudah kenyang (lapar = 0)
     */
    public function makan(int $kalori): bool {
        $this->tingkat_lapar -= $kalori;
        if ($this->tingkat_lapar < 0) {
            $this->tingkat_lapar = 0;
            return false;
        }
        return true;
    }

    /*
     * lari()
     * Flow   : terima meter -> tambah posisi -> cetak keterangan
     * Logic  : method public milik parent; Kucing mewarisinya tanpa menulis ulang.
     * Kenapa : contoh method warisan yang langsung dipakai child.
     * Return : void
     */
    public function lari(int $meter): void {
        $this->posisi += $meter;
        echo "Hewan berlari sejauh $meter meter.\n";
    }

    /*
     * bersuara()
     * Flow   : cetak "Hewan bersuara."
     * Logic  : versi umum milik parent; di-override oleh Kucing.
     * Kenapa : public tanpa final agar child boleh mendefinisikan ulang.
     * Return : void
     */
    final public function bersuara(): void {
        echo "Hewan bersuara.";
    }

    public function get_tingkat_lapar(): int { // getter tingkat_lapar (private)
        return $this->tingkat_lapar;
    }

    public function get_posisi(): int { // getter posisi
        return $this->posisi;
    }
}

class Kucing extends Hewan {
    private string $nama;

    /*
     * __construct()
     * Flow   : terima nama, tingkat_lapar, posisi -> parent::__construct(4, ...) -> isi nama
     * Logic  : parent::__construct() mengisi bagian data milik Hewan; angka 4 ditetapkan di sini.
     * Kenapa : property Hewan bersifat private, jadi hanya constructor Hewan yang bisa mengisinya.
     * Return : void (constructor)
     */
    public function __construct(string $nama, int $tingkat_lapar, int $posisi) {
        parent::__construct(4, $tingkat_lapar, $posisi); // jumlah kaki kucing selalu 4
        $this->nama = $nama;
    }

    /*
     * lompat()
     * Flow   : terima jarak -> tambah posisi -> cetak keterangan
     * Logic  : $this->posisi dapat diakses langsung karena protected pada Hewan.
     * Kenapa : method tambahan yang hanya dimiliki Kucing.
     * Return : void
     */
    public function lompat(int $jarak): void {
        $this->posisi += $jarak; // posisi bersifat protected
        echo "$this->nama melompat sejauh $jarak meter.\n";
    }

    /*
     * bersuara()  [overriding]
     * Flow   : cetak "<nama> berkata: Meong Meong!"
     * Logic  : signature sama dengan Hewan::bersuara() (tanpa parameter, return void, public).
     * Kenapa : perilaku umum parent diganti perilaku khusus kucing.
     * Return : void
     */
    // overriding: mendefinisikan ulang method milik parent
    protected function bersuara(): void {
        parent::bersuara();
        echo "$this->nama berkata: Meong Meong!";
    }
}
