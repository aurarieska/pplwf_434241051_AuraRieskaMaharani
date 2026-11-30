<?php 
string $nama;          // deklarasi tipe data pada scope global -> TIDAK VALID 
$nama = "John Doe"; 
echo $nama; 
?> 

// keadaan bisa deklarasi global (untuk membatasi dan memastikan kesesuaian tipe data )
<?php 
/*
Deklarasi tipe data pada parameter fungsi

function tampilkanNama(string $nama) {
    echo $nama;
}

tampilkanNama("John Doe");

Deklarasi tipe data pada properti class

class User {
    public string $nama = "John Doe";
    public int $umur = 20;
}

$user = new User();

echo $user->nama;

Deklarasi tipe data pada nilai kembalian fungsi

function ambilNama(): string {
    return "John Doe";
}

echo ambilNama();

?>
*/