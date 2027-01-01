<?php
/*
 * interface Petelur
 * Flow   : mendeklarasikan satu kewajiban method bertelur()
 * Logic  : interface hanya berisi signature method tanpa isi dan tanpa property.
 * Kenapa : kemampuan bertelur tidak dimiliki semua hewan ternak, sehingga tidak diletakkan di class induk.
 * Return : - (kontrak)
 */
interface Petelur {
    public function bertelur(): void;
}

class HewanTernak {
    protected string $nama;

    /*
     * __construct()
     * Flow   : terima nama -> simpan ke $this->nama
     * Logic  : property protected agar class turunan (Ayam) bisa memakai $this->nama di bertelur().
     * Kenapa : nama wajib ada sejak object dibentuk.
     * Return : void (constructor)
     */
    public function __construct(string $nama) {
        $this->nama = $nama;
    }

    /*
     * berlari()
     * Flow   : cetak "<nama> sedang berlari"
     * Logic  : perilaku umum yang dimiliki semua hewan ternak.
     * Kenapa : ditaruh di induk karena berlaku untuk seluruh turunan (hubungan is-a).
     * Return : void
     */
    public function berlari(): void {
        echo "{$this->nama} sedang berlari<br>";
    }
}

class KucingTernak extends HewanTernak {
    /*
     * __construct()
     * Flow   : terima nama -> parent::__construct()
     * Logic  : hanya meneruskan nama ke induk.
     * Kenapa : KucingTernak tidak implements Petelur karena kucing tidak bertelur.
     * Return : void (constructor)
     */
    public function __construct(string $nama) {
        parent::__construct($nama);
    }
}

class Ayam extends HewanTernak implements Petelur {
    /*
     * __construct()
     * Flow   : terima nama -> parent::__construct()
     * Logic  : Ayam mewarisi HewanTernak sekaligus menandatangani kontrak Petelur.
     * Kenapa : satu class boleh extends satu induk dan implements interface sekaligus.
     * Return : void (constructor)
     */
    public function __construct(string $nama) {
        parent::__construct($nama);
    }

    /*
     * bertelur()  [implementasi interface Petelur]
     * Flow   : cetak "<nama> sedang bertelur"
     * Logic  : memakai $this->nama (protected) milik HewanTernak.
     * Kenapa : wajib ada karena Ayam implements Petelur; tanpa method ini PHP menolak class Ayam.
     * Return : void
     */
    public function bertelur(): void {
        echo "{$this->nama} sedang bertelur<br>";
    }
}
