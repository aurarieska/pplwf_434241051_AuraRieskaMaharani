<?php
// Class Respon: wadah seragam hasil query (status, message, data) (hasil Modul 4).
class Respon {
    public bool   $status;
    public string $message;
    public array  $data;

    /*
     * __construct()
     * Flow   : terima status, message, data -> simpan ke property
     * Logic  : $data default [] sehingga Respon gagal tetap memiliki array kosong untuk di-loop.
     * Kenapa : property public karena Respon hanya wadah hasil yang memang untuk dibaca.
     * Return : void (constructor)
     */
    public function __construct(bool $status, string $message, array $data = []) {
        $this->status  = $status;
        $this->message = $message;
        $this->data    = $data;
    }
}
