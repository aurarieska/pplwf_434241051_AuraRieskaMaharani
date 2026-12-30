<?php
class DBconnection {
    private string $host     = "localhost";
    private string $port     = "5432";
    private string $dbname   = "kuliah_wf_2025";
    private string $username = "postgres";

    private string $password = // sesuai password db;
    private $dbconn = null;

    public function __construct() {
        $this->init_connect();
    }

    public function init_connect(): void {
        $conn_string = "host={$this->host} port={$this->port} dbname={$this->dbname} "
                     . "user={$this->username} password={$this->password}";

        $this->dbconn = @pg_connect($conn_string);

        if (!$this->dbconn) {
            throw new DatabaseException("Koneksi ke database {$this->dbname} tidak dapat dibentuk.");
        }
    }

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

    // =========================================
    // Transaksi membuat beberapa query diperlakukan sebagai satu kesatuan:
    // BEGIN    -> mulai mengelompokkan query,
    // COMMIT   -> simpan permanen semua query sejak BEGIN,
    // ROLLBACK -> batalkan semua query sejak BEGIN (database kembali seperti sebelum BEGIN).

    public function mulai_transaksi(): bool {
        return $this->jalankan_perintah('BEGIN');
    }

    public function commit(): bool {
        return $this->jalankan_perintah('COMMIT');
    }

    public function rollback(): bool {
        return $this->jalankan_perintah('ROLLBACK');
    }

    // Method pembantu (private) karena ketiga perintah di atas polanya sama:
    // cek koneksi -> jalankan perintah tanpa parameter -> true jika berhasil.
    private function jalankan_perintah(string $perintah): bool {
        if (!$this->dbconn) {
            return false;
        }
        return @pg_query($this->dbconn, $perintah) !== false;
    }
    // ========================================================================

    public function close_connection(): void {
        if ($this->dbconn) {
            pg_close($this->dbconn);
            $this->dbconn = null;
        }
    }

    public function __destruct() {
        $this->close_connection();
    }
}
