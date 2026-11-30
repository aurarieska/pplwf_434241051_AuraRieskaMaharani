<?php 
    // 1. Memanggil file koneksi database, file fungsi pendukung, dan file class
    include_once("dbconnection.php"); 
    include_once("fungsi_lib.php"); 
    include_once("classes.php"); 
  

    // 2. Membuat instance UserDAO dengan koneksi database
    // UserDAO menampung seluruh query terhadap tabel "user", sehingga file ini
    // tidak perlu menulis query SQL secara langsung. Cukup memanggil method
    // yang sesuai pada objek $userDAO.
    $userDAO = new UserDAO($dbconn); 


    // 3. Mengambil data registrasi yang dikirimkan melalui form menggunakan metode POST
    $nama            = trim($_POST['nama'] ?? ''); 
    $email           = strtolower(trim($_POST['email'] ?? '')); 
    $password        = $_POST['password'] ?? ''; 
    $retype_password = $_POST['retype_password'] ?? ''; 
  
    // 4. Memvalidasi seluruh input sebelum diproses lebih lanjut
    $error = null; 

    // 4a. Seluruh input tidak boleh kosong.
    if (!validasi_tidak_kosong(array($nama, $email, $password, $retype_password))) { 
        $error = "Semua kolom wajib diisi."; 

    // 4b. Format email harus valid.
    } elseif (!validasi_format_email($email)) { 
        $error = "Format email tidak valid."; 

    // 4c. Password minimal delapan karakter.
    } elseif (!validasi_panjang_password($password, 8)) { 
        $error = "Password minimal 8 karakter."; 

    // 4d. Password dan retype password harus sama.
    } elseif ($password !== $retype_password) { 
        $error = "Password dan Retype Password tidak cocok."; 

    // 4e. Email belum boleh terdaftar pada tabel "user".
    // *** PERUBAHAN: menggunakan UserDAO->find_by_email() ***
    // Sebelumnya menggunakan fungsi prosedural email_sudah_terdaftar($dbconn, $email).
    // Sekarang pengecekan dilakukan melalui method find_by_email() pada objek $userDAO.
    // Jika method mengembalikan objek User (bukan null), berarti email sudah terdaftar.
    } elseif ($userDAO->find_by_email($email) !== null) { 
        $error = "Email sudah terdaftar. Gunakan email lain."; 
    } 

    // Jika ada validasi yang gagal, proses registrasi dihentikan.
    if ($error !== null) { 
        set_flash($error); 
        pg_close($dbconn); 
        header("Location: registrasi.php"); 
        exit(); 
    } 

    // 5. Melakukan hashing terhadap password sebelum disimpan ke database
    $hashed_password = password_hash($password, PASSWORD_DEFAULT); 
  

    // 6. Membuat objek User dan menyimpan ke database menggunakan UserDAO
    // *** PERUBAHAN: menggunakan objek User + UserDAO->insert() ***
    // Sebelumnya query INSERT ditulis langsung di file ini dengan pg_query_params().
    // Sekarang data dikemas ke dalam objek User, lalu disimpan melalui method insert()
    // pada objek $userDAO. Nilai iduser diisi 0 sebagai placeholder karena iduser
    // akan di-generate otomatis oleh PostgreSQL (auto-increment / SERIAL).
    $user = new User(); 
    $user->set_user(0, $nama, $email, $hashed_password); 

    // Method insert() menjalankan query INSERT dan mengembalikan iduser baru jika berhasil,
    // atau null jika query gagal.
    $iduser_baru = $userDAO->insert($user); 


    // 7. Memeriksa apakah proses penyimpanan data pengguna berhasil
    if ($iduser_baru !== null) { 
        set_flash("Registrasi berhasil. ID pengguna: " . $iduser_baru); 
    } else { 
        set_flash("Terjadi kesalahan: " . pg_last_error($dbconn)); 
    } 
  

    // 8. Menutup koneksi database setelah proses penyimpanan selesai
    pg_close($dbconn); 

    // 9. Mengarahkan kembali pengguna ke halaman registrasi
    header("Location: registrasi.php"); 
    exit(); 
?>