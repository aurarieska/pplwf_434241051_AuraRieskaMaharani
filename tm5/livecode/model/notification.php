<?php
// Class Notification: satu baris table notifications beserta operasi CRUD-nya (Live Coding Minggu 5).
// Semua query lewat DBconnection, hasilnya dibaca dari Respon, dan kegagalan dilempar sebagai DatabaseException.
class Notification {
    private int $id, $userId;
    private string $title, $body, $createdAt;
    private bool $isRead;

    /*
     * __construct()
     * Flow   : terima id, userId, title, body, isRead, createdAt -> simpan ke property private
     * Logic  : constructor berperan sebagai setter tunggal; setelah object lahir, property hanya berubah
     *          lewat update() dan markAsRead() yang juga mengubah database.
     * Kenapa : property private agar nilai object tidak bisa diubah dari luar tanpa ikut mengubah database.
     *          [PENYESUAIAN] urutan parameter mengikuti urutan kolom table (id, user_id, title, body,
     *          is_read, created_at) karena soal tidak menentukan urutannya.
     * Return : void (constructor)
     */
    public function __construct(int $id, int $userId, string $title, string $body, bool $isRead, string $createdAt) {
        $this->id        = $id;
        $this->userId    = $userId;
        $this->title     = $title;
        $this->body      = $body;
        $this->isRead    = $isRead;
        $this->createdAt = $createdAt;
    }

    public function getId(): int { return $this->id; }                  // getter id notifikasi
    public function getUserId(): int { return $this->userId; }          // getter pemilik notifikasi (user_id)
    public function getTitle(): string { return $this->title; }         // getter judul
    public function getBody(): string { return $this->body; }           // getter isi pesan
    public function isRead(): bool { return $this->isRead; }            // getter status dibaca (bool)
    public function getCreatedAt(): string { return $this->createdAt; } // getter waktu dibuat

    /*
     * runQuery()  [PENYESUAIAN: helper private, tidak disebut soal]
     * Flow   : buka DBconnection -> send_query(sql, params) -> tutup koneksi -> cek $respon->status ->
     *          jika false, throw DatabaseException(pesan Respon) -> kembalikan Respon
     * Logic  : send_query() memakai pg_query_params() sehingga nilai dikirim terpisah dari SQL ($1, $2, ...);
     *          koneksi ditutup sebelum pengecekan agar tidak tertinggal terbuka saat exception dilempar.
     * Kenapa : private static karena dipakai bersama oleh method static (create, find, findByUser) dan
     *          method instance (update, markAsRead, delete); aturan "gagal = DatabaseException berisi pesan
     *          Respon" cukup ditulis di satu tempat. Signature method publik tidak menerima DBconnection,
     *          sehingga koneksi dibuat di sini.
     * Return : Respon berstatus true (Respon gagal tidak pernah dikembalikan, selalu dilempar)
     */
    private static function runQuery(string $sql, array $params = []): Respon {
        $db = new DBconnection();               // melempar DatabaseException jika koneksi gagal
        $respon = $db->send_query($sql, $params);
        $db->close_connection();

        if (!$respon->status) {
            throw new DatabaseException($respon->message);
        }
        return $respon;
    }

    /*
     * fromRow()  [PENYESUAIAN: helper private, tidak disebut soal]
     * Flow   : terima satu baris array dari Respon->data -> petakan kolom snake_case ke parameter constructor
     *          -> kembalikan object Notification
     * Logic  : user_id -> userId, is_read -> isRead, created_at -> createdAt; boolean PostgreSQL tiba di PHP
     *          sebagai string 't' / 'f', sehingga dibandingkan dengan 't'; id dan user_id di-cast ke int.
     * Kenapa : create(), find(), dan findByUser() membentuk object dengan cara yang sama, jadi pemetaan
     *          kolom cukup ditulis sekali; tanpa (int) dan === 't', property bertipe int/bool akan gagal diisi.
     * Return : object Notification
     */
    private static function fromRow(array $row): self {
        return new self(
            (int) $row['id'],
            (int) $row['user_id'],
            $row['title'],
            $row['body'],
            $row['is_read'] === 't',
            $row['created_at']
        );
    }

    /*
     * create()
     * Flow   : terima userId, title, body -> INSERT INTO notifications ... RETURNING * -> cek Respon ->
     *          bentuk object dari baris yang baru dibuat -> kembalikan object
     * Logic  : RETURNING * mengembalikan id, is_read (DEFAULT FALSE), dan created_at (DEFAULT NOW()) yang
     *          diisi database, sehingga object langsung sama persis dengan isi table tanpa SELECT ulang.
     * Kenapa : static karena object belum ada sebelum baris dibuat; tipe self memastikan pemanggil selalu
     *          menerima Notification. Query gagal (misalnya title > 150 karakter) dilempar sebagai
     *          DatabaseException oleh runQuery().
     * Return : object Notification baru (is_read = false)
     */
    public static function create(int $userId, string $title, string $body): self {
        $respon = self::runQuery(
            'INSERT INTO notifications (user_id, title, body) VALUES ($1, $2, $3) RETURNING *',
            [$userId, $title, $body]
        );
        return self::fromRow($respon->data[0]);
    }

    /*
     * find()
     * Flow   : terima id -> SELECT * FROM notifications WHERE id = $1 -> cek Respon ->
     *          jika tidak ada baris, kembalikan null -> jika ada, bentuk object
     * Logic  : Respon berstatus true dengan data kosong berarti query berhasil tetapi id tidak ada;
     *          kondisi ini dibedakan dari Respon false (query error) yang dilempar runQuery().
     * Kenapa : nullable ?self karena "data tidak ada" adalah hasil normal, bukan error; pemanggil cukup
     *          mengecek null tanpa try-catch, sedangkan error database tetap dilempar.
     * Return : object Notification jika ditemukan; null jika id tidak ada
     */
    public static function find(int $id): ?self {
        $respon = self::runQuery('SELECT * FROM notifications WHERE id = $1', [$id]);

        if (count($respon->data) === 0) {
            return null;
        }
        return self::fromRow($respon->data[0]);
    }

    /*
     * findByUser()
     * Flow   : terima userId -> SELECT * ... WHERE user_id = $1 ORDER BY created_at DESC, id DESC ->
     *          cek Respon -> ubah setiap baris menjadi object -> kembalikan array
     * Logic  : array_map() menjalankan fromRow() untuk setiap baris sehingga hasilnya array object,
     *          bukan array asosiatif. [PENYESUAIAN] urutan terbaru di atas (soal tidak menentukan urutan);
     *          id DESC menjadi penentu jika created_at sama.
     * Kenapa : static karena pencarian dilakukan sebelum ada object; array kosong (bukan null) dipakai
     *          jika user belum punya notifikasi, sehingga foreach di dashboard tetap aman.
     * Return : array object Notification (kosong jika tidak ada notifikasi)
     */
    public static function findByUser(int $userId): array {
        $respon = self::runQuery(
            'SELECT * FROM notifications WHERE user_id = $1 ORDER BY created_at DESC, id DESC',
            [$userId]
        );
        return array_map(fn(array $row) => self::fromRow($row), $respon->data);
    }

    /*
     * update()
     * Flow   : terima title, body -> UPDATE notifications SET title, body WHERE id RETURNING id ->
     *          cek Respon -> cek ada baris yang berubah -> perbarui $this->title dan $this->body
     * Logic  : property baru diubah SETELAH query berhasil, sehingga jika query gagal object tetap
     *          sama dengan isi database. RETURNING id dipakai untuk mengetahui apakah baris masih ada.
     * Kenapa : method instance karena yang diubah adalah notifikasi milik object ini ($this->id).
     *          [PENYESUAIAN] jika baris sudah terhapus (0 baris berubah), dilempar DatabaseException agar
     *          object tidak menyimpan perubahan yang tidak pernah ada di database.
     * Return : void
     */
    public function update(string $title, string $body): void {
        $respon = self::runQuery(
            'UPDATE notifications SET title = $1, body = $2 WHERE id = $3 RETURNING id',
            [$title, $body, $this->id]
        );
        if (count($respon->data) === 0) {
            throw new DatabaseException("Notifikasi dengan id {$this->id} tidak ditemukan, tidak ada baris yang diubah.");
        }
        $this->title = $title;
        $this->body  = $body;
    }

    /*
     * markAsRead()
     * Flow   : UPDATE notifications SET is_read = TRUE WHERE id RETURNING id -> cek Respon ->
     *          cek ada baris yang berubah -> set $this->isRead = true
     * Logic  : sama seperti update(): database diubah lebih dulu, property menyusul setelah berhasil.
     * Kenapa : tanpa memperbarui property, object yang sama masih terbaca belum dibaca, sehingga
     *          countUnread() pada array yang sama memberi angka lama. [PENYESUAIAN] 0 baris berubah
     *          dianggap gagal (baris sudah dihapus).
     * Return : void
     */
    public function markAsRead(): void {
        $respon = self::runQuery(
            'UPDATE notifications SET is_read = TRUE WHERE id = $1 RETURNING id',
            [$this->id]
        );
        if (count($respon->data) === 0) {
            throw new DatabaseException("Notifikasi dengan id {$this->id} tidak ditemukan, status tidak diubah.");
        }
        $this->isRead = true;
    }

    /*
     * delete()
     * Flow   : DELETE FROM notifications WHERE id = $1 RETURNING id -> cek Respon -> cek ada baris terhapus
     * Logic  : DELETE menghapus baris secara permanen (hard delete), tanpa kolom penanda seperti deleted_at;
     *          setelah ini find($id) mengembalikan null.
     * Kenapa : method instance karena yang dihapus adalah baris milik object ini. Object PHP-nya tetap ada
     *          di memori sampai script selesai, tetapi tidak lagi mewakili baris di database.
     *          [PENYESUAIAN] 0 baris terhapus dilempar sebagai DatabaseException.
     * Return : void
     */
    public function delete(): void {
        $respon = self::runQuery('DELETE FROM notifications WHERE id = $1 RETURNING id', [$this->id]);
        if (count($respon->data) === 0) {
            throw new DatabaseException("Notifikasi dengan id {$this->id} tidak ditemukan, tidak ada baris yang dihapus.");
        }
    }

    /*
     * unread()  [method tantangan]
     * Flow   : terima array object Notification -> array_filter() dengan syarat !isRead() ->
     *          array_values() -> kembalikan array baru
     * Logic  : array_filter() menyimpan elemen yang callback-nya bernilai true; tidak ada query sama sekali,
     *          murni mengolah array yang sudah ada. array_values() menyusun ulang index menjadi 0, 1, 2, ...
     *          [PENYESUAIAN] karena array_filter() mempertahankan index asli.
     * Kenapa : static karena bekerja pada kumpulan object, bukan satu object; dashboard sudah punya hasil
     *          findByUser(), sehingga menghitung ulang di PHP lebih hemat daripada query baru.
     * Return : array object Notification yang belum dibaca (kosong jika tidak ada)
     */
    public static function unread(array $list): array {
        return array_values(array_filter($list, fn(Notification $n) => !$n->isRead()));
    }

    /*
     * countUnread()  [method tantangan]
     * Flow   : terima array object Notification -> panggil unread() -> count() -> kembalikan angka
     * Logic  : memakai ulang unread() sehingga syarat "belum dibaca" hanya ditulis di satu tempat.
     * Kenapa : static dan tanpa query, sama seperti unread(); tipe int karena hasilnya selalu bilangan bulat.
     * Return : int jumlah notifikasi belum dibaca (0 jika array kosong atau semua sudah dibaca)
     */
    public static function countUnread(array $list): int {
        return count(self::unread($list));
    }

    /*
     * __toString()  [method tantangan]
     * Flow   : object dipakai sebagai string -> gabungkan title dengan " - READ" atau " - UNREAD"
     * Logic  : magic method yang dipanggil otomatis oleh echo, operator titik, atau (string) $object;
     *          operator ternary memilih teks berdasarkan $this->isRead.
     * Kenapa : format ringkas cukup ditulis sekali di class. Tanda [ ] pada soal diperlakukan sebagai
     *          placeholder judul, sehingga tidak ikut dicetak.
     * Return : string "title - READ" atau "title - UNREAD"
     */
    public function __toString(): string {
        return $this->title . " - " . ($this->isRead ? "READ" : "UNREAD");
    }
}
