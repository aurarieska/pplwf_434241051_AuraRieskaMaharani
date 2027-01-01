<?php
// Class DBconnection: satu pintu koneksi dan query ke PostgreSQL (hasil Modul 4).
class DBconnection {
    private string $host     = "localhost";
    private string $port     = "5432";
    private string $dbname   = "kuliah_wf_2025";
    private string $username = "postgres";
    private string $password = //sesuaikan;
    private $dbconn = null;

    /*
     * __construct()
     * Flow   : object dibentuk -> panggil init_connect()
     * Logic  : koneksi dibuka saat object lahir, sehingga setiap object DBconnection pasti terhubung.
     * Kenapa : kredensial private, halaman cukup menulis new DBconnection() tanpa tahu password.
     * Return : void (constructor)
     */
    public function __construct() {
        $this->init_connect();
    }

    /*
     * init_connect()
     * Flow   : susun connection string -> pg_connect() -> jika gagal, throw DatabaseException
     * Logic  : operator @ menyembunyikan warning bawaan pg_connect agar pesan diganti exception yang rapi.
     * Kenapa : tanpa koneksi tidak ada query yang bisa jalan, jadi kegagalan dilaporkan lewat exception.
     * Return : void
     */
    public function init_connect(): void {
        $conn_string = "host={$this->host} port={$this->port} dbname={$this->dbname} "
                     . "user={$this->username} password={$this->password}";

        $this->dbconn = @pg_connect($conn_string);

        if (!$this->dbconn) {
            throw new DatabaseException("Koneksi ke database {$this->dbname} tidak dapat dibentuk.");
        }
    }

    /*
     * send_query()
     * Flow   : terima SQL + parameter -> cek koneksi -> pg_query_params() -> bungkus hasil ke Respon
     * Logic  : pg_query_params() memisahkan SQL dan nilai ($1, $2, ...) sehingga aman dari SQL Injection;
     *          pg_fetch_all() mengubah hasil menjadi array asosiatif.
     * Kenapa : semua model (BaseModel dan turunannya) memakai satu method ini agar perlakuan query seragam.
     * Return : Respon(true, ..., data) jika berhasil; Respon(false, pesan error) jika gagal
     */
    public function send_query(string $query, array $params = []): Respon {
        if (!$this->dbconn) {
            return new Respon(false, "Koneksi belum terbentuk.");
        }

        $result = @pg_query_params($this->dbconn, $query, $params);

        if ($result === false) {
            return new Respon(false, pg_last_error($this->dbconn));
        }

        $data = (pg_num_rows($result) > 0) ? pg_fetch_all($result) : [];
        return new Respon(true, "Query executed successfully", $data);
    }

    /*
     * close_connection()
     * Flow   : cek koneksi masih ada -> pg_close() -> set null
     * Logic  : diset null agar pemanggilan kedua (misalnya dari __destruct) tidak menutup ulang.
     * Kenapa : public agar halaman bisa menutup koneksi lebih awal setelah query selesai.
     * Return : void
     */
    public function close_connection(): void {
        if ($this->dbconn) {
            pg_close($this->dbconn);
            $this->dbconn = null;
        }
    }

    /*
     * __destruct()
     * Flow   : object dihapus / script selesai -> close_connection()
     * Logic  : dijalankan otomatis oleh PHP.
     * Kenapa : koneksi tetap tertutup walaupun programmer lupa memanggil close_connection().
     * Return : void
     */
    public function __destruct() {
        $this->close_connection();
    }
}
