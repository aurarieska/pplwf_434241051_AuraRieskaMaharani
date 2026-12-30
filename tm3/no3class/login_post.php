<?php 
    include_once("dbconnection.php"); 
    include_once("fungsi_lib.php"); 
    include_once("classes.php"); 
  

    // Membuat instance UserDAO dengan koneksi database
    $userDAO = new UserDAO($dbconn); 


    // PENTING: Metode pengambilan data di PHP harus disesuaikan
    // dengan method pengiriman pada form HTML.
    $username = $_POST['username']; 
    $password = $_POST['password']; 
  

    // Mencari user di database berdasarkan email yang diinput.
    // *** PERUBAHAN: menggunakan UserDAO->find_by_email() ***
    // Sebelumnya menggunakan fungsi prosedural cari_user_by_email($dbconn, $username)
    // yang mengembalikan associative array atau null.
    // Sekarang method find_by_email() pada $userDAO mengembalikan objek User atau null.
    $user = $userDAO->find_by_email($username); 
  

    // ========== VALIDASI 1: Cek apakah email terdaftar ==========
    // *** PERUBAHAN: variabel $row (array) diganti menjadi $user (objek User) ***
    if ($user === null) { 
        catat_log("LOGIN", ["email" => $username, "status" => "GAGAL", "ip" => $_SERVER['REMOTE_ADDR']]); 
        set_flash("Email tidak terdaftar."); 
        header("Location: login.php"); 
        exit(); 
    } 
  

    // ========== VALIDASI 2: Cek apakah password cocok ==========
    // *** PERUBAHAN: $row['password'] diganti menjadi $user->get_password() ***
    if (!password_verify($password, $user->get_password())) { 
        catat_log("LOGIN", ["email" => $username, "status" => "GAGAL", "ip" => $_SERVER['REMOTE_ADDR']]); 
        set_flash("Password salah."); 
        header("Location: login.php"); 
        exit(); 
    } 

    // ========== LOGIN BERHASIL: Buat session user ==========
    mulai_session(); 

    // *** PERUBAHAN: $row['iduser'] dll diganti menjadi getter objek User ***
    $_SESSION['user'] = array( 
        'id'        => $user->get_iduser(), 
        'nama'      => $user->get_nama(), 
        'email'     => $user->get_email(), 
        'logged_in' => true 
    ); 

    // cara pakai ulang --> $namaVariabel = $_SESSION['namaSession']['namaKolom'], atau dimasukkin lgsg sebagai array atau parameter fungsi
  
    catat_log("LOGIN", ["email" => $username, "status" => "SUKSES", "ip" => $_SERVER['REMOTE_ADDR']]); 
    pg_close($dbconn); 
    header("Location: dashboard.php"); 
    exit(); 
?>