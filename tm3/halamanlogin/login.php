<?php 
    // Memuat file fungsi_lib.php yang berisi fungsi-fungsi pembantu (helper).
    // include_once = memastikan file hanya dimuat satu kali meskipun dipanggil berulang,
    // agar tidak terjadi error redefinisi fungsi.
    include_once("fungsi_lib.php"); 

    // Menampilkan pesan flash (pesan sementara yang disimpan di session).
    // Fungsi ini mengecek apakah ada pesan flash yang di-set sebelumnya
    // lalu menampilkannya ke user dan langsung menghapusnya dari session
    // agar tidak muncul lagi saat halaman di-refresh.
    tampilkan_flash(); 
?> 
  
<!DOCTYPE html> 
<html> 
    <head> 
        <title>Halaman Login</title> 
    </head> 
    <body> 
        <!-- 
        <form> = membuat form input dari user dan mengirimkannya ke server.
        action="login_post.php" = data form akan dikirim ke file login_post.php untuk diproses.
        method="post" = menentukan metode pengiriman data form.
        method="post" mengirim data melalui HTTP request body (tidak terlihat di URL),
        cocok untuk data sensitif seperti password.
        -->
        <form action="login_post.php" method="post"> 
            <!-- 
            type="text" = membuat input teks biasa.
            name="username" = menjadi key data yang dikirim ke server, diambil dengan $_POST['username'].
            placeholder = petunjuk (pesan default saat masih belum diisi).
            required = browser akan menolak submit jika field ini kosong (validasi sisi client).
            -->
            <input type="text" name="username" placeholder="Username" required> 
            <!-- 
            type="password" = membuat input untuk password (karakter yang diketik disamarkan).
            name="password" = key untuk diambil di server dengan $_POST['password'].
            -->
            <input type="password" name="password" placeholder="Password" required> 
            <!-- type="submit" = membuat tombol untuk mengirimkan seluruh data form ke action URL. -->
            <input type="submit" value="Login"> 
        </form> 
    </body> 
</html>