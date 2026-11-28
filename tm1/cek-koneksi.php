<?php 

// deklarasi isi variabel koneksi ke database
$host = '127.0.0.1'; 
$port = '5432'; 
$db   = 'tokokita'; 
$user = 'tokokita_user'; 
$pass = 'tokokita_pass'; 
  
try { // command try untuk mencoba membuat koneksi
    $pdo = new PDO( 
        // identitas untuk terhubung dengan database yaitu
        // menyebutkan jenis database yg digunakan, host, port, dan namadatabase
        // yang disimpan dalam variabel dari deklarasi di atas
        "pgsql:host={$host};port={$port};dbname={$db}", 
        // untuk login sebagai suatu user spesifik postgres 
        // menyebutkan user dan pass
        // yang disimpan dalam variabel dari deklarasi di atas
        $user, 
        $pass, 
        // pengaturan pdo saat kondisi error
        // disini di set PDO error sebagai exception 
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION] 
        // jika terjadi error dan diset PDO exception maka eksekusi try terputus
    ); 

    // setelah berhasil membuat pdo try berlanjut
    // cek versi ini tidak urgent dan opsional namun berguna untuk
    $version = $pdo->query('SELECT version()')->fetchColumn(); 
    
    // menampilkan pesan berhasil
    echo "Koneksi BERHASIL." . PHP_EOL; 
    echo "Server: " . $version . PHP_EOL; 
}

// PDO exceptiion diterima, KETIKA Sebelumnya gagal dan diset sebagai PDO exception
catch (PDOException $e) { 
    echo "Koneksi GAGAL: " . $e->getMessage() . PHP_EOL; 
    exit(1); 
}