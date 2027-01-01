<?php
// abstract class Bidang: blueprint bidang datar, tidak dapat dibentuk menjadi object.
abstract class Bidang {
    private string $nama;
    private float $sisi_satu;
    private float $sisi_dua;

    /*
     * __construct()
     * Flow   : terima nama, sisi_satu, sisi_dua -> simpan ke property private
     * Logic  : abstract class tetap boleh punya constructor; constructor ini dijalankan
     *          class turunan melalui parent::__construct().
     * Kenapa : property private agar ukuran sisi hanya bisa dibaca lewat getter, bukan diubah dari luar.
     * Return : void (constructor)
     */
    public function __construct(string $nama, float $sisi_satu, float $sisi_dua) {
        $this->nama = $nama;
        $this->sisi_satu = $sisi_satu;
        $this->sisi_dua = $sisi_dua;
    }

    public function getNama(): string { return $this->nama; }           // getter nama bidang
    public function getSisiSatu(): float { return $this->sisi_satu; }   // getter sisi pertama / jari-jari
    public function getSisiDua(): float { return $this->sisi_dua; }     // getter sisi kedua

    /*
     * luas() dan keliling()  [abstract]
     * Flow   : hanya deklarasi, tanpa badan method
     * Logic  : keyword abstract mewajibkan setiap class turunan konkret menulis isi kedua method ini.
     * Kenapa : rumus luas dan keliling berbeda untuk setiap bidang, sehingga induk hanya menetapkan kewajiban.
     * Return : void (isi ditentukan class turunan)
     */
    // method abstract: hanya kontrak, tanpa isi
    abstract public function luas(): void;
    abstract public function keliling(): void;
}

class PersegiPanjang extends Bidang {
    /*
     * __construct()
     * Flow   : terima nama, panjang, lebar -> parent::__construct()
     * Logic  : property private milik Bidang diisi lewat constructor induk.
     * Kenapa : class turunan tidak bisa menulis langsung property private induknya.
     * Return : void (constructor)
     */
    public function __construct(string $nama, float $sisi_satu, float $sisi_dua) {
        parent::__construct($nama, $sisi_satu, $sisi_dua);
    }

    /*
     * luas()  [implementasi abstract method]
     * Flow   : ambil sisi satu dan sisi dua lewat getter -> kalikan -> cetak
     * Logic  : luas persegi panjang = panjang x lebar.
     * Kenapa : signature sama persis dengan Bidang::luas() (public, tanpa parameter, void).
     * Return : void
     */
    public function luas(): void {
        $luas = $this->getSisiSatu() * $this->getSisiDua();
        echo "Luas persegi panjang {$this->getNama()}: $luas<br>";
    }

    /*
     * keliling()  [implementasi abstract method]
     * Flow   : jumlahkan kedua sisi -> kalikan 2 -> cetak
     * Logic  : keliling persegi panjang = 2 x (panjang + lebar).
     * Kenapa : wajib ditulis karena dideklarasikan abstract pada Bidang.
     * Return : void
     */
    public function keliling(): void {
        $keliling = 2 * ($this->getSisiSatu() + $this->getSisiDua());
        echo "Keliling persegi panjang {$this->getNama()}: $keliling<br>";
    }
}

class Lingkaran extends Bidang {
    /*
     * __construct()
     * Flow   : terima nama dan jari-jari -> parent::__construct(nama, jari_jari, 0)
     * Logic  : lingkaran hanya punya satu ukuran, sehingga sisi_dua diisi 0.
     * Kenapa : constructor induk tetap membutuhkan tiga nilai.
     * Return : void (constructor)
     */
    public function __construct(string $nama, float $jari_jari) {
        parent::__construct($nama, $jari_jari, 0);
    }

    /*
     * luas()  [implementasi abstract method]
     * Flow   : hitung pi x r^2 -> bulatkan 2 desimal -> cetak
     * Logic  : pi() memberi nilai pi bawaan PHP, pow() memangkatkan, round() merapikan desimal.
     * Kenapa : rumus berbeda dari PersegiPanjang, itulah alasan luas() dibuat abstract di induk.
     * Return : void
     */
    public function luas(): void {
        $luas = pi() * pow($this->getSisiSatu(), 2);
        echo "Luas lingkaran {$this->getNama()}: " . round($luas, 2) . "<br>";
    }
/*
    /*
     * keliling()  [implementasi abstract method]
     * Flow   : hitung 2 x pi x r -> bulatkan 2 desimal -> cetak
     * Logic  : round($keliling, 2) agar output 43.98, bukan deret desimal panjang.
     * Kenapa : jika method ini dihapus, PHP menolak class Lingkaran saat file dimuat.
     * Return : void
     */
    public function keliling(): void {
        $keliling = 2 * pi() * $this->getSisiSatu();
        echo "Keliling lingkaran {$this->getNama()}: " . round($keliling, 2) . "<br>";
    }
}

