<?php 
    include_once("dbconnection.php"); 
    include_once("fungsi_lib.php"); 
  
    // PENTING: Metode pengambilan data di PHP harus disesuaikan
    // dengan method pengiriman pada form HTML.
    // Form login.php menggunakan method="post", sehingga data diambil dengan $_POST.
    $username = $_POST['username']; 
    $password = $_POST['password']; 
  
    // Mencari user di database berdasarkan email yang diinput.
    // Fungsi ini menjalankan query SELECT ke tabel "user" WHERE email = $1 (username dari parameted array).
    // Mengembalikan associative array (data user) jika ditemukan, atau null jika tidak ada.
    $row = cari_user_by_email($dbconn, $username); 
  
    // ========== VALIDASI 1: Cek apakah email terdaftar ==========
    // Jika $row === null, berarti tidak ada user dengan email tersebut di database.
    if ($row === null) { 
        // Mencatat percobaan login gagal ke log untuk keperluan audit/keamanan.
        catat_log("LOGIN", ["email" => $username, "status" => "GAGAL", "ip" => $_SERVER['REMOTE_ADDR']]); 
        // Menyimpan pesan error ke session agar bisa ditampilkan di halaman login
        // oleh fungsi tampilkan_flash().
        set_flash("Email tidak terdaftar."); 
        // Redirect kembali ke halaman login. header("Location: ...") mengirim
        // HTTP response header 302 agar browser berpindah halaman.
        header("Location: login.php"); 
        // exit() WAJIB dipanggil setelah header redirect agar kode di bawahnya
        // tidak ikut dieksekusi oleh server.
        exit(); 
    } 
  
    // ========== VALIDASI 2: Cek apakah password cocok ==========
    // password_verify() membandingkan password plaintext dari form
    // dengan password yang sudah di-hash (bcrypt) di database.
    // Fungsi ini secara otomatis mengekstrak salt dari hash yang tersimpan,
    // sehingga tidak perlu meng-hash manual sebelum membandingkan.
    if (!password_verify($password, $row['password'])) { 
        catat_log("LOGIN", ["email" => $username, "status" => "GAGAL", "ip" => $_SERVER['REMOTE_ADDR']]); 
        set_flash("Password salah."); 
        header("Location: login.php"); 
        exit(); 
    } 
  
    // ========== LOGIN BERHASIL: Buat session user ==========
    // Memulai session PHP (session_start) agar bisa menyimpan data user
    // yang persistent selama browser masih terbuka.
    mulai_session(); 

    // Menyimpan data user ke $_SESSION agar bisa diakses di halaman lain
    // (misal dashboard.php) tanpa perlu query ulang ke database.
    // 'logged_in' => true digunakan sebagai penanda bahwa user sudah terautentikasi.
    $_SESSION['user'] = array( 
        'id'        => $row['iduser'], 
        'nama'      => $row['nama'], 
        'email'     => $row['email'], 
        'logged_in' => true 
    ); 
  
    catat_log("LOGIN", ["email" => $username, "status" => "SUKSES", "ip" => $_SERVER['REMOTE_ADDR']]); 
    // Menutup koneksi database karena sudah tidak diperlukan lagi.
    pg_close($dbconn); 
    // Redirect ke dashboard setelah login sukses.
    header("Location: dashboard.php"); 
    exit(); 
?>