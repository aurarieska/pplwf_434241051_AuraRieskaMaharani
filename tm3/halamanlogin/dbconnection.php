<?php 
// deklarasi variabel yang menyimpan identitas dan informasi login database
$host     = "localhost"; 
$port     = "5432"; 
$dbname   = "kuliah_wf_2025"; 
$user     = "postgres"; 
$password = // sesuaikan password db ; 

// command pg_connect() untuk mencoba membuat koneksi ke PostgreSQL
// dengan menggunakan informasi host, port, nama database, user, dan password
// yang telah disimpan dalam variabel di atas
// cocok semua $dbconn = true, tidak cocok $dbconn = false --> dari return pg_connect sesuai parameter
$dbconn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password"); 

// pengecekan apakah koneksi berhasil dibuat atau tidak
// jika $dbconn bernilai false (! berarti negasi), artinya koneksi gagal
if (!$dbconn) { 

    // command die() untuk menghentikan seluruh eksekusi program
    // sekaligus menampilkan pesan bahwa koneksi ke PostgreSQL gagal
    die("Connection failed: koneksi ke PostgreSQL tidak dapat dibuat."); 
}
// jika kondisi if tidak terpenuhi, artinya koneksi berhasil dibuat
// sehingga eksekusi program dapat dilanjutkan 
?>