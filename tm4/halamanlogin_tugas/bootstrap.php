<?php
// Autoload: memuat file class secara otomatis ketika class pertama kali digunakan,
// sehingga tidak diperlukan lagi daftar include_once yang panjang di setiap halaman.
//
// [PENYESUAIAN] Pada modul, file ini baru dibuat di Kegiatan 6, padahal sudah dipanggil
// oleh test_constructor.php (Kegiatan 1), test_static.php (Kegiatan 2), dan seterusnya.
// Karena itu bootstrap.php dibuat lebih awal (sebelum test_constructor.php dijalankan).
// Isi kodenya tetap sama persis dengan listing modul.
spl_autoload_register(function (string $nama_class) {
    $file = __DIR__ . "/model/" . strtolower($nama_class) . ".php";
    if (file_exists($file)) {
        include_once($file);
    }
});
