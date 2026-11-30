<?php 
    // 1. Memanggil file koneksi database dan file fungsi pendukung
    include_once("dbconnection.php"); 
    include_once("fungsi_lib.php"); 
  

    // 2. Mengambil data registrasi yang dikirimkan melalui form menggunakan metode POST
    // Data nama, email, password, dan retype_password diambil dari array superglobal $_POST.
    // Operator ?? '' dipakai agar tidak muncul warning "undefined array key" jika field tidak terkirim,
    // sehingga nilainya menjadi string kosong dan akan ditangkap oleh validasi empty().
    // trim() pada nama menghapus spasi di awal maupun akhir agar input berisi spasi saja dianggap kosong.
    $nama            = trim($_POST['nama'] ?? ''); 

    // Pengolahan ini bertujuan untuk menyeragamkan format email sebelum divalidasi dan disimpan ke database
    // Data email diolah menggunakan strtolower() untuk mengubah seluruh huruf menjadi huruf kecil
    // trim() untuk menghapus spasi di awal maupun akhir input.
    $email           = strtolower(trim($_POST['email'] ?? '')); 

    // Mengambil password yang dimasukkan pengguna sebagai password utama.
    // Password tidak di-trim karena spasi bisa menjadi bagian sah dari password.
    $password        = $_POST['password'] ?? ''; 

    // Mengambil password yang dimasukkan kembali oleh pengguna sebagai konfirmasi password.
    $retype_password = $_POST['retype_password'] ?? ''; 
  
    // 3. Memvalidasi seluruh input sebelum diproses lebih lanjut
    // Pemeriksaan dijalankan berurutan menggunakan if / elseif sehingga hanya pesan kesalahan
    // pertama yang ditemukan yang disimpan ke $error. Urutannya dibuat dari pemeriksaan paling
    // ringan (tanpa database) sampai yang paling berat (query ke database), sehingga query
    // pencarian email hanya dijalankan jika semua validasi sebelumnya sudah lolos.
    $error = null; 

    // 3a. Seluruh input tidak boleh kosong.
    if (!validasi_tidak_kosong(array($nama, $email, $password, $retype_password))) { 
        $error = "Semua kolom wajib diisi."; 

    // 3b. Format email harus valid.
    } elseif (!validasi_format_email($email)) { 
        $error = "Format email tidak valid."; 

    // 3c. Password minimal delapan karakter.
    } elseif (!validasi_panjang_password($password, 8)) { 
        $error = "Password minimal 8 karakter."; 

    // 3d. Password dan retype password harus sama.
    // Pemeriksaan menggunakan operator !== (tidak identik).
    } elseif ($password !== $retype_password) { 
        $error = "Password dan Retype Password tidak cocok."; 

    // 3e. Email belum boleh terdaftar pada tabel "user".
    } elseif (email_sudah_terdaftar($dbconn, $email)) { 
        $error = "Email sudah terdaftar. Gunakan email lain."; 
    } 

    // Jika ada validasi yang gagal, proses registrasi dihentikan.
    if ($error !== null) { 

        // Menyimpan pesan kesalahan ke dalam flash message agar dapat ditampilkan kepada pengguna.
        set_flash($error); 

        // Menutup koneksi database karena proses tidak dilanjutkan.
        pg_close($dbconn); 

        // Mengarahkan kembali pengguna ke halaman registrasi menggunakan header Location.
        header("Location: registrasi.php"); 

        // Menghentikan eksekusi script agar proses hashing dan penyimpanan data tidak dijalankan.
        exit(); 
    } 

    // 4. Melakukan hashing terhadap password sebelum disimpan ke database
    // Password asli tidak disimpan secara langsung karena berisiko apabila database diketahui pihak lain.
    // Fungsi password_hash() digunakan untuk menghasilkan hash password menggunakan algoritma
    // bawaan PHP yang ditentukan oleh PASSWORD_DEFAULT.
    // Hasil hashing disimpan ke variabel $hashed_password untuk digunakan pada proses INSERT.
    $hashed_password = password_hash($password, PASSWORD_DEFAULT); 
  

    // 5. Menyusun perintah SQL untuk menyimpan data pengguna ke database
    // Perintah INSERT digunakan untuk memasukkan data nama, email, dan password hasil hashing
    // ke dalam tabel "user".
    // Placeholder $1, $2, dan $3 digunakan untuk menentukan posisi parameter
    // yang akan menerima nilai nama, email, dan password.
    // RETURNING iduser digunakan agar database mengembalikan nilai iduser dari data
    // yang berhasil ditambahkan sehingga ID tersebut dapat digunakan sebagai informasi registrasi.
    $query  = 'INSERT INTO "user" (nama, email, password) VALUES ($1, $2, $3) RETURNING iduser';


    // 6. Menjalankan perintah INSERT menggunakan parameterized query
    // Fungsi pg_query_params() digunakan untuk menjalankan perintah SQL ke database PostgreSQL.
    // Parameter pertama adalah koneksi database ($dbconn), parameter kedua adalah query SQL,
    // sedangkan parameter ketiga merupakan array yang berisi nilai untuk masing-masing placeholder.
    // Nilai $nama dikirim untuk $1, $email untuk $2, dan $hashed_password untuk $3.
    // Query dan nilai input dikirim secara terpisah sehingga nilai input diperlakukan sebagai data,
    // bukan sebagai bagian dari sintaks SQL. Hal ini membantu mencegah SQL Injection.
    $result = pg_query_params($dbconn, $query, array($nama, $email, $hashed_password));
  

    // 7. Memeriksa apakah proses penyimpanan data pengguna berhasil
    // Pemeriksaan dilakukan menggunakan if dengan mengevaluasi nilai variabel $result.
    // Jika query berhasil dijalankan, PostgreSQL mengembalikan resource hasil query
    // sehingga proses pengambilan ID pengguna dapat dilanjutkan.
    if ($result) { 

        // Mengambil satu baris hasil query dalam bentuk associative array.
        // pg_fetch_assoc() digunakan untuk membaca data hasil RETURNING iduser
        // berdasarkan nama kolomnya, yaitu iduser.
        $baris = pg_fetch_assoc($result); 

        // Menyimpan pesan keberhasilan registrasi ke dalam flash message.
        // ID pengguna yang diperoleh dari database disertakan sebagai informasi
        // bahwa data pengguna berhasil ditambahkan.
        set_flash("Registrasi berhasil. ID pengguna: " . $baris['iduser']); 

    } else { 

        // Jika query gagal dijalankan, aplikasi menyimpan pesan kesalahan.
        // Fungsi pg_last_error() digunakan untuk memperoleh informasi kesalahan terakhir yang terjadi pada koneksi database PostgreSQL.
        // Informasi tersebut digabungkan dengan pesan agar penyebab kegagalan dapat diketahui ketika proses registrasi mengalami masalah.
        set_flash("Terjadi kesalahan: " . pg_last_error($dbconn)); 
    } 
  

    // 8. Menutup koneksi database setelah proses penyimpanan selesai
    // Fungsi pg_close() digunakan untuk menutup koneksi PostgreSQL yang sebelumnya melalui file dbconnection.php.
    // agar resource koneksi database tidak terus digunakan setelah proses registrasi selesai.
    pg_close($dbconn); 


    // 9. Mengarahkan kembali pengguna ke halaman registrasi
    // Setelah proses registrasi berhasil maupun gagal, pengguna diarahkan kembali untuk melihat pesan flash yang telah disimpan sebelumnya.
    header("Location: registrasi.php"); 

    // Menghentikan eksekusi script setelah proses pengalihan halaman dilakukan.
    exit(); 
?>
