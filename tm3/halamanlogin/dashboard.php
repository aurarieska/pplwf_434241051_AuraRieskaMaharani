<?php 
    include_once("fungsi_lib.php"); 
    // memeriksa apakah session aktif atau tidak 
    // lalu mengaktifkan session melalui fungsi bawaan php session_start()
    mulai_session(); 

    // memeriksa apakah indeks 'user' tersedia di dalam $_SESSION dengan command isset
    // kalau gak ada berarti login belum berhasil
    // kenapa ada code ini? untuk verifikasi
    // ketika user langsung buka link lewat /dashboard tanpa melewati login
    if (!isset($_SESSION['user'])) { 
        //dibuat pesan agar user tau salahnya dimana jadi tau harus melakukan apa    
        set_flash("Silakan login terlebih dahulu."); 
        // karena blm login diarahkan ke halaman blm login
        header("Location: login.php"); 
        // mnghentikan seluruh eksekusi script.
        // exit() diperlukan agar perintah berikutnya tidak dijalankan,
        // termasuk pengambilan data user dan pencatatan log akses.
        exit(); 
    } 

    // mengambil seluruh data pengguna dari session dan menyimpannya
    // ke dalam variabel $user agar dapat digunakan kembali dengan lebih mudah.
    $user = $_SESSION['user']; 

    // mencatat aktivitas pengguna ketika berhasil melewati pemeriksaan session.
    // Fungsi catat_log() menerima dua parameter:
    // - "AKSES" sebagai jenis aktivitas yang dilakukan.
    // - Array berisi informasi tambahan mengenai aktivitas tersebut.
    catat_log("AKSES", [ 
        // Mengambil email pengguna dari data session sebagai identitas
        // pengguna yang melakukan akses.
        "email"  => $user['email'], 
        // Mengambil metode HTTP yang digunakan untuk mengakses halaman,
        // misalnya GET atau POST.
        "method" => $_SERVER['REQUEST_METHOD'], 
        // Mengambil URI halaman yang sedang diakses pengguna,
        // termasuk path dan parameter URL jika tersedia.
        "url"    => $_SERVER['REQUEST_URI'] 
    ]); 
?> 

<!-- menampilkan nama pengguna yang sebelumnya diambil 
dari session dan disimpan dalam variabel $user. -->
<h1>Selamat datang, <?= $user['nama'] ?></h1> 

<!-- menampilkan email pengguna yang sebelumnya diambil 
dari session dan disimpan dalam variabel $user. -->
<p>Anda login sebagai <?= $user['email'] ?></p> 

<!-- menyediakan tautan menuju logout.php agar pengguna dapat
menjalankan proses logout dan mengakhiri session login. -->
<a href="logout.php">Logout</a>