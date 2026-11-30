<?php 
class Role { 
    private int    $idrole; 
    private string $nama_role; 
    private bool   $status; 
  
    public function set_role(int $idrole, string $nama_role, bool $status): void { 
        $this->idrole    = $idrole; 
        $this->nama_role = $nama_role; 
        $this->status    = $status; 
    } 
  
    public function get_data(): array { 
        return ['idrole' => $this->idrole, 'nama_role' => $this->nama_role, 'status' => $this->status]; 
    } 
  
    public function set_status(bool $newstatus): void { $this->status = $newstatus; } 
    public function get_status(): bool { return $this->status; } 
} 

class User { 
    private int    $iduser; 
    private string $nama; 
    private string $email; 
    private string $password; 
    private array  $role = [];   // PHP tidak mengenal tipe data "array of object" 
  
    public function set_user(int $iduser, string $nama, string $email, string $password): void { 
        $this->iduser   = $iduser; 
        $this->nama     = $nama; 
        $this->email    = strtolower(trim($email));   // normalisasi terpusat di dalam class 
        $this->password = $password; 
    } 
  
    public function get_user(): array { 
        return [ 
            'iduser' => $this->iduser, 
            'nama'   => $this->nama, 
            'email'  => $this->email, 
            'role'   => $this->get_role_aktif()->get_data()['nama_role'], 
        ]; 
    } 

    // ========================= GETTER INDIVIDUAL ========================= 
    // Getter individual ditambahkan agar class UserDAO dapat mengakses 
    // setiap property secara terpisah untuk keperluan query database, 
    // tanpa harus bergantung pada get_user() yang mengembalikan seluruh data sekaligus.

    /*
     * get_iduser()
     * Mengembalikan nilai iduser milik objek User.
     * Digunakan oleh UserDAO pada method update() untuk klausa WHERE iduser = $4,
     * dan pada method delete() jika dipanggil berdasarkan objek.
     */
    public function get_iduser(): int { return $this->iduser; } 

    /*
     * get_nama()
     * Mengembalikan nama pengguna.
     * Digunakan oleh UserDAO pada method insert() dan update()
     * untuk mengisi placeholder parameter nama pada query SQL.
     */
    public function get_nama(): string { return $this->nama; } 

    /*
     * get_email()
     * Mengembalikan email pengguna yang sudah dinormalisasi (lowercase, trim).
     * Digunakan oleh UserDAO pada method insert() dan update()
     * untuk mengisi placeholder parameter email pada query SQL.
     */
    public function get_email(): string { return $this->email; } 

    /*
     * get_password()
     * Mengembalikan password pengguna (dalam bentuk hash jika sudah di-hash).
     * Digunakan oleh UserDAO pada method insert() dan update()
     * untuk mengisi placeholder parameter password pada query SQL,
     * serta pada login_post.php untuk verifikasi password dengan password_verify().
     */
    public function get_password(): string { return $this->password; } 

    public function set_role(Role $role): void { 
        if ($role->get_data()['status'] == true) { 
            foreach ($this->role as $r) { 
                $r->set_status(false); 
            } 
        } 
        $this->role[] = $role; 
    } 
  
    public function get_role_aktif(): Role { 
        $role_aktif = new Role(); 
        $role_aktif->set_role(0, '-', false); 
        foreach ($this->role as $r) { 
            if ($r->get_status() == true) { 
                $role_aktif = $r; 
            } 
        } 
        return $role_aktif; 
    } 
} 


/*
 * ==========================================================================
 * CLASS UserDAO (Data Access Object)
 * ==========================================================================
 * Class ini menampung seluruh query terhadap tabel "user" di dalam satu tempat.
 * Koneksi database ($dbconn) disimpan sebagai property dan digunakan oleh
 * setiap method, sehingga file lain tidak perlu menulis query SQL secara langsung.
 *
 * Seluruh method menggunakan pg_query_params() agar nilai input dikirim
 * sebagai parameter terpisah dari struktur SQL, sehingga mencegah SQL Injection.
 *
 * Method yang tersedia:
 *   - insert(User $user)           : menyimpan user baru ke database
 *   - find_by_email(string $email) : mencari user berdasarkan email
 *   - update(User $user)           : memperbarui data user yang sudah ada
 *   - delete(int $iduser)          : menghapus user berdasarkan iduser
 * ==========================================================================
 */
class UserDAO { 

    /*
     * Property $dbconn menyimpan resource koneksi PostgreSQL yang diperoleh
     * dari pg_connect() di file dbconnection.php.
     * Koneksi ini digunakan bersama oleh seluruh method dalam class UserDAO.
     */
    private $dbconn; 

    /*
     * __construct($dbconn)
     * Constructor menerima koneksi database sebagai parameter dan menyimpannya
     * ke property $dbconn. Dengan cara ini, setiap method tidak perlu menerima
     * koneksi sebagai parameter lagi, cukup menggunakan $this->dbconn.
     */
    public function __construct($dbconn) { 
        $this->dbconn = $dbconn; 
    } 


    /*
     * METHOD 1: insert(User $user)
     * Flow  : terima objek User -> ambil data dari getter -> jalankan INSERT dengan pg_query_params()
     *         -> jika berhasil, kembalikan iduser baru -> jika gagal, kembalikan null.
     *
     * Logic : Query INSERT memasukkan data nama, email, dan password ke tabel "user".
     *         RETURNING iduser digunakan agar PostgreSQL mengembalikan ID yang baru dibuat
     *         sehingga aplikasi dapat mengetahui ID pengguna yang berhasil didaftarkan.
     *         Data diambil dari objek User melalui getter (get_nama, get_email, get_password),
     *         bukan langsung dari variabel $_POST, sehingga data sudah melewati normalisasi
     *         yang ada di dalam class User (misalnya strtolower pada email).
     *
     * Kenapa: Parameterized query ($1, $2, $3) memisahkan struktur SQL dari nilai data,
     *         sehingga nilai input tidak bisa mengubah logika SQL (mencegah SQL Injection).
     *
     * Return: int (iduser baru) jika berhasil, null jika query gagal.
     */
    public function insert(User $user): ?int { 
        // Menyusun query INSERT dengan placeholder $1, $2, $3 untuk nama, email, password.
        // RETURNING iduser agar PostgreSQL mengembalikan ID user yang baru ditambahkan.
        $query = 'INSERT INTO "user" (nama, email, password) VALUES ($1, $2, $3) RETURNING iduser'; 

        // Menjalankan query menggunakan pg_query_params() dengan data dari objek User.
        // Nilai diambil melalui getter sehingga data sudah dinormalisasi oleh class User.
        $result = pg_query_params($this->dbconn, $query, [ 
            $user->get_nama(), 
            $user->get_email(), 
            $user->get_password() 
        ]); 

        // Jika query berhasil dijalankan, ambil iduser dari hasil RETURNING.
        if ($result) { 
            $baris = pg_fetch_assoc($result); 
            return (int) $baris['iduser']; 
        } 

        // Kembalikan null jika query gagal dijalankan.
        return null; 
    } 


    /*
     * METHOD 2: find_by_email(string $email)
     * Flow  : terima email -> jalankan SELECT dengan pg_query_params()
     *         -> jika ditemukan, buat objek User dan kembalikan -> jika tidak, kembalikan null.
     *
     * Logic : Query SELECT mencari user pada tabel "user" berdasarkan email.
     *         Jika ditemukan, data dari database digunakan untuk membuat objek User
     *         melalui set_user(), sehingga hasil pencarian dikembalikan sebagai objek
     *         User yang konsisten dengan class yang sudah didefinisikan.
     *
     * Kenapa: Mengembalikan objek User (bukan array mentah) membuat kode pemanggil
     *         dapat menggunakan getter yang sudah tersedia, menjaga konsistensi tipe data.
     *         pg_query_params() digunakan agar email tidak digabung langsung ke SQL.
     *
     * Return: objek User jika email ditemukan, null jika tidak ada atau query gagal.
     */
    public function find_by_email(string $email): ?User { 
        // Query untuk mencari user berdasarkan email dengan placeholder $1.
        $query = 'SELECT * FROM "user" WHERE email = $1'; 

        // Jalankan query dengan email sebagai parameter terpisah.
        $result = pg_query_params($this->dbconn, $query, [$email]); 

        // Pastikan query berhasil dan minimal ada satu baris data yang ditemukan.
        if ($result && pg_num_rows($result) > 0) { 
            // Ambil baris pertama hasil query sebagai associative array.
            $row = pg_fetch_assoc($result); 

            // Buat objek User baru dan isi datanya dari hasil query database.
            $user = new User(); 
            $user->set_user( 
                (int) $row['iduser'], 
                $row['nama'], 
                $row['email'], 
                $row['password'] 
            ); 
            return $user; 
        } 

        // Kembalikan null jika user tidak ditemukan atau query gagal.
        return null; 
    } 


    /*
     * METHOD 3: update(User $user)
     * Flow  : terima objek User -> ambil data dari getter -> jalankan UPDATE dengan pg_query_params()
     *         -> kembalikan true jika berhasil, false jika gagal.
     *
     * Logic : Query UPDATE mengubah kolom nama, email, dan password pada baris yang memiliki
     *         iduser sesuai objek User. Keempat nilai dikirim melalui parameter $1-$4.
     *
     * Kenapa: Menerima objek User memastikan data sudah melewati normalisasi class.
     *         Klausa WHERE berdasarkan iduser memastikan hanya satu baris spesifik yang diubah.
     *
     * Return: true jika query berhasil dijalankan, false jika gagal.
     */
    public function update(User $user): bool { 
        // Query UPDATE dengan placeholder $1-$4 untuk nama, email, password, dan iduser.
        $query = 'UPDATE "user" SET nama = $1, email = $2, password = $3 WHERE iduser = $4'; 

        // Jalankan query dengan data dari getter objek User.
        $result = pg_query_params($this->dbconn, $query, [ 
            $user->get_nama(), 
            $user->get_email(), 
            $user->get_password(), 
            $user->get_iduser() 
        ]); 

        // Kembalikan true jika query berhasil (result bukan false), false jika gagal.
        return $result !== false; 
    } 


    /*
     * METHOD 4: delete(int $iduser)
     * Flow  : terima iduser -> jalankan DELETE dengan pg_query_params()
     *         -> kembalikan true jika berhasil, false jika gagal.
     *
     * Logic : Query DELETE menghapus baris pada tabel "user" yang memiliki iduser tertentu.
     *         Hanya menerima integer iduser, bukan objek User, karena untuk menghapus
     *         cukup mengetahui ID-nya saja.
     *
     * Kenapa: Parameterized query mencegah SQL Injection meskipun parameter berupa integer.
     *         Menggunakan iduser (primary key) memastikan hanya satu baris yang terhapus.
     *
     * Return: true jika query berhasil dijalankan, false jika gagal.
     */
    public function delete(int $iduser): bool { 
        // Query DELETE dengan placeholder $1 untuk iduser.
        $query = 'DELETE FROM "user" WHERE iduser = $1'; 

        // Jalankan query dengan iduser sebagai parameter.
        $result = pg_query_params($this->dbconn, $query, [$iduser]); 

        // Kembalikan true jika query berhasil, false jika gagal.
        return $result !== false; 
    } 
} 
?>