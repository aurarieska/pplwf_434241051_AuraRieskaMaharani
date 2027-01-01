<?php
/*
 * interface TapPayment
 * Flow   : mendeklarasikan kewajiban getAccountID(), getBalance(), pay()
 * Logic  : hanya signature; class yang implements wajib menyediakan ketiganya.
 * Kenapa : menjamin setiap kartu yang mendukung tap memiliki cara bayar yang seragam.
 * Return : - (kontrak)
 */
interface TapPayment {
    public function getAccountID(): int;
    public function getBalance(): float;
    public function pay(float $amount): bool;
}

/*
 * interface EWallet extends TapPayment
 * Flow   : mewarisi seluruh method TapPayment -> menambah topUp(), getSaldoEWallet(), useEWallet()
 * Logic  : interface boleh extends interface lain; class yang implements EWallet otomatis
 *          juga wajib memenuhi TapPayment.
 * Kenapa : e-wallet selalu terhubung ke akun tap, sehingga kontraknya dibangun di atas TapPayment.
 * Return : - (kontrak)
 */
// sebuah interface dapat mewarisi interface lain
interface EWallet extends TapPayment {
    public function topUp(float $amount): void;
    public function getSaldoEWallet(): float;
    public function useEWallet(float $amount): bool;
}

/*
 * interface VisaCard
 * Flow   : mendeklarasikan kewajiban getCardNumber(), getSisaCredit(), charge()
 * Logic  : charge() menerima CVV sebagai verifikasi transaksi kartu kredit.
 * Kenapa : kontrak dasar yang dimiliki semua kartu terbitan (Silver maupun Gold).
 * Return : - (kontrak)
 */
interface VisaCard {
    public function getCardNumber(): string;
    public function getSisaCredit(): float;
    public function charge(float $amount, int $cvv): bool;
}

// class ditulis mengikuti class diagram dan contoh output modul.
class SilverCard implements VisaCard {
    private string $cardNumber;
    private float $sisaCredit;
    private int $cvv;

    /*
     * __construct()
     * Flow   : terima nomor kartu, limit credit, CVV -> simpan ke property private
     * Logic  : CVV disimpan private dan tidak punya getter, sehingga hanya dipakai untuk verifikasi.
     * Kenapa : data kartu sensitif tidak boleh diubah atau dibaca langsung dari luar class.
     * Return : void (constructor)
     */
    public function __construct(string $cardNumber, float $sisaCredit, int $cvv) {
        $this->cardNumber = $cardNumber;
        $this->sisaCredit = $sisaCredit;
        $this->cvv = $cvv;
    }

    public function getCardNumber(): string { return $this->cardNumber; }  // getter nomor kartu
    public function getSisaCredit(): float { return $this->sisaCredit; }   // getter sisa credit

    /*
     * charge()  [implementasi VisaCard]
     * Flow   : cek CVV -> cek sisa credit cukup -> kurangi sisa credit -> cetak hasil
     * Logic  : transaksi ditolak (return false) jika CVV salah atau nominal melebihi sisa credit.
     * Kenapa : aturan saldo dijaga di dalam class sehingga sisa credit tidak pernah negatif.
     * Return : true jika transaksi berhasil; false jika CVV salah atau credit tidak cukup
     */
    public function charge(float $amount, int $cvv): bool {
        if ($cvv !== $this->cvv) {
            echo "CVV salah, transaksi pada kartu {$this->cardNumber} ditolak.<br>";
            return false;
        }
        if ($amount > $this->sisaCredit) {
            echo "Sisa credit kartu {$this->cardNumber} tidak mencukupi.<br>";
            return false;
        }
        $this->sisaCredit -= $amount;
        echo "Charged $amount to card {$this->cardNumber}. Sisa credit: {$this->sisaCredit}<br>";
        return true;
    }
}

class GoldCard implements VisaCard, TapPayment, EWallet {
    private string $cardNumber;
    private float $sisaCredit;
    private int $cvv;
    private int $accountID;
    private float $balance;
    // saldo awal e-wallet tidak dikirim lewat constructor pada demo_kartu.php;
    // nilai 100000 dipakai agar output sesuai modul (top up 25000 -> saldo 125000).
    private float $saldoEWallet = 100000;

    /*
     * __construct()
     * Flow   : terima data kartu kredit (nomor, credit, CVV) + data akun tap (accountID, balance) -> simpan
     * Logic  : satu object memegang data untuk tiga kontrak sekaligus.
     * Kenapa : Gold memiliki kemampuan VisaCard, TapPayment, dan EWallet dalam satu kartu.
     * Return : void (constructor)
     */
    public function __construct(string $cardNumber, float $sisaCredit, int $cvv, int $accountID, float $balance) {
        $this->cardNumber = $cardNumber;
        $this->sisaCredit = $sisaCredit;
        $this->cvv = $cvv;
        $this->accountID = $accountID;
        $this->balance = $balance;
    }

    public function getCardNumber(): string { return $this->cardNumber; }     // getter nomor kartu (VisaCard)
    public function getSisaCredit(): float { return $this->sisaCredit; }      // getter sisa credit (VisaCard)
    public function getAccountID(): int { return $this->accountID; }          // getter id akun (TapPayment)
    public function getBalance(): float { return $this->balance; }            // getter balance (TapPayment)
    public function getSaldoEWallet(): float { return $this->saldoEWallet; }  // getter saldo e-wallet (EWallet)

    /*
     * charge()  [implementasi VisaCard]
     * Flow   : cek CVV -> cek sisa credit -> kurangi sisa credit -> cetak hasil
     * Logic  : sama dengan SilverCard, karena keduanya memenuhi kontrak VisaCard yang sama.
     * Kenapa : interface tidak membawa isi method, sehingga setiap class menulis implementasinya sendiri.
     * Return : true jika berhasil; false jika CVV salah atau credit tidak cukup
     */
    public function charge(float $amount, int $cvv): bool {
        if ($cvv !== $this->cvv) {
            echo "CVV salah, transaksi pada kartu {$this->cardNumber} ditolak.<br>";
            return false;
        }
        if ($amount > $this->sisaCredit) {
            echo "Sisa credit kartu {$this->cardNumber} tidak mencukupi.<br>";
            return false;
        }
        $this->sisaCredit -= $amount;
        echo "Charged $amount to card {$this->cardNumber}. Sisa credit: {$this->sisaCredit}<br>";
        return true;
    }

    /*
     * pay()  [implementasi TapPayment]
     * Flow   : cek balance cukup -> kurangi balance -> cetak hasil
     * Logic  : pembayaran tap memotong balance akun, bukan credit kartu.
     * Kenapa : sumber dana tap dan kartu kredit dipisah agar transaksi tidak saling memotong.
     * Return : true jika berhasil; false jika balance tidak cukup
     */
    public function pay(float $amount): bool {
        if ($amount > $this->balance) {
            echo "Balance akun {$this->accountID} tidak mencukupi.<br>";
            return false;
        }
        $this->balance -= $amount;
        echo "Paid $amount from account {$this->accountID}. Sisa balance: {$this->balance}<br>";
        return true;
    }

    /*
     * topUp()  [implementasi EWallet]
     * Flow   : tambah saldo e-wallet -> cetak saldo baru
     * Logic  : operator += menambah saldo yang sudah ada.
     * Kenapa : tipe kembalian void sesuai deklarasi interface EWallet.
     * Return : void
     */
    public function topUp(float $amount): void {
        $this->saldoEWallet += $amount;
        echo "Top up $amount to e-wallet. Saldo: {$this->saldoEWallet}<br>";
    }

    /*
     * useEWallet()  [implementasi EWallet]
     * Flow   : cek saldo e-wallet cukup -> kurangi saldo -> cetak sisa
     * Logic  : transaksi ditolak jika nominal melebihi saldo.
     * Kenapa : saldo e-wallet tidak boleh negatif.
     * Return : true jika berhasil; false jika saldo tidak cukup
     */
    public function useEWallet(float $amount): bool {
        if ($amount > $this->saldoEWallet) {
            echo "Saldo e-wallet tidak mencukupi.<br>";
            return false;
        }
        $this->saldoEWallet -= $amount;
        echo "Used $amount from e-wallet. Sisa saldo: {$this->saldoEWallet}<br>";
        return true;
    }
}
