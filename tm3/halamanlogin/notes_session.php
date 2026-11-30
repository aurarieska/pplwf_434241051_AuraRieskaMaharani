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