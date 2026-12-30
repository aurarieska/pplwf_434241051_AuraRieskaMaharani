<?php 
    /*
     * FUNGSI 1: mulai_session()
     * Flow  : cek status session -> jika belum ada, mulai session -> jika sudah ada, tidak melakukan apa-apa.
     * Logic : Status session diperiksa dengan session_status(). Jika hasilnya sama dengan
     *         PHP_SESSION_NONE (session belum dimulai), maka session_start() dijalankan.
     * Kenapa: session_start() yang dipanggil dua kali pada request yang sama menghasilkan notice
     *         "session is already active". Fungsi ini dipanggil dari banyak tempat, jadi
     *         pengecekan dulu membuat pemanggilannya aman diulang.
     */
    function mulai_session(): void { 
        // session_status() mengembalikan status session saat ini. 
        // PHP_SESSION_NONE artinya session didukung tetapi belum dimulai.
        if (session_status() === PHP_SESSION_NONE) { 
            // session_start() membuat atau melanjutkan session, sehingga $_SESSION bisa dipakai.
            session_start(); 
        } 
    } 
  
    /*
     * FUNGSI 2: set_flash()
     * Flow  : pastikan session aktif -> simpan pesan ke $_SESSION['flash_msg'].
     * Logic : Pesan disimpan di $_SESSION dengan key 'flash_msg'. Tidak ada output apa pun
     *         di sini, fungsi ini hanya menitipkan pesan.
     * Kenapa: Flash message biasanya dibuat sebelum redirect (header Location). Variabel biasa
     *         hilang setelah redirect karena request baru, sedangkan $_SESSION bertahan antar request,
     *         jadi pesan masih bisa ditampilkan di halaman tujuan.
     */
    function set_flash(string $pesan): void { 
        // Session harus aktif dulu, karena $_SESSION tidak bisa dipakai tanpa session_start().
        mulai_session(); 
        // Simpan pesan ke session agar bertahan sampai request berikutnya.
        $_SESSION['flash_msg'] = $pesan; 
    } 
  
    /*
     * FUNGSI 3: tampilkan_flash()
     * Flow  : pastikan session aktif -> cek ada pesan atau tidak -> jika ada, tampilkan lalu hapus.
     * Logic : Keberadaan pesan diperiksa dengan isset(). Jika ada, pesan dicetak dengan echo
     *         dalam tag <p> berwarna merah, lalu langsung dihapus dengan unset().
     * Kenapa: unset() membuat pesan hanya tampil satu kali (sifat "flash"). Tanpa unset,
     *         pesan akan muncul lagi setiap halaman di-refresh atau dibuka ulang.
     *         isset() dipakai agar tidak terjadi error "undefined index" ketika tidak ada pesan.
     * Catatan: Pesan dicetak apa adanya. Jika isinya berasal dari input user, sebaiknya dibungkus
     *          htmlspecialchars() untuk mencegah XSS.
     */
    function tampilkan_flash(): void { 
        // Session harus aktif agar $_SESSION bisa dibaca.
        mulai_session(); 
        // isset() true jika key 'flash_msg' ada dan nilainya tidak null.
        if (isset($_SESSION['flash_msg'])) { 
            // Cetak pesan ke halaman dengan teks merah.
            echo "<p style='color:red;'>" . $_SESSION['flash_msg'] . "</p>"; 
            // Hapus pesan dari session supaya tidak tampil lagi pada request berikutnya.
            unset($_SESSION['flash_msg']); 
        } 
    } 
  
    /*
     * FUNGSI 4: ambil_nilai()
     * Flow  : terima teks "key=value" -> pecah berdasarkan tanda "=" -> kembalikan bagian kedua (value).
     * Logic : explode("=", $teks) memecah string di setiap tanda "=" menjadi array.
     *         Untuk "email=john@mail.com" hasilnya ["email", "john@mail.com"],
     *         lalu index [1] (value) dikembalikan.
     * Kenapa: explode() dipakai karena formatnya sederhana dengan pemisah tetap. Index [1] dipilih
     *         karena index [0] adalah key, sedangkan yang dibutuhkan hanya value-nya.
     * Catatan: Jika teks tidak mengandung "=", $bagian[1] tidak ada dan PHP memberi warning
     *          "undefined array key". Jika value sendiri mengandung "=", bagian setelahnya terpotong.
     */
    function ambil_nilai(string $teks): string { 
        // Pecah teks pada tanda "=": index 0 = key, index 1 = value.
        $bagian = explode("=", $teks); 
        // Kembalikan value saja.
        return $bagian[1]; 
    } 
  
    /*
     * FUNGSI 5: catat_log()
     * Flow  : buat awal baris (waktu + jenis) -> tambahkan setiap pasangan key=value dari $data
     *         -> tulis baris ke file log.
     * Logic : Baris diawali timestamp dari date() dan jenis aktivitas. Loop foreach menambahkan
     *         tiap elemen $data dengan format " key=value". Hasil akhirnya, misalnya:
     *         "2026-11-30 10:00:00 LOGIN email=john@mail.com"
     * Kenapa: - date('Y-m-d H:i:s') mencatat kapan aktivitas terjadi.
     *         - foreach ($data as $key => $value) dipakai karena jumlah dan nama data tiap
     *           aktivitas berbeda-beda, jadi fungsi ini bisa dipakai ulang untuk semua jenis log.
     *         - file_put_contents() dengan FILE_APPEND menambah baris di akhir file. Tanpa flag
     *           ini, isi file lama akan ditimpa dan riwayat log hilang.
     *         - PHP_EOL memberi pergantian baris sesuai OS, sehingga satu aktivitas = satu baris.
     */
    function catat_log(string $jenis, array $data): void { 
        // Awal baris log: waktu kejadian + jenis aktivitas.
        $baris = date('Y-m-d H:i:s') . " " . $jenis; 
        // Susun setiap data tambahan menjadi format "key=value" yang dipisah spasi.
        foreach ($data as $key => $value) { 
            $baris .= " " . $key . "=" . $value; 
        } 
        // FILE_APPEND: tambahkan di akhir file (file dibuat otomatis jika belum ada).
        file_put_contents("log_aktivitas.txt", $baris . PHP_EOL, FILE_APPEND); 
    } 

    /*
    * FUNGSI: cari_user_by_email()
    * Flow  : terima koneksi database dan email -> jalankan query pencarian user berdasarkan email
    *         -> cek apakah query berhasil dan data ditemukan -> jika ditemukan, kembalikan data user
     *         -> jika tidak ditemukan atau query gagal, kembalikan null.
     *
     * Logic : Fungsi menerima $dbconn sebagai koneksi database dan $email sebagai email yang dicari.
     *         Query SELECT mengambil seluruh kolom dari tabel "user" dengan kondisi email = $1.
     *         Nilai $email dikirim melalui pg_query_params() sebagai parameter query, sehingga
     *         $1 akan diisi dengan nilai email tanpa menyusun nilai tersebut langsung ke dalam SQL.
     *         Setelah query dijalankan, hasil diperiksa dengan $result dan pg_num_rows().
     *         Jika query berhasil dan jumlah baris lebih dari 0, pg_fetch_assoc() mengambil satu
     *         baris hasil dalam bentuk associative array. Jika tidak ada user yang cocok atau query
     *         gagal, fungsi mengembalikan null.
     *
     * Kenapa: pg_query_params() digunakan agar nilai email dipisahkan dari struktur SQL.
     *         Selain membuat query lebih aman terhadap SQL injection, cara ini juga membuat
    *         pencarian berdasarkan email lebih terstruktur karena nilai email dikirim sebagai
    *         parameter, bukan digabungkan langsung ke string SQL.
    *
    * Return: array berisi data user jika email ditemukan, atau null jika user tidak ditemukan
    *         maupun query tidak berhasil.
    */
    function cari_user_by_email($dbconn, string $email): ?array { 
        //sebelum parameter query 
        // "SELECT * FROM "user" WHERE email = '$name'";

        // Query untuk mengambil seluruh data user yang memiliki email sesuai parameter $1.
        $query  = 'SELECT * FROM "user" WHERE email = $1'; 

        // Jalankan query menggunakan koneksi database dan kirim $email sebagai nilai untuk $1.
        $result = pg_query_params($dbconn, $query, array($email)); 

        // Pastikan query berhasil dan minimal ada satu user yang ditemukan.
        if ($result && pg_num_rows($result) > 0) { 
        // Ambil baris pertama hasil query sebagai associative array dengan nama kolom sebagai key.
        return pg_fetch_assoc($result); 
        } 

        // Kembalikan null jika query gagal atau tidak ada user dengan email tersebut.
        return null; 
    }

    /*
     * FUNGSI VALIDASI 1: validasi_tidak_kosong()
     * Flow  : terima array berisi nilai input -> periksa satu per satu dengan empty()
     *         -> jika ada yang kosong, kembalikan false -> jika semua terisi, kembalikan true.
     * Logic : foreach melewati setiap nilai di $data. empty() bernilai true untuk string kosong "",
     *         "0", null, dan false. Satu saja nilai yang kosong sudah cukup untuk mengembalikan
     *         false, sehingga fungsi langsung berhenti (early return).
     * Kenapa: Semua input dikirim sebagai array agar satu fungsi bisa memeriksa seluruh field
     *         sekaligus tanpa menulis empty() berulang-ulang di proses_registrasi.php.
     * Catatan: empty("0") juga true, jadi input yang isinya hanya angka 0 dianggap kosong.
     *          Untuk nama/email, trim() sebaiknya dilakukan sebelum fungsi ini dipanggil agar
     *          input yang hanya berisi spasi juga dianggap kosong.
     * Return: true jika semua input terisi, false jika ada yang kosong.
     */
    function validasi_tidak_kosong(array $data): bool { 
        // Periksa setiap nilai input satu per satu.
        foreach ($data as $nilai) { 
            // empty() true berarti nilai ini kosong, validasi gagal.
            if (empty($nilai)) { 
                return false; 
            } 
        } 
        // Tidak ada nilai yang kosong.
        return true; 
    } 

    /*
     * FUNGSI VALIDASI 2: validasi_format_email()
     * Flow  : terima email -> periksa dengan filter_var() dan FILTER_VALIDATE_EMAIL
     *         -> kembalikan true jika formatnya valid, false jika tidak.
     * Logic : filter_var() mengembalikan nilai email itu sendiri jika valid, dan false jika tidak
     *         valid. Hasilnya dibandingkan dengan !== false supaya hasil akhirnya boolean murni.
     * Kenapa: filter_var() sudah mengikuti aturan format email standar PHP, jadi lebih andal
     *         daripada membuat pola regex sendiri.
     * Return: true jika format email valid, false jika tidak.
     */
    function validasi_format_email(string $email): bool { 
        // FILTER_VALIDATE_EMAIL memeriksa format seperti nama@domain.tld.
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false; 
    } 

    /*
     * FUNGSI VALIDASI 3: validasi_panjang_password()
     * Flow  : terima password dan batas minimal -> hitung panjang password
     *         -> kembalikan true jika panjangnya >= batas minimal, false jika kurang.
     * Logic : strlen() menghitung jumlah karakter password. Batas minimal diberi nilai bawaan 8
     *         lewat parameter $min sesuai ketentuan soal.
     * Kenapa: Batas minimal dijadikan parameter bernilai bawaan agar mudah diubah tanpa
     *         menyentuh isi fungsi.
     * Catatan: strlen() menghitung byte, jadi karakter non-ASCII (misalnya huruf beraksen)
     *          bisa terhitung lebih dari satu. Untuk password biasa hal ini tidak bermasalah.
     * Return: true jika panjang password minimal $min karakter, false jika kurang.
     */
    function validasi_panjang_password(string $password, int $min = 8): bool { 
        // Bandingkan panjang password dengan batas minimal.
        return strlen($password) >= $min; 
    } 

    /*
     * FUNGSI VALIDASI 4: email_sudah_terdaftar()
     * Flow  : terima koneksi database dan email -> cari user dengan email tersebut
     *         -> kembalikan true jika ditemukan, false jika tidak.
     * Logic : Fungsi memakai ulang cari_user_by_email(). Jika fungsi itu mengembalikan array
     *         (bukan null), berarti sudah ada user dengan email tersebut.
     * Kenapa: Memakai ulang fungsi yang sudah ada menghindari query ganda dan menjaga agar
     *         pencarian email hanya ditulis di satu tempat.
     * Catatan: Pengecekan ini belum menjamin 100% terhadap dua registrasi bersamaan dengan email
     *          sama. Untuk itu kolom email pada tabel "user" sebaiknya diberi constraint UNIQUE.
     * Return: true jika email sudah terdaftar, false jika belum.
     */
    function email_sudah_terdaftar($dbconn, string $email): bool { 
        // Jika hasil pencarian bukan null, email sudah dipakai user lain.
        // Memanfaatkan hasil pencarian user untuk memeriksa keberadaan email, tetapi hanya mengembalikan true atau false, bukan data user.
        return cari_user_by_email($dbconn, $email) !== null; 
    } 
?>
